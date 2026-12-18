<?php
/**
 * IzuTrix theme (2026 redesign). Custom design, no page builder.
 * Page text and photos: Pages > Edit ("Page content" box).
 * Email and address: Settings > IzuTrix Settings. Articles: Posts.
 */
if (!defined('ABSPATH')) exit;
define('IZ_T', get_template_directory_uri());
define('IZ_DIR', get_template_directory());
require IZ_DIR . '/inc/data.php';
require IZ_DIR . '/inc/reviews.php'; // Google reviews section on Home (30 Nov 2026)   // generated: services, category -> service map, blog cover images

/* ---------------- setup ---------------- */
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('responsive-embeds');
});
foreach ([['wp_head', 'print_emoji_detection_script', 7], ['wp_print_styles', 'print_emoji_styles', 10], ['admin_print_scripts', 'print_emoji_detection_script', 10],
    ['admin_print_styles', 'print_emoji_styles', 10], ['wp_head', 'wp_generator', 10], ['wp_head', 'rsd_link', 10], ['wp_head', 'wlwmanifest_link', 10],
    ['wp_head', 'wp_shortlink_wp_head', 10], ['wp_head', 'wp_oembed_add_discovery_links', 10], ['wp_head', 'rest_output_link_wp_head', 10], ['wp_head', 'wp_site_icon', 99]] as $r) {
    remove_action($r[0], $r[1], $r[2]);
}
add_action('wp', function () {
    if (is_admin() || is_singular('post') || iz_has_extra()) return;
    remove_action('wp_enqueue_scripts', 'wp_enqueue_global_styles');
    remove_action('wp_footer', 'wp_enqueue_global_styles', 1);
    remove_action('wp_enqueue_scripts', 'wp_enqueue_classic_theme_styles');
    remove_action('wp_head', 'wp_print_auto_sizes_contain_css_fix', 1);
});

add_action('wp_enqueue_scripts', function () {
    $css = IZ_DIR . '/assets/css/site.min.css';
    $c = (string) file_get_contents($css);
    $c = str_replace(['url(../', "url('../", 'url("../'], ['url(' . IZ_T . '/assets/', "url('" . IZ_T . '/assets/', 'url("' . IZ_T . '/assets/'], $c);
    wp_register_style('iz-site', false, [], filemtime($css));
    wp_enqueue_style('iz-site');
    wp_add_inline_style('iz-site', $c . "\n" . (string) file_get_contents(IZ_DIR . '/assets/css/wp-extra.css'));
    foreach (['site'] as $j) { // chat widget removed at client request (review, 26 Nov 2026); add 'chat' back to restore
        $f = IZ_DIR . "/assets/js/$j.js";
        wp_enqueue_script("iz-$j", IZ_T . "/assets/js/$j.js", [], filemtime($f), ['in_footer' => true, 'strategy' => 'defer']);
    }
    if (!is_singular('post') && !iz_has_extra()) {
        foreach (['wp-block-library', 'wp-block-library-theme', 'classic-theme-styles', 'global-styles'] as $h) wp_dequeue_style($h);
    }
}, 20);

add_action('wp_head', function () {
    echo '<meta name="theme-color" content="#0B1324">' . "\n";
    foreach (['sora-latin-wght-normal.woff2', 'inter-latin-wght-normal-v2.woff2'] as $f) echo '<link rel="preload" href="' . esc_url(IZ_T . "/assets/fonts/$f") . '" as="font" type="font/woff2" crossorigin>' . "\n";
    echo '<link rel="icon" type="image/svg+xml" href="' . esc_url(IZ_T . '/assets/img/logo/favicon.svg') . '"><link rel="icon" type="image/png" sizes="64x64" href="' . esc_url(IZ_T . '/assets/img/logo/favicon.png') . '"><link rel="apple-touch-icon" href="' . esc_url(IZ_T . '/assets/img/logo/apple-touch-icon.png') . '">' . "\n";
    if (is_front_page()) {
        iz_use('home');
        $s = iz_slide('hero1');
        printf('<link rel="preload" as="image" href="%s" imagesrcset="%s" imagesizes="100vw" fetchpriority="high">' . "\n", esc_url($s['src']), esc_attr($s['srcset']));
    }
}, 2);

