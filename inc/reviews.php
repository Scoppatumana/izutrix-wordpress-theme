<?php
/* IzuTrix: Google reviews section on the Home page (client request 30 Nov 2026).
 * Reviews come live from the IzuTrix Google Business Profile through the Google Places API (New).
 * Settings > IzuTrix Settings: "Google Places API key" (required for live reviews) and optional "Google Place ID".
 * Data is cached for 12 hours; the last good result is kept so the section never goes blank if Google is unreachable.
 * Without a key the section still shows, with links to read and leave reviews on Google. */
if (!defined('ABSPATH')) exit;

const IZ_GBP_QUERY = 'IzuTrix, 801 Avenue des Champs Blancs, 35510 Cesson-Sevigne, France';
const IZ_GBP_CID = '10987318519562309121';

function iz_gr_http($method, $url, $key, $mask, $body = null) {
    /* Referer = the site's own address, so keys restricted to "Websites: izutrix.com" also work from the server (6 Dec 2026) */
    $args = ['timeout' => 12, 'headers' => ['X-Goog-Api-Key' => $key, 'X-Goog-FieldMask' => $mask, 'Content-Type' => 'application/json', 'Referer' => home_url('/')]];
    if ($body !== null) $args['body'] = wp_json_encode($body);
    $r = $method === 'POST' ? wp_remote_post($url, $args) : wp_remote_get($url, $args);
    if (is_wp_error($r)) return ['_error' => $r->get_error_message()];
    $j = json_decode(wp_remote_retrieve_body($r), true);
    if (wp_remote_retrieve_response_code($r) !== 200) return ['_error' => isset($j['error']['message']) ? $j['error']['message'] : 'HTTP ' . wp_remote_retrieve_response_code($r)];
    return is_array($j) ? $j : ['_error' => 'bad JSON'];
}

function iz_gr_place_id($key) {
    $pid = trim((string) iz_opt('gplace_id'));
    if ($pid) return $pid;
    $pid = get_option('iz_gplace_id_found');
    if ($pid) return $pid;
    $j = iz_gr_http('POST', 'https://places.googleapis.com/v1/places:searchText', $key, 'places.id,places.displayName,places.formattedAddress', ['textQuery' => IZ_GBP_QUERY, 'languageCode' => 'en']);
    if (!empty($j['places'][0]['id'])) {
        foreach ($j['places'] as $p) {
            if (stripos($p['displayName']['text'] ?? '', 'izutrix') !== false) { update_option('iz_gplace_id_found', $p['id'], false); return $p['id']; }
        }
    }
    update_option('iz_greviews_error', isset($j['_error']) ? $j['_error'] : 'IzuTrix not found by text search', false);
    return '';
}

function iz_google_reviews($force = false) {
    $key = trim((string) iz_opt('gplaces_key'));
    if (!$key) return null;
    $c = get_transient('iz_greviews');
    if ($c && !$force) return $c;
    $data = null;
    $pid = iz_gr_place_id($key);
    if ($pid) {
        $j = iz_gr_http('GET', 'https://places.googleapis.com/v1/places/' . rawurlencode($pid) . '?languageCode=en', $key, 'id,displayName,rating,userRatingCount,reviews,googleMapsUri');
        if (empty($j['_error'])) {
            $rev = [];
            foreach ((array) ($j['reviews'] ?? []) as $r) {
                $txt = $r['text']['text'] ?? ($r['originalText']['text'] ?? '');
                $rev[] = ['name' => $r['authorAttribution']['displayName'] ?? 'Google user', 'author_uri' => $r['authorAttribution']['uri'] ?? '',
                    'photo' => $r['authorAttribution']['photoUri'] ?? '', 'rating' => (int) ($r['rating'] ?? 5), 'text' => $txt,
                    'when' => $r['relativePublishTimeDescription'] ?? '', 'time' => $r['publishTime'] ?? '', 'uri' => $r['googleMapsUri'] ?? ''];
            }
            $data = ['id' => $j['id'] ?? $pid, 'rating' => (float) ($j['rating'] ?? 0), 'count' => (int) ($j['userRatingCount'] ?? 0),
                'maps' => $j['googleMapsUri'] ?? '', 'reviews' => $rev, 'fetched' => time()];
            update_option('iz_greviews_last', $data, false);
            delete_option('iz_greviews_error');
        } else {
            update_option('iz_greviews_error', $j['_error'], false);
        }
    }
    if (!$data) $data = get_option('iz_greviews_last') ?: ['rating' => 0, 'count' => 0, 'reviews' => [], 'id' => $pid, 'maps' => ''];
    set_transient('iz_greviews', $data, $data['reviews'] ? 12 * HOUR_IN_SECONDS : 30 * MINUTE_IN_SECONDS);
    return $data;
}

function iz_gr_stars($n, $size = 18) {
    $o = '<span class="gr-stars" role="img" aria-label="' . esc_attr(round($n, 1) . ' out of 5 stars') . '">';
    for ($i = 1; $i <= 5; $i++) {
        $fill = $n >= $i ? '#FBBC04' : ($n >= $i - 0.5 ? 'url(#grhalf)' : '#CBD5E1');
        $o .= '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" aria-hidden="true"><path fill="' . $fill . '" d="M12 17.3l-6.2 3.7 1.6-7L2 9.2l7.1-.6L12 2l2.9 6.6 7.1.6-5.4 4.8 1.6 7z"/></svg>';
    }
    return $o . '</span>';
}

