<?php
if (!defined('ABSPATH')) exit;
iz_page_open();
while (have_posts()) : the_post();
    $pid = get_the_ID();
    $cats = iz_cats($pid);
    $c0 = $cats ? $cats[0] : null;
    $t = get_the_title();
    $content = apply_filters('the_content', get_the_content());
    $words = str_word_count(wp_strip_all_tags($content));
    $mins = max(1, (int) round($words / 220));
    $short = mb_strlen(wp_strip_all_tags($t)) < 48 ? wp_strip_all_tags($t) : preg_replace('/\s+\S*$/u', '', mb_substr(wp_strip_all_tags($t), 0, 46)) . '…';
    $svc = iz_service_for_post($cats);
    $u = get_permalink(); ?>
<main id="main"><article class="single">
<header class="post-hero"><div class="wrap narrow"><nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a> <span class="sep">/</span> <a href="/blog/">Blog</a> <span class="sep">/</span> <span aria-current="page"><?php echo esc_html($short); ?></span></nav>
<p class="meta"><a class="cat" href="<?php echo esc_url($c0 && $c0->slug !== 'uncategorized' ? get_category_link($c0) : iz_blog_url()); ?>"><?php echo esc_html($c0 ? html_entity_decode($c0->name) : 'Article'); ?></a><span><?php echo esc_html(get_the_date('j M Y')); ?></span><span><?php echo (int) $mins; ?> min read</span><span>By IzuTrix</span></p>
<h1><?php echo esc_html(wp_strip_all_tags($t)); ?></h1><p class="sub"><?php echo esc_html(iz_excerpt($pid, 155)); ?></p></div></header>
<div class="wrap narrow"><div class="cover"><?php echo iz_post_img($pid, '(max-width: 1000px) calc(100vw - 40px), 912px', false, wp_strip_all_tags($t)); ?></div></div>
<div class="wrap post-layout">
<div class="prose"><?php echo $content; ?>
<div class="share"><span>Share this article</span><a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo esc_attr(rawurlencode($u)); ?>" target="_blank" rel="noopener">LinkedIn</a><a href="https://twitter.com/intent/tweet?url=<?php echo esc_attr(rawurlencode($u)); ?>" target="_blank" rel="noopener">X</a><a href="mailto:?subject=<?php echo esc_attr(rawurlencode(wp_strip_all_tags($t))); ?>&amp;body=<?php echo esc_attr(rawurlencode($u)); ?>">Email</a></div>
</div>
<aside class="side">
<?php if (!empty($GLOBALS['iz_toc'])) { echo '<div class="sidecard plain toc"><h2>In this article</h2><ol>'; foreach ($GLOBALS['iz_toc'] as $i => $h) printf('<li><a href="#s%d">%s</a></li>', $i + 1, esc_html($h)); echo '</ol></div>'; } ?>
<div class="sidecard"><span class="no" style="color:#93C5FD">Related service</span><h2><?php echo esc_html($svc['name']); ?></h2><p><?php echo esc_html($svc['copy']); ?></p><a class="btn btn-green" href="/<?php echo esc_attr($svc['slug']); ?>/">Explore <?php echo esc_html($svc['name']); ?> <span class="arr">→</span></a></div>
<div class="sidecard plain"><h2>Need help with this?</h2><p>Describe what is happening in your business and we will direct your enquiry to the right service.</p><a class="tlink" href="/contact/">Send My Enquiry</a></div>
</aside>
</div></article>
<?php
    $ids = $cats ? wp_list_pluck($cats, 'term_id') : [];
    $rel = $ids ? get_posts(['numberposts' => 3, 'post__not_in' => [$pid], 'category__in' => $ids, 'post_status' => 'publish']) : [];
    if (count($rel) < 3) $rel = array_merge($rel, get_posts(['numberposts' => 3 - count($rel), 'post__not_in' => array_merge([$pid], wp_list_pluck($rel, 'ID')), 'post_status' => 'publish']));
    if ($rel) : ?>
<section class="sec soft" aria-labelledby="more-h"><div class="wrap">
<div class="sec-head split"><div><p class="eyebrow">Keep reading</p><h2 id="more-h">More From the IzuTrix Blog</h2></div><p class="lead"><a class="tlink" href="/blog/">All articles</a></p></div>
<div class="grid c3"><?php foreach ($rel as $r) iz_card($r); ?></div>
</div></section>
<?php endif;
    include IZ_DIR . '/parts/cta-post.php'; ?>
</main>
<?php endwhile;
iz_page_close();