/* Google tag (Site Kit): loaded on the visitor's first interaction only, so analytics never slows the first paint */
add_filter('script_loader_tag', function ($tag, $handle) {
    if ($handle === 'google_gtagjs' && !is_admin()) return str_replace(' src=', ' data-izdelay=', $tag);
    return $tag;
}, 20, 2);
add_action('wp_footer', function () {
    echo "<script>(function(){var d=0;function go(){if(d)return;d=1;document.querySelectorAll('script[data-izdelay]').forEach(function(s){var n=document.createElement('script');n.async=true;n.src=s.getAttribute('data-izdelay');document.head.appendChild(n);});}['scroll','touchstart','pointerdown','mousemove','keydown'].forEach(function(e){addEventListener(e,go,{once:true,passive:true});});})();</script>\n";
}, 99);

/* ---------------- site settings (Settings > IzuTrix Settings) ---------------- */
function iz_defaults() {
    return ['email' => 'info@izutrix.com', 'address' => '801 Avenue des Champs Blancs, 35510 Cesson-Sévigné, France',
        'maps' => 'https://www.google.com/maps/place/IzuTrix/@48.132961,-1.6198034,17z/data=!3m1!4b1!4m6!3m5!1s0x480edf9ee3cc6b07:0x987acbfaf0950e01!8m2!3d48.132961!4d-1.6198034!16s%2Fg%2F11yl_k6kk3',
        'gplaces_key' => '', 'gplace_id' => ''];
}
function iz_opt($k) {
    static $o = null;
    if ($o === null) $o = wp_parse_args(array_filter((array) get_option('iz_settings', [])), iz_defaults());
    return isset($o[$k]) ? $o[$k] : '';
}
add_action('admin_menu', function () {
    add_options_page('IzuTrix website settings', 'IzuTrix Settings', 'manage_options', 'iz-settings', 'iz_settings_page');
});
add_action('admin_init', function () {
    register_setting('iz_settings', 'iz_settings', ['sanitize_callback' => function ($in) {
        $out = [];
        foreach (iz_defaults() as $k => $d) {
            $v = isset($in[$k]) ? trim(wp_unslash($in[$k])) : '';
            if ($k === 'gplaces_key' && $v === '') { $prev = (array) get_option('iz_settings', []); $v = isset($prev['gplaces_key']) ? $prev['gplaces_key'] : ''; } // blank = keep the saved key
            $out[$k] = $k === 'email' ? sanitize_email($v) : ($k === 'maps' ? esc_url_raw($v) : sanitize_text_field($v));
        }
        return $out;
    }]);
});
function iz_settings_page() {
    $o = wp_parse_args(array_filter((array) get_option('iz_settings', [])), iz_defaults());
    $labels = ['email' => 'Public email address', 'address' => 'Business address', 'maps' => 'Google Maps link', 'gplaces_key' => 'Google Places API key (for the Home page reviews)', 'gplace_id' => 'Google Place ID (optional, found automatically)'];
    echo '<div class="wrap"><h1>IzuTrix website settings</h1><p>These details appear in the header menu, footer and contact sections across the whole website. Website enquiries are emailed to info@izutrix.com.</p><form method="post" action="options.php">';
    settings_fields('iz_settings');
    echo '<table class="form-table">';
    foreach ($labels as $k => $l) {
        if ($k === 'gplaces_key') { printf('<tr><th><label for="iz-%1$s">%2$s</label></th><td><input class="large-text" type="password" autocomplete="off" id="iz-%1$s" name="iz_settings[%1$s]" value="" placeholder="%3$s"><p class="description">Reviews from the IzuTrix Google Business Profile appear on the Home page once a key is saved. Leave blank to keep the current key.</p></td></tr>', esc_attr($k), esc_html($l), $o[$k] ? esc_attr__('A key is saved') : 'Paste the API key here'); continue; }
        printf('<tr><th><label for="iz-%1$s">%2$s</label></th><td><input class="large-text" id="iz-%1$s" name="iz_settings[%1$s]" value="%3$s"></td></tr>', esc_attr($k), esc_html($l), esc_attr($o[$k]));
    }
    $err = get_option('iz_greviews_error'); $last = get_option('iz_greviews_last');
    if ($o['gplaces_key']) echo '<tr><th>Reviews status</th><td>' . ($err ? '<span style="color:#b32d2e">Google said: ' . esc_html($err) . '</span>' : ($last ? esc_html(sprintf('Working: %s reviews shown, rating %s from %s reviews, last updated %s ago.', count($last['reviews']), $last['rating'], $last['count'], human_time_diff($last['fetched'])))  : 'Not fetched yet: open the Home page once.')) . '</td></tr>';
    echo '</table>';
    submit_button();
    echo '</form></div>';
}

