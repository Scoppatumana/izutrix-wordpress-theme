(() => {
  const d = document, h = d.documentElement;
  if (/[?&]clean=1/.test(location.search)) h.classList.add('clean');
  const hdr = d.querySelector('.hdr');
  // solid header after 40px of scroll: watched with an IntersectionObserver on a sentinel, so no scroll handler reads layout
  if (hdr && !hdr.classList.contains('light')) {
    const sen = d.createElement('div'); sen.setAttribute('aria-hidden', 'true');
    sen.style.cssText = 'position:absolute;top:0;left:0;width:1px;height:40px;pointer-events:none';
    d.body.prepend(sen);
    if ('IntersectionObserver' in window) new IntersectionObserver(es => hdr.classList.toggle('solid', !es[0].isIntersecting)).observe(sen);
    else addEventListener('scroll', () => hdr.classList.toggle('solid', scrollY > 40), { passive: true });
  }

  // drawer
  const dr = d.getElementById('drawer'), bg = d.querySelector('.burger');
  const setDr = o => { dr.classList.toggle('open', o); dr.setAttribute('aria-hidden', !o); bg.setAttribute('aria-expanded', o); d.body.style.overflow = o ? 'hidden' : ''; if (o) dr.querySelector('.close').focus(); else bg.focus(); };
  if (dr && bg) {
    bg.addEventListener('click', () => setDr(true));
    dr.querySelector('.close').addEventListener('click', () => setDr(false));
    dr.querySelector('.scrim').addEventListener('click', () => setDr(false));
    addEventListener('keydown', e => { if (e.key === 'Escape' && dr.classList.contains('open')) setDr(false); });
  }

  // hero slideshow: lazy-loads each slide on first use
  const hero = d.querySelector('.hero[data-slides]');
  if (hero) {
    const data = JSON.parse(hero.dataset.slides), box = hero.querySelector('.slides'), dots = [...hero.querySelectorAll('.ctrl button')], cnt = hero.querySelector('.ctrl .count');
    const imgs = [box.querySelector('img')]; let i = 0, t;
    const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches || h.classList.contains('clean');
    const get = k => { if (imgs[k]) return imgs[k]; const s = data[k], im = new Image(); im.alt = ''; im.decoding = 'async'; im.sizes = '100vw'; im.srcset = s.srcset; im.src = s.src; if (s.pos) im.style.objectPosition = s.pos; box.appendChild(im); return imgs[k] = im; };
    const show = k => {
      const im = get(k), go = () => { imgs.forEach(x => x && x.classList.toggle('on', x === im)); dots.forEach((b, j) => b.setAttribute('aria-current', j === k)); if (cnt) cnt.textContent = String(k + 1).padStart(2, '0') + ' / ' + String(data.length).padStart(2, '0'); i = k; };
      im.complete ? go() : im.addEventListener('load', go, { once: true });
    };
    // the next photo is fetched ~1.5 s before it is due, so later slides never compete with the first paint
    let pre;
    const next = () => { clearTimeout(t); clearTimeout(pre); if (reduce) return; pre = setTimeout(() => get((i + 1) % data.length), 4500); t = setTimeout(() => { show((i + 1) % data.length); next(); }, 6000); };
    dots.forEach((b, j) => b.addEventListener('click', () => { show(j); next(); }));
    const start = () => { if (!reduce) hero.classList.add('run'); next(); };
    document.readyState === 'complete' ? start() : addEventListener('load', start, { once: true });
  }

  // enquiry form -> /wp-content/themes/izutrix/api/enquiry.php (signed token, honeypot, same endpoint as the chat assistant)
  const getTok = () => fetch('/wp-content/themes/izutrix/api/enquiry.php?token=1', { credentials: 'same-origin' }).then(r => r.json()).then(x => ({ t: x.token, at: Date.now() }));
  d.querySelectorAll('form.form-card').forEach(f => {
    let tk = null; const prime = () => { tk = getTok().catch(() => null); };
    f.addEventListener('focusin', () => { if (!tk) prime(); }, { once: true });
    f.addEventListener('submit', async e => {
      e.preventDefault();
      let ok = true;
      f.querySelectorAll('[required]').forEach(el => {
        const bad = el.type === 'checkbox' ? !el.checked : !el.value.trim() || (el.type === 'email' && !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(el.value));
        (el.type === 'checkbox' ? el.closest('label') : el).classList.toggle('bad', bad); if (bad && ok) { el.focus(); ok = false; }
      });
      const m = f.querySelector('.msg'), btn = f.querySelector('button[type=submit]');
      const fail = t => { m.className = 'msg full err'; m.textContent = t || 'Your message could not be sent. Please check the required fields and try again, or contact IzuTrix using the verified contact details on this page.'; };
      if (!ok) return fail();
      btn.disabled = true;
      try {
        if (!tk) prime();
        const tok = await tk; if (!tok || !tok.t) throw 0;
        const wait = 2300 - (Date.now() - tok.at); if (wait > 0) await new Promise(r => setTimeout(r, wait));
        const fd = new URLSearchParams(new FormData(f)); fd.set('consent', 'yes'); fd.set('token', tok.t); fd.set('form_page', location.pathname); fd.set('source', 'Website form');
        const r = await fetch('/wp-content/themes/izutrix/api/enquiry.php', { method: 'POST', body: fd, credentials: 'same-origin' }).then(x => x.json());
        if (r && r.ok) { m.className = 'msg full ok'; m.textContent = 'Thank you for contacting IzuTrix. Your enquiry has been received. We will review the information and follow up using your preferred contact method, where available.'; f.reset(); }
        else fail(r && r.message);
      } catch (_) { fail(); }
      btn.disabled = false; tk = null;
    });
  });

  // count-up numbers: final value stays in the HTML; animate from 0 once in view
  const counts = d.querySelectorAll('.count[data-to]');
  if (counts.length && 'IntersectionObserver' in window && !h.classList.contains('clean') && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
    counts.forEach(el => el.textContent = '0');
    const cio = new IntersectionObserver(es => es.forEach(e => {
      if (!e.isIntersecting) return; cio.unobserve(e.target);
      const el = e.target, to = +el.dataset.to, dur = 1600, t0 = performance.now();
      const step = t => { const k = Math.min(1, (t - t0) / dur); el.textContent = Math.round(to * (1 - Math.pow(1 - k, 3))); if (k < 1) requestAnimationFrame(step); };
      requestAnimationFrame(step);
    }), { threshold: 0.6 });
    counts.forEach(el => cio.observe(el));
  }

  // prefill the service dropdown from ?service=
  const sp = new URLSearchParams(location.search).get('service'), sel = d.getElementById('f-sv');
  if (sp && sel) [...sel.options].forEach(o => { if (o.text === sp) sel.value = o.text; });

  // blog category chips
  const chips = d.querySelectorAll('.chip');
  chips.forEach(c => c.addEventListener('click', () => {
    chips.forEach(x => x.setAttribute('aria-pressed', x === c)); const f = c.dataset.f;
    d.querySelectorAll('.posts .post').forEach(p => p.hidden = f && !p.dataset.cats.split(' ').includes(f));
  }));

  // reveal on scroll
  const els = d.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && !h.classList.contains('clean')) {
    const io = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } }), { rootMargin: '0px 0px -8% 0px' });
    els.forEach(e => io.observe(e));
  } else els.forEach(e => e.classList.add('in'));
})();
