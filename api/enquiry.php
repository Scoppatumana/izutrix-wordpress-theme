<?php
/**
 * IzuTrix enquiry endpoint (no framework, no dependencies).
 * Security: POST-only, same-origin check, signed one-time time token, honeypot, minimum fill time,
 * per-IP + global rate limits, strict size/field allowlists, control-character stripping,
 * header-injection-proof mail, no file uploads, data stored outside the web root.
 */
declare(strict_types=1);
date_default_timezone_set('Europe/Paris');

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, max-age=0');
header('X-Content-Type-Options: nosniff');
header('X-Robots-Tag: noindex, nofollow');
header_remove('X-Powered-By');

const TO_EMAIL      = 'info@izutrix.com';
const FROM_EMAIL    = 'noreply@izutrix.com';
const FROM_NAME     = 'IzuTrix Website';
const ALLOWED_HOSTS = ['izutrix.com', 'www.izutrix.com', 'new.izutrix.com'];
const PREVIEW_SUFFIX = ''; // set only on preview builds
const MIN_SECONDS   = 2;        // humans need at least this long between loading the token and submitting
const TOKEN_TTL     = 7200;     // 2 hours
const MAX_BODY      = 32768;    // bytes
const IP_BURST      = 5;        // submissions per IP per 15 minutes
const IP_DAILY      = 15;       // submissions per IP per day
const GLOBAL_DAILY  = 300;      // all submissions per day (protects the inbox)
const TOKENS_HOURLY = 60;       // token requests per IP per hour

$SERVICES = json_decode('["Desktop Support", "End User Support", "Dispatch Support", "Digital Marketing", "AI Business Automation", "System Recycling", "Project Management", "Not sure yet"]', true);
$STATES   = json_decode('[]', true);

function out(int $code, array $data): void { http_response_code($code); echo json_encode($data, JSON_UNESCAPED_UNICODE); exit; }
function fail(string $msg, int $code = 400): void { out($code, ['ok' => false, 'message' => $msg]); }

/* ---------- private storage outside the web root ---------- */
$PRIVATE = dirname(rtrim((string)($_SERVER['DOCUMENT_ROOT'] ?? dirname(__DIR__, 5)), '/')) . '/iz_private';
foreach (['', '/rl', '/used', '/leads', '/log'] as $sub) {
    $d = $PRIVATE . $sub;
    if (!is_dir($d) && !@mkdir($d, 0700, true)) { error_log('iz: cannot create ' . $d); fail('Service temporarily unavailable.', 503); }
}
if (!is_file($PRIVATE . '/.htaccess')) @file_put_contents($PRIVATE . '/.htaccess', "Require all denied\n");
$keyFile = $PRIVATE . '/secret.key';
if (!is_file($keyFile)) { @file_put_contents($keyFile, bin2hex(random_bytes(32)), LOCK_EX); @chmod($keyFile, 0600); }
$SECRET = trim((string)@file_get_contents($keyFile));
if (strlen($SECRET) < 64) fail('Service temporarily unavailable.', 503);

$ip     = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
$ipHash = substr(hash_hmac('sha256', $ip, $SECRET), 0, 32);
$now    = time();

/* sliding-window counter stored in a locked file */
function hit(string $file, int $window, int $limit, bool $record = true): bool {
    $fh = fopen($file, 'c+'); if (!$fh) return false;
    flock($fh, LOCK_EX);
    $raw = stream_get_contents($fh); $list = $raw ? (json_decode($raw, true) ?: []) : [];
    $t = time(); $list = array_values(array_filter($list, fn($x) => is_int($x) && $x > $t - $window));
    $ok = count($list) < $limit;
    if ($ok && $record) $list[] = $t;
    ftruncate($fh, 0); rewind($fh); fwrite($fh, json_encode($list)); fflush($fh); flock($fh, LOCK_UN); fclose($fh);
    @chmod($file, 0600);
    return $ok;
}