/* ---------------- page fields ---------------- */
$GLOBALS['iz_f'] = [];
function iz_fields($key) {
    static $c = [];
    if (!isset($c[$key])) {
        $f = IZ_DIR . "/fields/$key.json";
        $m = [];
        if (file_exists($f)) foreach ((array) json_decode(file_get_contents($f), true) as $x) $m[$x['key']] = $x;
        $c[$key] = $m;
    }
    return $c[$key];
}
function iz_use($key) { $GLOBALS['iz_f'] = iz_fields($key); }
function iz_pid() {
    if (is_home() && !is_front_page()) return (int) get_option('page_for_posts');
    if (is_front_page() && get_option('show_on_front') === 'page') return (int) get_option('page_on_front');
    return (int) get_queried_object_id();
}
function iz_tokens($s) {
    return strtr((string) $s, ['{email}' => esc_html(iz_opt('email')), '{address}' => esc_html(iz_opt('address')), '{maps}' => esc_url(iz_opt('maps')), '{T}' => IZ_T]);
}
function iz_val($k) {
    $pid = iz_pid();
    $v = $pid ? get_post_meta($pid, 'iz_' . $k, true) : '';
    if ($v === '' || $v === false) $v = isset($GLOBALS['iz_f'][$k]) ? $GLOBALS['iz_f'][$k]['default'] : '';
    return $v;
}
function iz($k, $html = true) {
    $v = iz_tokens(iz_val($k));
    if (!$html) { echo esc_attr(trim(wp_strip_all_tags($v))); return; }
    echo $v; // defaults are theme code; saved values pass wp_kses_post on save
}
function iz_default_alt($f) { return preg_match('/alt="([^"]*)"/', $f['default'], $m) ? html_entity_decode($m[1]) : ''; }
function iz_img($k) {
    $f = isset($GLOBALS['iz_f'][$k]) ? $GLOBALS['iz_f'][$k] : null;
    if (!$f) return;
    $id = (int) get_post_meta(iz_pid(), 'iz_' . $k, true);
    if ($id && wp_attachment_is_image($id)) {
        $a = isset($f['attrs']) ? $f['attrs'] : [];
        $attr = ['decoding' => 'async', 'sizes' => isset($a['sizes']) ? $a['sizes'] : '(max-width: 900px) 100vw, 50vw'];
        if (!empty($a['class'])) $attr['class'] = is_array($a['class']) ? implode(' ', $a['class']) : $a['class'];
        if (!empty($a['fetchpriority'])) { $attr['fetchpriority'] = 'high'; $attr['loading'] = false; } else $attr['loading'] = 'lazy';
        if (!empty($a['style'])) $attr['style'] = $a['style'];
        if (get_post_meta($id, '_wp_attachment_image_alt', true) === '') $attr['alt'] = iz_default_alt($f);
        echo wp_get_attachment_image($id, 'full', false, $attr);
        return;
    }
    echo iz_tokens($f['default']);
}
/* home slideshow */
function iz_slide($k) {
    $f = isset($GLOBALS['iz_f'][$k]) ? $GLOBALS['iz_f'][$k] : null;
    $pid = (int) get_option('page_on_front');
    $id = $pid ? (int) get_post_meta($pid, 'iz_' . $k, true) : 0;
    if ($id && wp_attachment_is_image($id)) return ['src' => wp_get_attachment_image_url($id, 'large'), 'srcset' => (string) wp_get_attachment_image_srcset($id, 'full'), 'pos' => '50% 50%'];
    $d = $f ? $f['default'] : ['src' => '', 'srcset' => '', 'pos' => '50% 50%'];
    return ['src' => iz_tokens($d['src']), 'srcset' => iz_tokens($d['srcset']), 'pos' => $d['pos']];
}
function iz_hero_json() {
    $o = [];
    foreach (['hero1', 'hero2', 'hero3', 'hero4', 'hero5'] as $k) if (isset($GLOBALS['iz_f'][$k])) $o[] = iz_slide($k);
    return wp_json_encode($o, JSON_UNESCAPED_SLASHES);
}
function iz_hero_first() {
    $pid = (int) get_option('page_on_front');
    if ($pid && (int) get_post_meta($pid, 'iz_hero1', true)) {
        $s = iz_slide('hero1');
        printf('<img class="on" src="%s" srcset="%s" sizes="100vw" alt="" width="1200" height="800" fetchpriority="high" decoding="async" style="object-position:%s">', esc_url($s['src']), esc_attr($s['srcset']), esc_attr($s['pos']));
        return;
    }
    echo iz_tokens($GLOBALS['iz_f']['hero1']['first']);
}
function iz_has_extra() {
    if (!is_page() && !is_front_page() && !is_home()) return false;
    return trim((string) get_post_meta(iz_pid(), 'iz_extra', true)) !== '';
}
function iz_extra() {
    $v = trim((string) get_post_meta(iz_pid(), 'iz_extra', true));
    if ($v === '') return;
    echo '<section class="sec iz-extra"><div class="wrap narrow prose">' . apply_filters('the_content', $v) . '</div></section>';
}