function iz_gr_glogo() {
    return '<svg class="gr-g" width="22" height="22" viewBox="0 0 48 48" aria-hidden="true"><path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.7 32.7 29.2 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.2 7.9 3.1l5.7-5.7C34 6.1 29.3 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.3-.1-2.4-.4-3.5z"/><path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.7 15.1 19 12 24 12c3.1 0 5.8 1.2 7.9 3.1l5.7-5.7C34 6.1 29.3 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/><path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.1 26.7 36 24 36c-5.2 0-9.6-3.3-11.3-7.9l-6.5 5C9.5 39.6 16.2 44 24 44z"/><path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-.8 2.2-2.2 4.2-4.1 5.6l6.2 5.2C37 39.2 44 34 44 24c0-1.3-.1-2.4-.4-3.5z"/></svg>';
}

function iz_reviews_section() {
    $d = iz_google_reviews();
    $pid = $d['id'] ?? (get_option('iz_gplace_id_found') ?: trim((string) iz_opt('gplace_id')));
    $all = !empty($d['maps']) ? $d['maps'] : ($pid ? 'https://www.google.com/maps/place/?q=place_id:' . rawurlencode($pid) : 'https://maps.google.com/?cid=' . IZ_GBP_CID);
    $write = $pid ? 'https://search.google.com/local/writereview?placeid=' . rawurlencode($pid) : 'https://maps.google.com/?cid=' . IZ_GBP_CID;
    $has = $d && !empty($d['reviews']);
    ob_start(); ?>
<section aria-labelledby="rev-h" class="sec soft iz-reviews"><div class="wrap">
<div class="sec-head split"><div><p class="eyebrow">Testimonials</p><h2 id="rev-h">What Our Clients Say</h2></div>
<div class="gr-summary reveal"><?php echo iz_gr_glogo(); ?><div>
<?php if ($d && $d['count']) : ?><p class="gr-score"><strong><?php echo esc_html(number_format_i18n($d['rating'], 1)); ?></strong> <?php echo iz_gr_stars($d['rating'], 20); ?></p>
<p class="gr-count">Based on <?php echo esc_html(sprintf(_n('%s Google review', '%s Google reviews', $d['count']), number_format_i18n($d['count']))); ?></p>
<?php else : ?><p class="gr-score"><strong>Google reviews</strong></p><p class="gr-count">Read what our clients say about working with IzuTrix.</p><?php endif; ?>
</div></div></div>
<?php if ($has) : ?>
<div class="gr-track" tabindex="0" aria-label="Google reviews"><?php foreach ($d['reviews'] as $r) : $ini = function_exists('mb_substr') ? mb_strtoupper(mb_substr($r['name'], 0, 1)) : strtoupper(substr($r['name'], 0, 1)); ?>
<figure class="gr-card reveal"><div class="gr-top"><?php if ($r['photo']) : ?><img class="gr-av" src="<?php echo esc_url($r['photo']); ?>" alt="" width="44" height="44" loading="lazy" referrerpolicy="no-referrer"><?php else : ?><span class="gr-av gr-ini" aria-hidden="true"><?php echo esc_html($ini); ?></span><?php endif; ?>
<figcaption><?php if ($r['author_uri']) : ?><a href="<?php echo esc_url($r['author_uri']); ?>" target="_blank" rel="noopener nofollow"><?php echo esc_html($r['name']); ?></a><?php else : echo esc_html($r['name']); endif; ?><span><?php echo esc_html($r['when']); ?></span></figcaption><?php echo iz_gr_glogo(); ?></div>
<?php echo iz_gr_stars($r['rating'], 16); ?>
<?php if ($r['text']) : ?><blockquote><p><?php echo nl2br(esc_html($r['text'])); ?></p></blockquote><?php endif; ?>
<?php if ($r['uri']) : ?><a class="gr-more" href="<?php echo esc_url($r['uri']); ?>" target="_blank" rel="noopener nofollow">Read on Google</a><?php endif; ?></figure>
<?php endforeach; ?></div>
<?php endif; ?>
<div class="btns gr-btns"><a class="btn btn-primary" href="<?php echo esc_url($all); ?>" target="_blank" rel="noopener">Read All Reviews on Google</a><a class="btn btn-line" href="<?php echo esc_url($write); ?>" target="_blank" rel="noopener">Leave Us a Review</a></div>
<svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs><linearGradient id="grhalf"><stop offset="50%" stop-color="#FBBC04"/><stop offset="50%" stop-color="#CBD5E1"/></linearGradient></defs></svg>
</div></section>
<?php
    return ob_get_clean();
}

/* insert on the Home page, just before the blog section */
function iz_reviews_inject($h) {
    if (!is_front_page()) return $h;
    $mark = '<section aria-labelledby="blog-h"';
    if (strpos($h, $mark) === false || strpos($h, 'class="sec soft iz-reviews"') !== false) return $h;
    return str_replace($mark, iz_reviews_section() . $mark, $h);
}

/* clear the cache when settings change */
add_action('update_option_iz_settings', function () { delete_transient('iz_greviews'); delete_option('iz_gplace_id_found'); });
