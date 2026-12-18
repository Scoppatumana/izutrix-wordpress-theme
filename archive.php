<?php
if (!defined('ABSPATH')) exit;
iz_page_open();
$t = is_category() ? single_cat_title('', false) : (is_search() ? 'Search results' : (is_tag() ? single_tag_title('', false) : 'Articles'));
?>
<main id="main">
<section class="post-hero"><div class="wrap narrow"><nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a> <span class="sep">/</span> <a href="/blog/">Blog</a> <span class="sep">/</span> <span aria-current="page"><?php echo esc_html($t); ?></span></nav>
<p class="eyebrow">IzuTrix Blog</p><h1><?php echo esc_html($t); ?></h1><?php if (is_category() && category_description()) echo '<div class="sub">' . wp_kses_post(category_description()) . '</div>'; ?></div></section>
<section class="sec"><div class="wrap"><?php if (have_posts()) iz_blog_grid(); else echo '<p>No articles found.</p>'; ?></div></section>
<?php include IZ_DIR . '/parts/cta-post.php'; ?>
</main>
<?php iz_page_close();