/* ---------------- blog ---------------- */
function iz_blog_url() { $p = (int) get_option('page_for_posts'); return $p ? get_permalink($p) : home_url('/blog/'); }
function iz_cats($p) {
    $c = get_the_category(is_object($p) ? $p->ID : $p);
    $o = [];
    foreach ($c as $x) if ($x->slug !== 'uncategorized') $o[] = $x;
    return $o ?: $c;
}
function iz_post_img($p, $sizes, $lazy = true, $alt = '') {
    $p = get_post($p);
    $la = $lazy ? ['loading' => 'lazy'] : ['fetchpriority' => 'high', 'loading' => false];
    if (has_post_thumbnail($p)) return get_the_post_thumbnail($p, 'full', ['alt' => $alt, 'decoding' => 'async', 'sizes' => $sizes] + $la);
    $b = isset($GLOBALS['IZ_BLOGIMG'][$p->ID]) ? $GLOBALS['IZ_BLOGIMG'][$p->ID] : null;
    if (!$b) {
        // first image inside the article
        if (preg_match('/<img[^>]+src="([^"]+)"[^>]*>/i', $p->post_content, $m)) {
            $id = attachment_url_to_postid(preg_replace('/-\d+x\d+(?=\.\w+$)/', '', $m[1]));
            if ($id) return wp_get_attachment_image($id, 'full', false, ['alt' => $alt, 'decoding' => 'async', 'sizes' => $sizes] + $la);
            return sprintf('<img src="%s" alt="%s" decoding="async"%s>', esc_url($m[1]), esc_attr($alt), $lazy ? ' loading="lazy"' : ' fetchpriority="high"');
        }
        $b = $GLOBALS['IZ_BLOGIMG']['fallback'];
    }
    $ss = [];
    foreach ($b['v'] as $v) $ss[] = IZ_T . '/assets/' . $v[1] . ' ' . $v[0] . 'w';
    return sprintf('<img src="%s" srcset="%s" sizes="%s" alt="%s" width="%d" height="%d" decoding="async"%s>', esc_url(IZ_T . '/assets/' . $b['src']), esc_attr(implode(', ', $ss)),
        esc_attr($sizes), esc_attr($alt), $b['w'], $b['h'], $lazy ? ' loading="lazy"' : ' fetchpriority="high"');
}
function iz_excerpt($p, $n) {
    $p = get_post($p);
    $e = $p->post_excerpt !== '' ? $p->post_excerpt : $p->post_content;
    $e = trim(preg_replace('/\s+/u', ' ', html_entity_decode(wp_strip_all_tags(strip_shortcodes($e)), ENT_QUOTES, 'UTF-8')));
    if (mb_strlen($e) > $n) { $e = mb_substr($e, 0, $n); $e = preg_replace('/\s+\S*$/u', '', $e) . '…'; }
    return $e;
}
function iz_card($p, $sizes = '(max-width: 640px) calc(100vw - 40px), (max-width: 1000px) calc(50vw - 32px), 368px') {
    $p = get_post($p);
    $u = get_permalink($p);
    $cats = iz_cats($p);
    $t = get_the_title($p);
    printf('<article class="post reveal" data-cats="%1$s"><a class="ph" href="%2$s" tabindex="-1" aria-hidden="true">%3$s</a><div class="body"><p class="meta"><span class="cat">%4$s</span><span>%5$s</span></p><h3><a href="%2$s">%6$s</a></h3><p class="ex">%7$s</p><a class="tlink" href="%2$s" aria-label="Read the article: %8$s">Read the article</a></div></article>',
        esc_attr(implode(' ', wp_list_pluck($cats, 'slug'))), esc_url($u), iz_post_img($p, $sizes), esc_html($cats ? html_entity_decode($cats[0]->name) : 'Article'),
        esc_html(get_the_date('j M Y', $p)), esc_html($t), esc_html(iz_excerpt($p, 150)), esc_attr(wp_strip_all_tags($t)));
}
function iz_latest_cards($n = 3) {
    foreach (get_posts(['numberposts' => $n, 'post_status' => 'publish']) as $p) iz_card($p, '(max-width: 640px) calc(100vw - 40px), (max-width: 900px) calc(50vw - 32px), 368px');
}
function iz_blog_feature() {
    $q = $GLOBALS['wp_query'];
    if (!$q->have_posts() || is_paged()) return;
    $p = $q->posts[0];
    $u = get_permalink($p); $t = get_the_title($p); $cats = iz_cats($p);
    printf('<article class="feature-post reveal" data-cats="%1$s"><a class="ph" href="%2$s" tabindex="-1" aria-hidden="true">%3$s</a>' . "\n" . '<div class="body"><p class="meta"><span class="cat">Latest article · %4$s</span><span>%5$s</span></p><h2><a href="%2$s">%6$s</a></h2><p class="lead">%7$s</p><a class="btn btn-primary" href="%2$s" aria-label="Read the article: %8$s">Read the article <span class="arr" aria-hidden="true">→</span></a></div></article>',
        esc_attr(implode(' ', wp_list_pluck($cats, 'slug'))), esc_url($u), iz_post_img($p, '(max-width: 900px) calc(100vw - 40px), 620px', false), esc_html($cats ? html_entity_decode($cats[0]->name) : 'Article'),
        esc_html(get_the_date('j M Y', $p)), esc_html($t), esc_html(iz_excerpt($p, 230)), esc_attr(wp_strip_all_tags($t)));
}
function iz_blog_chips() {
    $used = [];
    foreach ($GLOBALS['wp_query']->posts as $p) foreach (iz_cats($p) as $c) if ($c->slug !== 'uncategorized') $used[$c->slug] = $c;
    if (count($used) < 2) return;
    echo '<div class="chips" role="group" aria-label="Filter by category"><button type="button" class="chip" aria-pressed="true" data-f="">All articles</button>';
    foreach ($used as $c) printf('<button type="button" class="chip" aria-pressed="false" data-f="%s">%s</button>', esc_attr($c->slug), esc_html(html_entity_decode($c->name)));
    echo '</div>';
}
function iz_blog_grid() {
    $q = $GLOBALS['wp_query'];
    echo '<div class="grid c3 posts">';
    foreach ($q->posts as $i => $p) { if ($i === 0 && !is_paged() && is_home()) continue; iz_card($p); }
    echo '<a class="tile-cta reveal" href="/contact/"><span class="no">Have a question?</span><b>Talk to IzuTrix about your IT, marketing or automation needs</b><span class="tlink">Send My Enquiry</span></a></div>';
}
add_action('pre_get_posts', function ($q) {
    if (!is_admin() && $q->is_main_query() && ($q->is_home() || $q->is_category() || $q->is_tag())) $q->set('posts_per_page', 60);
});
/* article body: same clean-up as the design build */
add_filter('the_content', function ($c) {
    if (!is_singular('post') || !in_the_loop()) return $c;
    $c = preg_replace('/\sstyle="[^"]*"/', '', $c);
    $c = preg_replace('#<p>\s*(&nbsp;|\x{00A0})?\s*</p>#u', '', $c);
    $c = preg_replace('#<h1([^>]*)>(.*?)</h1>#s', '<h2$1>$2</h2>', $c);
    if (preg_match_all('#<h2[^>]*>(.*?)</h2>#s', $c, $m) && count($m[0]) >= 3) {
        $n = 0;
        $c = preg_replace_callback('#<h2([^>]*)>#', function ($x) use (&$n) { $n++; return '<h2 id="s' . $n . '"' . preg_replace('/\sid="[^"]*"/', '', $x[1]) . '>'; }, $c);
        $GLOBALS['iz_toc'] = array_slice(array_map(function ($h) { return trim(html_entity_decode(wp_strip_all_tags($h), ENT_QUOTES, 'UTF-8')); }, $m[1]), 0, 10);
    }
    return preg_replace('#(?<!<div class="tbl">)<table#', '<div class="tbl"><table', str_replace('</table>', '</table></div>', $c));
}, 20);

