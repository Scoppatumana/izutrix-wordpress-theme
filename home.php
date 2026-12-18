<?php
if (!defined('ABSPATH')) exit;
iz_use('blog');
iz_page_open();
?>
<main id="main"><section class="phero"><div class="bg"><?php iz_img('f001'); ?></div>
<div class="wrap"><nav aria-label="Breadcrumb" class="crumbs"><a href="/">Home</a> <span class="sep">/</span> <span aria-current="page">Blog</span></nav><p class="eyebrow rise"><?php iz('f002'); ?></p><h1 class="rise d2"><?php iz('f003'); ?></h1><p class="sub rise d3"><?php iz('f004'); ?></p></div></section>
<section aria-label="Articles" class="sec"><div class="wrap">
<?php iz_blog_feature(); iz_blog_chips(); iz_blog_grid(); ?>
</div></section>
<section aria-labelledby="cta-h" class="sec tight"><div class="wrap"><div class="cta-band reveal">
<div class="txt on-dark"><p class="eyebrow"><?php iz('f005'); ?></p><h2 id="cta-h"><?php iz('f006'); ?></h2><p class="lead"><?php iz('f007'); ?></p>
<div class="btns" style="margin-top:28px"><a class="btn btn-green" href="/contact/"><?php iz('f008'); ?></a></div>
<ul class="contact-mini"><li><svg aria-hidden="true" class="ico" viewbox="0 0 24 24"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5z"></path></svg><?php iz('f009'); ?></li><li><svg aria-hidden="true" class="ico" viewbox="0 0 24 24"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z"></path></svg><?php iz('f010'); ?></li><li><svg aria-hidden="true" class="ico" viewbox="0 0 24 24"><path d="M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"></path></svg><?php iz('f011'); ?></li></ul></div>
<div class="media"><?php iz_img('f012'); ?></div>
</div></div></section><?php iz_extra(); ?>
</main>
<?php iz_page_close(); ?>