/* same-origin check (Origin header first, then Referer) */
function same_origin(): bool {
    $src = $_SERVER['HTTP_ORIGIN'] ?? ($_SERVER['HTTP_REFERER'] ?? '');
    if ($src === '') return false;
    $host = strtolower((string)parse_url($src, PHP_URL_HOST));
    return in_array($host, ALLOWED_HOSTS, true) || (PREVIEW_SUFFIX !== '' && str_ends_with($host, PREVIEW_SUFFIX)) || in_array($host, ['127.0.0.1', 'localhost'], true) && PREVIEW_SUFFIX !== '';
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

/* ---------- GET ?token=1 : issue a signed, one-time token ---------- */
if ($method === 'GET' && isset($_GET['token'])) {
    if (!same_origin() && !empty($_SERVER['HTTP_ORIGIN'])) fail('Forbidden.', 403);
    if (!hit("$PRIVATE/rl/t_$ipHash.json", 3600, TOKENS_HOURLY)) fail('Too many requests. Please try again later.', 429);
    $nonce = bin2hex(random_bytes(12));
    $sig   = hash_hmac('sha256', "$now.$nonce.$ipHash", $SECRET);
    out(200, ['token' => "$now.$nonce.$sig"]);
}

if ($method !== 'POST') { header('Allow: POST'); fail('Method not allowed.', 405); }
if ((int)($_SERVER['CONTENT_LENGTH'] ?? 0) > MAX_BODY) fail('Request too large.', 413);
$ctype = strtolower($_SERVER['CONTENT_TYPE'] ?? '');
if (strpos($ctype, 'multipart/form-data') !== 0 && strpos($ctype, 'application/x-www-form-urlencoded') !== 0) fail('Unsupported request.', 415);
if (!empty($_FILES)) fail('File uploads are not accepted here.', 400);
if (!same_origin()) fail('Please submit the form from our website.', 403);

/* honeypot: bots fill hidden fields. Pretend success and drop it. */
if (trim((string)($_POST['website'] ?? '')) !== '') out(200, ['ok' => true]);

/* signed token: valid signature, bound to this IP, old enough, not expired, single use */
$tok = (string)($_POST['token'] ?? '');
if (!preg_match('/^(\d{10})\.([a-f0-9]{24})\.([a-f0-9]{64})$/', $tok, $m)) fail('Your session expired. Please try again.', 400);
[$all, $ts, $nonce, $sig] = $m; $ts = (int)$ts;
if (!hash_equals(hash_hmac('sha256', "$ts.$nonce.$ipHash", $SECRET), $sig)) fail('Your session expired. Please try again.', 400);
if ($now - $ts < MIN_SECONDS) fail('That was quick! Please wait a moment and send again.', 400);
if ($now - $ts > TOKEN_TTL) fail('Your session expired. Please try again.', 400);
$usedFile = "$PRIVATE/used/$nonce";
if (is_file($usedFile)) fail('This request was already sent.', 409);
@touch($usedFile);
if (random_int(1, 50) === 1) { foreach (glob("$PRIVATE/used/*") ?: [] as $f) if (filemtime($f) < $now - TOKEN_TTL) @unlink($f); }

/* rate limits */
if (!hit("$PRIVATE/rl/s_$ipHash.json", 900, IP_BURST, false) || !hit("$PRIVATE/rl/d_$ipHash.json", 86400, IP_DAILY, false))
    fail('You have sent several requests already. Please email us at info@izutrix.com.', 429);
if (!hit("$PRIVATE/rl/global.json", 86400, GLOBAL_DAILY, false)) fail('We are receiving a lot of requests. Please email us at info@izutrix.com.', 429);

/* ---------- validate input ---------- */
function clean(string $v, int $max, bool $multiline = false): string {
    $v = str_replace("\0", '', $v);
    $v = $multiline ? preg_replace('/[^\P{C}\n\t]/u', '', str_replace("\r\n", "\n", $v)) : preg_replace('/\p{C}+/u', ' ', $v);
    $v = trim(preg_replace($multiline ? '/[ \t]+/' : '/\s+/', ' ', (string)$v));
    if (function_exists('mb_substr')) return mb_substr($v, 0, $max);
    return preg_match('/^.{0,' . $max . '}/us', $v, $mm) ? $mm[0] : substr($v, 0, $max);
}
$LIMITS = ['first_name' => 60, 'last_name' => 60, 'company' => 100, 'name' => 100, 'phone' => 20, 'email' => 160, 'contact' => 160, 'service' => 60, 'state' => 60, 'town' => 100, 'message' => 2000, 'form_page' => 80];
$data = []; $extra = []; $errors = [];
$count = 0;
foreach ($_POST as $k => $v) {
    if (++$count > 40) break;
    if (!is_string($k) || !preg_match('/^[a-z0-9_]{1,40}$/', $k) || in_array($k, ['website', 'token', 'consent'], true)) continue;
    if ($k === 'options' && is_array($v)) {
        $opts = [];
        foreach (array_slice($v, 0, 20) as $o) if (is_string($o)) $opts[] = clean($o, 80);
        $extra['Options ticked'] = implode(', ', array_filter($opts));
        continue;
    }
    if (!is_string($v)) continue;
    if (isset($LIMITS[$k])) $data[$k] = clean($v, $LIMITS[$k], $k === 'message');
    else { $c = clean($v, 300); if ($c !== '') $extra[ucfirst(str_replace('_', ' ', $k))] = $c; }
}
if (empty($data['name']) && (!empty($data['first_name']) || !empty($data['last_name']))) $data['name'] = trim(($data['first_name'] ?? '') . ' ' . ($data['last_name'] ?? ''));
unset($data['first_name'], $data['last_name']);
if (($_POST['consent'] ?? '') !== 'yes') $errors['consent'] = 'Please tick this box so we can reply to you.';
if (($data['name'] ?? '') === '' && isset($_POST['name'])) $errors['name'] = 'Please enter your name.';
if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email address.';
if (!empty($data['phone']) && !preg_match('/^\+?[0-9 ()\-]{7,20}$/', $data['phone'])) $errors['phone'] = 'Enter a valid phone number.';
if (!empty($data['contact'])) {
    $c = $data['contact'];
    if (filter_var($c, FILTER_VALIDATE_EMAIL)) $data['email'] = $data['email'] ?? $c;
    elseif (preg_match('/^\+?[0-9 ()\-]{7,20}$/', $c)) $data['phone'] = $data['phone'] ?? $c;
    else $errors['contact'] = 'Enter a phone number or an email address.';
}
if (empty($data['phone']) && empty($data['email']) && !isset($errors['contact'])) $errors[isset($_POST['phone']) ? 'phone' : (isset($_POST['email']) ? 'email' : 'contact')] = 'Give us a phone number or an email address so we can reply.';
if (!empty($data['service']) && !in_array($data['service'], $SERVICES, true)) $errors['service'] = 'Please choose a service from the list.';
if (!empty($data['state']) && !in_array($data['state'], $STATES, true)) $errors['state'] = 'Please choose a state from the list.';
if (!empty($data['form_page']) && !preg_match('#^/[a-z0-9/\-]*$#', $data['form_page'])) $data['form_page'] = '/';
if ($errors) out(422, ['ok' => false, 'message' => 'Please check the highlighted fields.', 'errors' => $errors]);

/* simple spam scoring: links and markup in free text */
$blob = implode(' ', array_merge(array_values($data), array_values($extra)));
$links = preg_match_all('#(https?://|www\.)#i', $blob);
$spam = $links > 2 || preg_match('#<a\s|\[url=|\[link=#i', $blob);

/* record the hit only for accepted submissions */
hit("$PRIVATE/rl/s_$ipHash.json", 900, IP_BURST); hit("$PRIVATE/rl/d_$ipHash.json", 86400, IP_DAILY); hit("$PRIVATE/rl/global.json", 86400, GLOBAL_DAILY);

/* ---------- store (always) ---------- */
$lead = ['time' => date('c', $now), 'page' => $data['form_page'] ?? '', 'fields' => $data, 'extra' => $extra, 'spam' => (bool)$spam,
         'ip' => $ipHash, 'ua' => clean((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 200)];
$leadFile = "$PRIVATE/leads/" . date('Y-m', $now) . '.jsonl';
@file_put_contents($leadFile, json_encode($lead, JSON_UNESCAPED_UNICODE) . "\n", FILE_APPEND | LOCK_EX);
@chmod($leadFile, 0600);
if ($spam) out(200, ['ok' => true]);


/* ---------- minimal authenticated SMTP client (host disables mail()) ---------- */
function smtp_send(array $cfg, string $to, string $subject, string $body, array $headers): bool {
    $tries = [['ssl://localhost', 465, false], ['tcp://localhost', 587, true], ['tcp://localhost', 25, true]];
    if (!empty($cfg['host'])) array_unshift($tries, ['ssl://' . $cfg['host'], 465, false]);
    $ctx = stream_context_create(['ssl' => ['verify_peer' => false, 'verify_peer_name' => false, 'allow_self_signed' => true]]);
    foreach ($tries as [$host, $port, $starttls]) {
        $fp = @stream_socket_client("$host:$port", $errno, $errstr, 8, STREAM_CLIENT_CONNECT, $ctx);
        if (!$fp) continue;
        stream_set_timeout($fp, 10);
        $read = function () use ($fp) { $data = ''; while (($line = fgets($fp, 515)) !== false) { $data .= $line; if (strlen($line) < 4 || $line[3] === ' ') break; } return $data; };
        $cmd = function (string $c, array $ok) use ($fp, $read) { if ($c !== '') fwrite($fp, $c . "\r\n"); $r = $read(); return in_array(substr($r, 0, 3), $ok, true) ? $r : false; };
        try {
            if (!$cmd('', ['220'])) throw new Exception('greet');
            if (!$cmd('EHLO izutrix.com', ['250'])) throw new Exception('ehlo');
            if ($starttls) {
                if (!$cmd('STARTTLS', ['220'])) throw new Exception('starttls');
                if (!stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) throw new Exception('tls');
                if (!$cmd('EHLO izutrix.com', ['250'])) throw new Exception('ehlo2');
            }
            if (!$cmd('AUTH LOGIN', ['334'])) throw new Exception('auth');
            if (!$cmd(base64_encode($cfg['user']), ['334'])) throw new Exception('user');
            if (!$cmd(base64_encode($cfg['pass']), ['235'])) throw new Exception('pass');
            if (!$cmd('MAIL FROM:<' . FROM_EMAIL . '>', ['250'])) throw new Exception('from');
            if (!$cmd('RCPT TO:<' . $to . '>', ['250', '251'])) throw new Exception('rcpt');
            if (!$cmd('DATA', ['354'])) throw new Exception('data');
            $msg = implode("\r\n", array_merge($headers, ['To: ' . $to, 'Subject: ' . $subject, 'Date: ' . date('r'), 'Message-ID: <' . bin2hex(random_bytes(12)) . '@izutrix.com>'])) . "\r\n\r\n";
            $msg .= preg_replace('/^\./m', '..', str_replace("\n", "\r\n", str_replace("\r\n", "\n", $body)));
            if (!$cmd($msg . "\r\n.", ['250'])) throw new Exception('send');
            $cmd('QUIT', ['221']); fclose($fp); return true;
        } catch (Exception $e) {
            @fwrite($fp, "QUIT\r\n"); @fclose($fp);
            $GLOBALS['smtp_err'] = "$host:$port " . $e->getMessage();
        }
    }
    return false;
}

/* ---------- email the team (plain text; headers built only from constants + validated email) ---------- */
$labels = ['name' => 'Name', 'company' => 'Company', 'email' => 'Email', 'phone' => 'Phone / WhatsApp', 'service' => 'Service', 'message' => 'Details'];
$lines = ["New enquiry from the IzuTrix website", str_repeat('=', 40), ''];
foreach ($labels as $k => $l) if (!empty($data[$k])) $lines[] = str_pad($l . ':', 20) . ($k === 'message' ? "\n" . $data[$k] : $data[$k]);
foreach ($extra as $l => $v) $lines[] = str_pad($l . ':', 20) . $v;
$lines[] = ''; $lines[] = 'Sent from: ' . ($data['form_page'] ?? '/') . '   Time: ' . date('D j M Y, H:i', $now);
$body = implode("\n", $lines) . "\n";
$subjectText = 'New website enquiry' . (!empty($data['service']) ? ': ' . $data['service'] : '') . (!empty($data['state']) ? ' (' . $data['state'] . ')' : '');
$subject = '=?UTF-8?B?' . base64_encode(preg_replace('/[\r\n]+/', ' ', $subjectText)) . '?=';
$headers = [
    'From: ' . FROM_NAME . ' <' . FROM_EMAIL . '>',
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: 8bit',
    'X-Mailer: IzuTrix-Site',
];
if (!empty($data['email']) && filter_var($data['email'], FILTER_VALIDATE_EMAIL) && !preg_match('/[\r\n]/', $data['email'])) $headers[] = 'Reply-To: ' . $data['email'];
$sent = false;
$cfgFile = $PRIVATE . '/smtp.php';
if (is_file($cfgFile)) { $cfg = include $cfgFile; if (is_array($cfg) && !empty($cfg['user']) && !empty($cfg['pass'])) $sent = smtp_send($cfg, TO_EMAIL, $subject, $body, $headers); }
if (!$sent && function_exists('mail')) $sent = @mail(TO_EMAIL, $subject, $body, implode("\r\n", $headers), '-f' . FROM_EMAIL);
if (!$sent) @file_put_contents("$PRIVATE/log/mail-errors.log", date('c') . " send failed for lead at {$lead['time']} " . ($GLOBALS['smtp_err'] ?? '') . "\n", FILE_APPEND | LOCK_EX);

out(200, ['ok' => true]);