/* ---------------- header / footer ---------------- */
function iz_page_open() {
    ob_start();
    ?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open();
    include IZ_DIR . '/parts/header.php';
}
function iz_page_close() {
    include IZ_DIR . '/parts/footer.php';
    wp_footer();
    echo "\n</body></html>\n";
    $h = ob_get_clean();
    echo iz_finish($h);
}
function iz_finish($h) {
    // pages that open on a light (white) hero get the dark-text header, as in the design build
    if (preg_match('#<main id="main">\s*(<article class="single">|<section class="post-hero">)#', $h)) $h = str_replace('<header class="hdr">', '<header class="hdr light">', $h);
    // mark the current menu item
    $req = trailingslashit(strtok($_SERVER['REQUEST_URI'] ?? '/', '?'));
    if (is_singular('post') || is_category()) $req = '/blog/';
    $h = preg_replace_callback('#<nav class="nav"[^>]*>.*?</nav>|<nav aria-label="Mobile">.*?</nav>#s', function ($m) use ($req) {
        return preg_replace('#<a((?: class="[^"]*")?) href="' . preg_quote($req, '#') . '">#', '<a$1 href="' . $req . '" aria-current="page">', $m[0], 1);
    }, $h);
    // no Privacy Policy page published yet: keep the words, drop the dead link
    $pp = get_page_by_path('privacy-policy');
    if (!$pp || $pp->post_status !== 'publish') {
        $h = str_replace(['<a href="/privacy-policy/">Privacy Policy</a> · ', 'as described in the <a href="/privacy-policy/">Privacy Policy</a>'], ['', 'as described on this website'], $h);
        $h = str_replace('<a href="/privacy-policy/">Privacy Policy</a>', '', $h);
    }
    if (function_exists('iz_reviews_inject')) $h = iz_reviews_inject($h);
    return $h;
}

