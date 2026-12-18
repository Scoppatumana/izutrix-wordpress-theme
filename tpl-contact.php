<?php
if (!defined('ABSPATH')) exit;
iz_use('contact');
iz_page_open();
?>
<main id="main"><section class="phero"><div class="bg"><?php iz_img('f001'); ?></div>
<div class="wrap"><nav aria-label="Breadcrumb" class="crumbs"><a href="/">Home</a> <span class="sep">/</span> <span aria-current="page">Contact</span></nav><p class="eyebrow rise"><?php iz('f002'); ?></p><h1 class="rise d2"><?php iz('f003'); ?></h1><p class="sub rise d3"><?php iz('f004'); ?></p><div class="btns rise d4"><a class="btn btn-primary" href="#enquiry"><?php iz('f005'); ?></a><a class="btn btn-ghost" href="mailto:<?php echo esc_attr(iz_opt('email')); ?>"><?php iz('f006'); ?></a></div></div></section>
<section aria-labelledby="ct1" class="sec" id="enquiry"><div class="wrap enq light-enq">
<div class="reveal"><p class="eyebrow"><?php iz('f007'); ?></p><h2 id="ct1"><?php iz('f008'); ?></h2>
<p class="lead"><?php iz('f009'); ?></p>
<ul class="checks"><li><?php iz('f010'); ?></li><li><?php iz('f011'); ?></li><li><?php iz('f012'); ?></li><li><?php iz('f013'); ?></li><li><?php iz('f014'); ?></li></ul>
<div class="next soft-next"><h3><?php iz('f015'); ?></h3><p><?php iz('f016'); ?></p></div>
</div>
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
<section aria-labelledby="ct2" class="sec soft"><div class="wrap">
<div class="sec-head"><p class="eyebrow"><?php iz('f017'); ?></p><h2 id="ct2"><?php iz('f018'); ?></h2></div>
<div class="details">
<ul class="clist reveal">
<li><span class="ic"><svg aria-hidden="true" class="x" viewbox="0 0 24 24"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5z"></path></svg></span><div><b><?php iz('f019'); ?></b><a href="mailto:<?php echo esc_attr(iz_opt('email')); ?>"><?php iz('f020'); ?></a></div></li><li><span class="ic"><svg aria-hidden="true" class="x" viewbox="0 0 24 24"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z"></path></svg></span><div><b><?php iz('f021'); ?></b><a href="tel:+33277076299"><?php iz('f022'); ?></a></div></li>
<li><span class="ic"><svg aria-hidden="true" class="x" viewbox="0 0 24 24"><path d="M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"></path></svg></span><div><b><?php iz('f023'); ?></b><span><?php iz('f024'); ?></span></div></li>
<li><span class="ic"><svg aria-hidden="true" class="x" viewbox="0 0 24 24"><path d="M15 4 9 2 3 4v18l6-2 6 2 6-2V2zm0 16-6-2V4l6 2z"></path></svg></span><div><b><?php iz('f025'); ?></b><a href="<?php echo esc_url(iz_opt('maps')); ?>" rel="noopener" target="_blank"><?php iz('f026'); ?></a></div></li>
<li><span class="ic"><svg aria-hidden="true" class="x" viewbox="0 0 24 24"><path d="M20.45 20.45h-3.56v-5.57c0-1.33-.03-3.04-1.85-3.04-1.86 0-2.14 1.45-2.14 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46zM5.34 7.43a2.06 2.06 0 1 1 0-4.13 2.06 2.06 0 0 1 0 4.13zM7.12 20.45H3.56V9h3.56zM22.22 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0z"></path></svg></span><div><b><?php iz('f027'); ?></b><a href="https://www.linkedin.com/company/izutrix" rel="noopener" target="_blank"><?php iz('f028'); ?></a></div></li>
</ul>
<a aria-label="Open the IzuTrix location in Google Maps" class="mapcard reveal" href="<?php echo esc_url(iz_opt('maps')); ?>" rel="noopener" target="_blank">
<?php iz('f029'); ?></a>
</div>
<p class="morelinks reveal"><?php iz('f030'); ?></p>
</div></section><?php iz_extra(); ?>
</main>
<?php iz_page_close(); ?>
