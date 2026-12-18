<?php
if (!defined('ABSPATH')) exit;
iz_use('home');
iz_page_open();
?>
<main id="main">
<section aria-label="Introduction" class="hero" data-slides='<?php echo esc_attr(iz_hero_json()); ?>'>
<div class="slides"><?php iz_hero_first(); ?></div>
<div class="wrap copy">
<p class="eyebrow rise"><?php iz('f001'); ?></p>
<h1 class="rise d2"><?php iz('f002'); ?></h1>
<p class="sub rise d3"><?php iz('f003'); ?></p>
<div class="btns rise d4"><a class="btn btn-primary" href="/services/"><?php iz('f004'); ?></a><a class="btn btn-ghost" href="/contact/"><?php iz('f005'); ?></a></div>
<ul class="trust rise d5"><li><?php iz('f006'); ?></li><li><?php iz('f007'); ?></li><li><?php iz('f008'); ?></li></ul>
</div>
<div aria-label="Slideshow" class="ctrl" role="group"><div class="wrap"><button aria-current="true" aria-label="Show photo 1" type="button"></button><button aria-current="false" aria-label="Show photo 2" type="button"></button><button aria-current="false" aria-label="Show photo 3" type="button"></button><button aria-current="false" aria-label="Show photo 4" type="button"></button><span class="count">01 / 04</span></div></div>
</section>
<section aria-labelledby="about-h" class="sec"><div class="wrap about">
<div class="about-media reveal">
<div class="a"><?php iz_img('f009'); ?></div>
<div class="b"><?php iz_img('f010'); ?></div>
<div class="note"><b><span class=\"count\" data-to=\"<?php iz('f011', false); ?>\"><?php iz('f011'); ?></span></b><span><?php iz('f012'); ?></span></div>
</div>
<div class="reveal">
<p class="eyebrow"><?php iz('f013'); ?></p>
<h2 id="about-h"><?php iz('f014'); ?></h2>
<p class="lead"><?php iz('f015'); ?></p>
<p><?php iz('f016'); ?></p>
<div class="btns" style="margin-top:30px"><a class="btn btn-primary" href="/about/"><?php iz('f017'); ?></a><a class="btn btn-line" href="/contact/"><?php iz('f018'); ?></a></div>
</div></div></section>
<section aria-labelledby="help-h" class="sec soft"><div class="wrap help">
<div class="media reveal"><?php iz_img('f019'); ?></div>
<div class="reveal">
<p class="eyebrow"><?php iz('f020'); ?></p>
<h2 id="help-h"><?php iz('f021'); ?></h2>
<p class="lead"><?php iz('f022'); ?></p>
<ul class="rows"><li><?php iz('f023'); ?></li><li><?php iz('f024'); ?></li><li><?php iz('f025'); ?></li><li><?php iz('f026'); ?></li><li><?php iz('f027'); ?></li></ul>
</div></div></section>
<section aria-labelledby="svc-h" class="sec"><div class="wrap">
<div class="sec-head split"><div><p class="eyebrow"><?php iz('f028'); ?></p><h2 id="svc-h"><?php iz('f029'); ?></h2></div>
<p class="lead"><?php iz('f030'); ?></p></div>
<div class="grid svc-grid"><a class="svc reveal" href="/desktop-support/"><div class="ph"><?php iz_img('f031'); ?></div><div class="body"><span class="no"><?php iz('f032'); ?></span><h3><?php iz('f033'); ?></h3><p><?php iz('f034'); ?></p><span class="tlink"><?php iz('f035'); ?></span></div></a><a class="svc reveal" href="/end-user-support/"><div class="ph"><?php iz_img('f036'); ?></div><div class="body"><span class="no"><?php iz('f037'); ?></span><h3><?php iz('f038'); ?></h3><p><?php iz('f039'); ?></p><span class="tlink"><?php iz('f040'); ?></span></div></a><a class="svc reveal" href="/dispatch-support/"><div class="ph"><?php iz_img('f041'); ?></div><div class="body"><span class="no"><?php iz('f042'); ?></span><h3><?php iz('f043'); ?></h3><p><?php iz('f044'); ?></p><span class="tlink"><?php iz('f045'); ?></span></div></a><a class="svc reveal" href="/digital-marketing/"><div class="ph"><?php iz_img('f046'); ?></div><div class="body"><span class="no"><?php iz('f047'); ?></span><h3><?php iz('f048'); ?></h3><p><?php iz('f049'); ?></p><span class="tlink"><?php iz('f050'); ?></span></div></a><a class="svc reveal" href="/ai-business-automation/"><div class="ph"><?php iz_img('f051'); ?></div><div class="body"><span class="no"><?php iz('f052'); ?></span><h3><?php iz('f053'); ?></h3><p><?php iz('f054'); ?></p><span class="tlink"><?php iz('f055'); ?></span></div></a><a class="svc reveal" href="/system-recycling/"><div class="ph"><?php iz_img('f056'); ?></div><div class="body"><span class="no"><?php iz('f057'); ?></span><h3><?php iz('f058'); ?></h3><p><?php iz('f059'); ?></p><span class="tlink"><?php iz('f060'); ?></span></div></a><a class="svc reveal" href="/project-management/"><div class="ph"><?php iz_img('f061'); ?></div><div class="body"><span class="no"><?php iz('f062'); ?></span><h3><?php iz('f063'); ?></h3><p><?php iz('f064'); ?></p><span class="tlink"><?php iz('f065'); ?></span></div></a><a class="svc help-card reveal" href="/contact/"><div class="body"><span class="no" style="color:#93C5FD"><?php iz('f066'); ?></span><h3><?php iz('f067'); ?></h3><p><?php iz('f068'); ?></p><span class="tlink" style="color:#86EFAC"><?php iz('f069'); ?></span></div></a></div>
<p style="margin-top:36px;text-align:center"><?php iz('f070'); ?></p>
</div></section>
<section aria-labelledby="why-h" class="sec dark on-dark"><div class="wrap why">
<div class="sticky reveal"><p class="eyebrow"><?php iz('f071'); ?></p><h2 id="why-h"><?php iz('f072'); ?></h2>
<p class="lead"><?php iz('f073'); ?></p>
<div class="btns" style="margin-top:30px"><a class="btn btn-green" href="/about/"><?php iz('f074'); ?></a></div></div>
<ol class="principles reveal"><li><h3><?php iz('f075'); ?></h3><p><?php iz('f076'); ?></p></li><li><h3><?php iz('f077'); ?></h3><p><?php iz('f078'); ?></p></li><li><h3><?php iz('f079'); ?></h3><p><?php iz('f080'); ?></p></li><li><h3><?php iz('f081'); ?></h3><p><?php iz('f082'); ?></p></li></ol>
</div></section>
<section aria-labelledby="blog-h" class="sec"><div class="wrap">
<div class="sec-head split"><div><p class="eyebrow"><?php iz('f083'); ?></p><h2 id="blog-h"><?php iz('f084'); ?></h2></div>
<p class="lead"><?php iz('f085'); ?></p></div>
<div class="grid c3"><?php iz_latest_cards(3); ?></div>
</div></section>
<section aria-labelledby="enq-h" class="sec dark on-dark" id="enquiry"><div class="wrap enq">
<div class="reveal"><p class="eyebrow"><?php iz('f086'); ?></p><h2 id="enq-h"><?php iz('f087'); ?></h2>
<p class="lead"><?php iz('f088'); ?></p>
<div class="next"><h3><?php iz('f089'); ?></h3><p><?php iz('f090'); ?></p></div>
<ul class="contact-mini"><li><svg aria-hidden="true" class="ico" viewbox="0 0 24 24"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5z"></path></svg><?php iz('f091'); ?></li><li><svg aria-hidden="true" class="ico" viewbox="0 0 24 24"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z"></path></svg><?php iz('f092'); ?></li><li><svg aria-hidden="true" class="ico" viewbox="0 0 24 24"><path d="M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"></path></svg><?php iz('f093'); ?></li></ul></div>
<form action="/contact/" class="form-card reveal" method="post" novalidate="">
<h3>Get in touch with our team</h3><p class="hint">Fields marked <span class="req">*</span> are required.</p>
<div class="fgrid">
<div class="field"><label for="f-fn">First name <span class="req">*</span></label><input autocomplete="given-name" class="ctl" id="f-fn" maxlength="60" name="first_name" required=""/></div>
<div class="field"><label for="f-ln">Last name <span class="req">*</span></label><input autocomplete="family-name" class="ctl" id="f-ln" maxlength="60" name="last_name" required=""/></div>
<div class="field"><label for="f-co">Company / organisation <span class="req">*</span></label><input autocomplete="organization" class="ctl" id="f-co" maxlength="100" name="company" required=""/></div>
<div class="field"><label for="f-em">Work email <span class="req">*</span></label><input autocomplete="email" class="ctl" id="f-em" maxlength="120" name="email" required="" type="email"/></div>
<div class="field full"><label for="f-sv">Service you are interested in</label><select class="ctl" id="f-sv" name="service"><option value="">Choose a service…</option><option>Desktop Support</option><option>End User Support</option><option>Dispatch Support</option><option>Digital Marketing</option><option>AI Business Automation</option><option>System Recycling</option><option>Project Management</option><option>Not sure yet</option></select></div>
<div class="field full"><label for="f-msg">Tell us about your need <span class="req">*</span></label><textarea class="ctl" id="f-msg" maxlength="3000" name="message" placeholder="What is happening, who is affected and what you want to achieve" required=""></textarea></div>
<p class="warn full">Do not include passwords, payment-card details or confidential account credentials in this form.</p>
<label class="consent full"><input name="consent" required="" type="checkbox"/><span>I agree that IzuTrix may use these details to respond to my enquiry, as described in the <a href="/privacy-policy/">Privacy Policy</a>.</span></label>
<input aria-hidden="true" autocomplete="off" class="hp" name="website" tabindex="-1" type="text"/>
<div class="full"><button class="btn btn-green" type="submit">Send My Enquiry <span class="arr">→</span></button></div>
<p aria-live="polite" class="msg full" role="status"></p>
</div></form>
</div></section>
<?php iz_extra(); ?>
</main>
<?php iz_page_close(); ?>