/* ---------------- old URLs -> new homes (301) ---------------- */
add_action('template_redirect', function () {
    $map = ['our-services' => '/services/', 'about-us' => '/about/', 'contact-us' => '/contact/'];
    $p = trim((string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    if (isset($map[$p]) && is_404()) { wp_safe_redirect(home_url($map[$p]), 301); exit; }
}, 1);

/* ---------------- templates by page slug ---------------- */
function iz_key_for_post($post) {
    if (!$post || !isset($post->post_type) || $post->post_type !== 'page') return '';
    if ((int) get_option('page_on_front') === (int) $post->ID) return 'home';
    if ((int) get_option('page_for_posts') === (int) $post->ID) return 'blog';
    if ($post->post_parent) return '';
    $k = str_replace('-', '_', $post->post_name);
    return file_exists(IZ_DIR . "/fields/$k.json") ? $k : '';
}
add_filter('template_include', function ($t) {
    if (is_page() && !is_front_page() && !is_home()) {
        $k = iz_key_for_post(get_queried_object());
        if ($k && file_exists(IZ_DIR . "/tpl-$k.php")) return IZ_DIR . "/tpl-$k.php";
    }
    return $t;
}, 99);

/* ---------------- admin: "Page content" editor ---------------- */
add_filter('use_block_editor_for_post', function ($use, $post) { return iz_key_for_post($post) ? false : $use; }, 50, 2);
add_action('load-post.php', function () {
    $post = isset($_GET['post']) ? get_post((int) $_GET['post']) : null;
    if (iz_key_for_post($post)) remove_post_type_support('page', 'editor');
});
add_action('add_meta_boxes_page', function ($post) {
    if (!iz_key_for_post($post)) return;
    add_meta_box('iz_fields', 'Page content: text and photos', 'iz_box', 'page', 'normal', 'high');
    add_meta_box('iz_extra_box', 'Extra section (optional, shows near the bottom of the page)', 'iz_extra_box', 'page', 'normal', 'default');
});
add_action('admin_enqueue_scripts', function ($hook) {
    if (!in_array($hook, ['post.php', 'post-new.php'], true)) return;
    wp_enqueue_media();
    wp_enqueue_script('iz-admin', IZ_T . '/assets/js/admin.js', ['jquery'], filemtime(IZ_DIR . '/assets/js/admin.js'), true);
    wp_add_inline_style('wp-admin', '.iz-sec{border:1px solid #dcdcde;border-radius:6px;margin:0 0 10px;background:#fff}.iz-sec>summary{cursor:pointer;padding:10px 14px;font-weight:600;font-size:14px}.iz-sec .iz-in{padding:4px 14px 14px}.iz-f{margin:0 0 12px}.iz-f label{display:block;font-weight:600;margin:0 0 4px;color:#1d2327}.iz-f textarea{width:100%}.iz-img{display:flex;gap:12px;align-items:center}.iz-img img{width:150px;height:100px;object-fit:cover;border-radius:4px;background:#f0f0f1}.iz-help{color:#50575e;margin:0 0 12px}');
});
function iz_box($post) {
    $key = iz_key_for_post($post);
    wp_nonce_field('iz_save', 'iz_nonce');
    echo '<p class="iz-help">Edit the words and photos for each part of this page, then click <b>Update</b>. Leave a box as it is to keep the original text. Codes like <code>{email}</code> and <code>{address}</code> fill in automatically from <a href="' . esc_url(admin_url('options-general.php?page=iz-settings')) . '">Settings › IzuTrix Settings</a>. The page title for Google is set in the All in One SEO box below.</p>';
    $secs = [];
    foreach (iz_fields($key) as $f) $secs[$f['section']][] = $f;
    $first = true;
    foreach ($secs as $sec => $fs) {
        printf('<details class="iz-sec"%s><summary>%s</summary><div class="iz-in">', $first ? ' open' : '', esc_html($sec));
        $first = false;
        foreach ($fs as $f) {
            $k = $f['key'];
            $v = get_post_meta($post->ID, 'iz_' . $k, true);
            if ($f['type'] === 'image' || $f['type'] === 'slide') {
                $def = $f['type'] === 'slide' ? iz_tokens($f['default']['src']) : (preg_match('/src="([^"]+)"/', $f['default'], $m) ? str_replace('{T}', IZ_T, $m[1]) : '');
                $src = ($v && wp_attachment_is_image((int) $v)) ? wp_get_attachment_image_url((int) $v, 'medium') : $def;
                printf('<div class="iz-f"><label>%1$s</label><div class="iz-img" data-def="%2$s"><img src="%3$s" alt=""><input type="hidden" name="iz[%4$s]" value="%5$s"><span><button type="button" class="button iz-pick">Choose photo</button> <button type="button" class="button-link iz-reset">Use original</button></span></div></div>',
                    esc_html($f['label']), esc_url($def), esc_url($src), esc_attr($k), esc_attr($v));
            } else {
                $val = ($v === '' || $v === false) ? $f['default'] : $v;
                $rows = max(1, min(8, (int) ceil(strlen(wp_strip_all_tags($val)) / 90)));
                printf('<div class="iz-f"><label for="iz-%1$s">%2$s</label><textarea id="iz-%1$s" name="iz[%1$s]" rows="%3$d">%4$s</textarea></div>', esc_attr($k), esc_html($f['label']), $rows, esc_textarea($val));
            }
        }
        echo '</div></details>';
    }
}
function iz_extra_box($post) {
    echo '<p class="iz-help">Anything you add here (text, photos) appears as an extra section at the bottom of the page. Leave empty if not needed.</p>';
    wp_editor((string) get_post_meta($post->ID, 'iz_extra', true), 'izextra', ['textarea_name' => 'iz_extra', 'textarea_rows' => 8, 'media_buttons' => true]);
}
add_action('save_post_page', function ($id, $post) {
    if (!isset($_POST['iz_nonce']) || !wp_verify_nonce($_POST['iz_nonce'], 'iz_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_page', $id)) return;
    $fields = iz_fields(iz_key_for_post($post));
    $norm = function ($s) { return trim(preg_replace('/\s+/', ' ', (string) $s)); };
    foreach ((array) (isset($_POST['iz']) ? $_POST['iz'] : []) as $k => $raw) {
        if (!isset($fields[$k])) continue;
        $f = $fields[$k];
        $raw = wp_unslash($raw);
        if ($f['type'] === 'image' || $f['type'] === 'slide') {
            $n = (int) $raw;
            if ($n) update_post_meta($id, 'iz_' . $k, $n); else delete_post_meta($id, 'iz_' . $k);
            continue;
        }
        $v = $f['type'] === 'number' ? preg_replace('/[^0-9]/', '', $raw) : wp_kses_post($raw);
        if ($norm($v) === '' || $norm($v) === $norm($f['default'])) delete_post_meta($id, 'iz_' . $k);
        else update_post_meta($id, 'iz_' . $k, $v);
    }
    if (isset($_POST['iz_extra'])) {
        $e = wp_kses_post(wp_unslash($_POST['iz_extra']));
        if (trim($e) === '') delete_post_meta($id, 'iz_extra'); else update_post_meta($id, 'iz_extra', $e);
    }
}, 10, 2);
