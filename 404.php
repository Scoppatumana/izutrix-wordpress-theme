<?php
if (!defined('ABSPATH')) exit;
iz_page_open(); ?>
<main id="main">
<section class="post-hero"><div class="wrap narrow"><nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a> <span class="sep">/</span> <span aria-current="page">Page not found</span></nav>
<p class="eyebrow">Error 404</p><h1>We Couldn't Find That Page</h1><p class="sub">The page may have moved or the link may be out of date. Try one of these instead.</p>
<div class="btns" style="margin-top:28px"><a class="btn btn-primary" href="/services/">Explore Our Services <span class="arr">→</span></a><a class="btn btn-ghost-dark" href="/contact/">Get in Touch</a></div></div></section>
<section class="sec"><div class="wrap"><div class="sec-head"><p class="eyebrow">From the blog</p><h2>Latest Articles</h2></div><div class="grid c3"><?php iz_latest_cards(3); ?></div></div></section>
</main>
<?php iz_page_close();
