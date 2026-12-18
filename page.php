<?php
if (!defined('ABSPATH')) exit;
iz_page_open();
while (have_posts()) : the_post(); ?>
<main id="main">
<section class="post-hero"><div class="wrap narrow"><nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a> <span class="sep">/</span> <span aria-current="page"><?php the_title(); ?></span></nav><h1><?php the_title(); ?></h1></div></section>
<section class="sec"><div class="wrap narrow prose"><?php the_content(); ?></div></section>
</main>
<?php endwhile;
iz_page_close();
