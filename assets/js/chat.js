/* IzuTrix chat assistant widget (no dependencies).
   Flow (modelled on the client's reference widget): avatar launcher with online dot + unread badge
   -> welcome card -> "Let's get started" details sheet (name, email, phone/WhatsApp) -> AI chat that
   answers questions and walks the visitor to a service enquiry. Leads post to /wp-content/themes/izutrix/api/enquiry.php. */
(function () {
  "use strict";
  if (window.__izChat) return; window.__izChat = 1;
  var EMAIL = "info@izutrix.com", PHONE = "+33 2 77 07 62 99", TEL = "tel:+33277076299", WA = "", BOT = "IzuTrix Assistant", AVA = "/wp-content/themes/izutrix/assets/img/logo/icon-128.webp", SERVICES = ["Desktop Support", "End User Support", "Dispatch Support", "Digital Marketing", "AI Business Automation", "System Recycling", "Project Management"];
  var PHOTO = !/(\.svg|logo|icon)/i.test(AVA);
  var INTRO = /assistant/i.test(BOT) ? "I'm IzuTrix's AI assistant" : "I'm " + BOT + ", IzuTrix's AI assistant";
  var KEY = "izchat.v1", API = "/wp-content/themes/izutrix/api/chat.php", ENQ = "/wp-content/themes/izutrix/api/enquiry.php";
  var MAX_TURNS = 30, MAX_TX = 2;
  var CC = [["France", "🇫🇷", "+33"], ["Belgium", "🇧🇪", "+32"], ["Switzerland", "🇨🇭", "+41"], ["United Kingdom", "🇬🇧", "+44"], ["Ireland", "🇮🇪", "+353"],
            ["Germany", "🇩🇪", "+49"], ["Spain", "🇪🇸", "+34"], ["Netherlands", "🇳🇱", "+31"], ["Nigeria", "🇳🇬", "+234"], ["United States", "🇺🇸", "+1"], ["Canada", "🇨🇦", "+1"], ["Other", "🌍", "+"]];
  var SVC = SERVICES.map(function (s) { return { label: s, v: s }; }).concat([{ label: "Not sure yet", v: "Not sure yet" }]);
  var QSTEPS = ["svc", "need", "co", "when", "confirm"];

  function fresh() { return { m: [], open: false, started: false, teased: false, seen: false, lead: null, step: "", q: {}, booked: false, typed: 0, tx: 0, txAt: 0, pending: "" }; }
  function load() { try { var s = JSON.parse(sessionStorage.getItem(KEY)); if (s && s.m) return s; } catch (e) {} return fresh(); }
  var S = load();
  function save() { try { sessionStorage.setItem(KEY, JSON.stringify(S)); } catch (e) {} }
  function el(tag, cls, html) { var e = document.createElement(tag); if (cls) e.className = cls; if (html != null) e.innerHTML = html; return e; }
  function esc(s) { return String(s).replace(/[&<>"']/g, function (c) { return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]; }); }
  function fmt(s) {
    var t = esc(s);
    t = t.replace(/\[([^\]]{1,120})\]\(((?:\/[a-z0-9\-\/#]*)|(?:https:\/\/(?:wa\.me|(?:www\.|new\.)?izutrix\.com)[^\s)]*)|(?:tel:[+0-9]+)|(?:mailto:[^\s)]+))\)/gi, function (m, a, u) {
      var ext = /^https?:/i.test(u) && !/izutrix\.com/i.test(u);
      return '<a href="' + u + '"' + (ext ? ' target="_blank" rel="noopener"' : "") + ">" + a + "</a>";
    });
    return t.replace(/\*\*([^*]{1,200})\*\*/g, "<strong>$1</strong>");
  }
  function plain(s) { return String(s).replace(/\*\*([^*]+)\*\*/g, "$1").replace(/\[([^\]]+)\]\([^)]+\)/g, "$1"); }
  function first() { return S.lead && S.lead.name ? S.lead.name.trim().split(/\s+/)[0] : ""; }
  var AVASET = /icon-128\.webp$/.test(AVA) ? ' srcset="' + AVA.replace("icon-128", "icon-48") + " 1x, " + AVA.replace("icon-128", "icon-96") + ' 2x"' : "";
  function face(size) { return '<span class="dpc-ava' + (PHOTO ? " is-photo" : "") + '"><img src="' + AVA + '"' + AVASET + ' alt="" width="' + size + '" height="' + size + '"></span>'; }
  var svg = {
    down: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>',
    send: '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M3.4 20.4 21 12 3.4 3.6l-.01 6.53L15 12 3.39 13.87z"/></svg>',
    mic: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><rect x="9" y="3" width="6" height="11" rx="3"/><path d="M5 11a7 7 0 0 0 14 0M12 18v3"/></svg>'
  };

  /* ---------- build ---------- */
  var ccOpts = CC.map(function (c, i) { return '<option value="' + c[2] + '"' + (i === 0 ? " selected" : "") + ' aria-label="' + c[0] + " " + c[2] + '">' + c[1] + " " + c[2] + "</option>"; }).join("");
  var root = el("div", "dpc"); root.setAttribute("data-nosnippet", "");
  root.innerHTML =
    '<div class="dpc-panel" role="dialog" aria-modal="false" aria-label="Chat with ' + esc(BOT) + '">' +
      '<div class="dpc-head">' + face(42) +
      '<div class="dpc-who"><strong>' + esc(BOT) + '</strong><span>Online now</span></div>' +
      '<button class="dpc-min" type="button" aria-label="Minimise chat">' + svg.down + "</button></div>" +
      '<div class="dpc-body" aria-live="polite"></div>' +
      '<form class="dpc-in" autocomplete="off"><label class="dpc-hp" for="dpc-q">Your message</label>' +
      '<textarea id="dpc-q" rows="1" maxlength="800" placeholder="Type a message…" aria-label="Type a message"></textarea>' +
      '<button class="dpc-ib dpc-mic" type="button" aria-label="Speak your message" hidden>' + svg.mic + "</button>" +
      '<button class="dpc-ib dpc-send" type="submit" aria-label="Send message" disabled>' + svg.send + "</button></form>" +
      '<div class="dpc-foot">AI assistant for IzuTrix · <a href="mailto:' + EMAIL + '">' + EMAIL + "</a></div>" +
      '<div class="dpc-gate" hidden><div class="dpc-gate-bg"></div>' +
        '<form class="dpc-sheet" novalidate>' +
          '<button type="button" class="dpc-gx" aria-label="Close">×</button>' +
          "<h4>Let's get started</h4><p>Enter your details so we can give you priority service.</p>" +
          '<label class="dpc-sr" for="dpc-gn">Your name</label><input id="dpc-gn" name="name" placeholder="What\'s your name?" autocomplete="name" maxlength="100">' +
          '<label class="dpc-sr" for="dpc-ge">Email address</label><input id="dpc-ge" name="email" type="email" placeholder="Email address" autocomplete="email" maxlength="160">' +
          '<div class="dpc-tel"><label class="dpc-sr" for="dpc-gc">Country code</label><select id="dpc-gc" aria-label="Country code">' + ccOpts + "</select>" +
          '<label class="dpc-sr" for="dpc-gp">Phone or WhatsApp number</label><input id="dpc-gp" name="wa" type="tel" inputmode="tel" placeholder="Phone / WhatsApp No." autocomplete="tel-national" maxlength="18"></div>' +
          '<div class="dpc-hp"><label for="dpc-gw">Website</label><input id="dpc-gw" name="website" tabindex="-1" autocomplete="off"></div>' +
          '<p class="dpc-err" role="alert" hidden></p>' +
          '<button type="submit" class="dpc-go">Start chatting</button>' +
          '<p class="dpc-note">We may follow up about your enquiry by email, phone or WhatsApp. <a href="/privacy-policy/">Privacy</a></p>' +
        "</form></div>" +
    "</div>" +
    '<button class="dpc-launch" type="button" aria-label="Chat with ' + esc(BOT) + '" aria-expanded="false">' +
      '<span class="dpc-ring" aria-hidden="true"></span>' +
      '<span class="dpc-face' + (PHOTO ? " is-photo" : "") + '"><img src="' + AVA + '"' + AVASET + ' alt="" width="60" height="60"></span>' +
      '<span class="dpc-dot" aria-hidden="true"></span><span class="dpc-badge" aria-hidden="true" data-n="1"></span>' +
      '<svg class="dpc-x" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></button>';

  var $ = function (s) { return root.querySelector(s); };
  var body = $(".dpc-body"), form = $(".dpc-in"), ta = $("#dpc-q"), sendB = $(".dpc-send"), micB = $(".dpc-mic"),
      launch = $(".dpc-launch"), minB = $(".dpc-min"), gate = $(".dpc-gate"), sheet = $(".dpc-sheet"), badge = $(".dpc-badge");
  var busy = false;

  function place() {
    var bar = document.querySelector(".mbar"), off = 24;
    if (bar) { var cs = getComputedStyle(bar); if (cs.display !== "none" && cs.visibility !== "hidden") off = bar.getBoundingClientRect().height + 14; }
    root.style.bottom = off + "px";
  }
  function scroll() { body.scrollTop = body.scrollHeight; (window.requestAnimationFrame || setTimeout)(function () { body.scrollTop = body.scrollHeight; }); }
  function render(role, text) {
    var row = el("div", "dpc-msg" + (role === "user" ? " me" : ""));
    if (role !== "user") row.insertAdjacentHTML("beforeend", face(28));
    row.appendChild(el("div", "dpc-bub", fmt(text)));
    body.appendChild(row); scroll();
  }
  function addMsg(role, text) { render(role, text); S.m.push({ role: role, content: text }); save(); }
  function clearChips() { root.querySelectorAll(".dpc-chips").forEach(function (c) { c.remove(); }); }
  function chips(list) {
    clearChips();
    var box = el("div", "dpc-chips");
    list.forEach(function (c) {
      var b = el("button", "dpc-chip" + (c.solid ? " solid" : ""), esc(c.label)); b.type = "button";
      b.addEventListener("click", function () { if (busy) return; box.remove(); c.act ? c.act() : handle(c.q || c.label); });
      box.appendChild(b);
    });
    body.appendChild(box); scroll(); return box;
  }
  function typing() { var t = el("div", "dpc-msg dpc-typing"); t.insertAdjacentHTML("beforeend", face(28)); t.appendChild(el("div", "dpc-bub", "<i></i><i></i><i></i>")); body.appendChild(t); scroll(); return t; }
  function later(fn, ms) { busy = true; var t = typing(); setTimeout(function () { t.remove(); busy = false; fn(); }, ms || 650); }
  function waChip() { return { label: "Email the team", act: function () { location.href = "mailto:" + EMAIL; } }; }
  function callChip() { return { label: "Contact page", act: function () { location.href = "/contact/"; } }; }
  function bookChip() { return { label: "Send my enquiry", solid: true, act: function () { resume(); } }; }

  /* ---------- guided enquiry flow ---------- */
  function stepText() {
    var q = S.q;
    switch (S.step) {
      case "svc": return "Which service is your enquiry about?";
      case "need": return "Tell me in a few words what is happening, or what you want to achieve.";
      case "co": return "What's the name of your company or organisation?";
      case "when": return "When would you like help with this?";
      case "confirm": return "Here's what I have:\n• Service: **" + (q.svc || "-") + "**\n• Need: **" + (q.need || "-") + "**\n• Company: **" + (q.co || "-") + "**\n• Timing: **" + (q.when || "-") +
        "**\n\nShall I send this to the IzuTrix team so they can follow up by email (**" + (S.lead.email || "-") + "**)?";
    }
    return "";
  }
  function stepChips() {
    switch (S.step) {
      case "svc": return SVC.map(function (s) { return { label: s.label }; });
      case "when": return ["As soon as possible", "Within 2 weeks", "Within a month", "Just exploring for now"].map(function (l) { return { label: l }; });
      case "confirm": return [{ label: "Yes, send my enquiry", solid: true }, { label: "I have a question first" }];
      case "free": return S.booked ? [waChip(), callChip()] : [bookChip(), waChip()];
      case "done": return [waChip(), callChip()];
    }
    return [];
  }
  function askStep() { var t = stepText(); if (t) addMsg("assistant", t); var c = stepChips(); if (c.length) chips(c); if (S.step === "need" || S.step === "co") ta.focus(); }
  function resume() {
    if (S.booked) { chips([waChip(), callChip()]); return; }
    addMsg("user", "Send my enquiry");
    S.step = !S.q.svc ? "svc" : !S.q.need ? "need" : !S.q.co ? "co" : !S.q.when ? "when" : "confirm"; save();
    later(askStep);
  }
  function isQ(t) { return /\?\s*$/.test(t) || /^(what|how|why|when|which|who|whom|can|could|do|does|did|is|are|will|would|should|may|tell me|explain|price|cost|i want to know|hi|hello|hey|good (?:morning|afternoon|evening)|thanks|thank you)\b/i.test(t); }
  function answer(v) {
    var st = S.step;
    addMsg("user", v);
    if (st === "svc") { S.q.svc = v; S.step = "need"; }
    else if (st === "need") { S.q.need = v; S.step = "co"; }
    else if (st === "co") { S.q.co = v; S.step = "when"; }
    else if (st === "when") { S.q.when = v; S.step = "confirm"; }
    save(); later(askStep);
  }
  function handle(text) {
    text = (text || "").trim(); if (!text || busy) return;
    if (!S.lead) { S.pending = text; save(); openGate(); return; }
    if (!S.started) { S.started = true; save(); }
    clearChips();
    var st = S.step;
    if (st === "confirm" && /^(yes|yeah|yep|ok|okay|sure|please|go ahead|send|yes, send my enquiry)\b/i.test(text)) { addMsg("user", text); return book(); }
    if (st === "confirm" && text === "I have a question first") { addMsg("user", text); S.step = "free"; save(); return later(function () { addMsg("assistant", "Of course. Ask me anything, and when you're ready, tap **Send my enquiry**."); }); }
    if ((st === "need" || st === "co") && !isQ(text)) return answer(text);
    if ((st === "svc" || st === "when") && !isQ(text) && text.length <= 90) return answer(text);
    ask(text);
  }
  function ask(text) {
    addMsg("user", text); S.typed = (S.typed || 0) + 1; save();
    var turns = S.m.filter(function (m) { return m.role === "user"; }).length;
    if (turns > MAX_TURNS) { addMsg("assistant", "We've covered a lot! For anything else, the IzuTrix team can help you directly at **" + EMAIL + "**."); chips([waChip(), callChip()]); return; }
    busy = true; sendB.disabled = true; var t = typing();
    fetch(API, { method: "POST", headers: { "Content-Type": "application/json" }, credentials: "same-origin",
      body: JSON.stringify({ messages: S.m.slice(-12), page: location.pathname, visitor: first() }) })
      .then(function (r) { return r.json().catch(function () { return { ok: false }; }); })
      .then(function (d) {
        t.remove();
        addMsg("assistant", d && d.reply ? d.reply : "Sorry, I couldn't answer just now. Please email **" + EMAIL + "**.");
        busy = false;
        if (QSTEPS.indexOf(S.step) >= 0) later(askStep, 900);
        else if (d && d.lead) chips(stepChips());
      })
      .catch(function () { t.remove(); busy = false; addMsg("assistant", "Sorry, I'm having trouble connecting. Please email **" + EMAIL + "**."); chips([waChip(), callChip()]); })
      .then(function () { sendB.disabled = !ta.value.trim(); });
  }

  /* ---------- leads: same secure endpoint as the website enquiry form ---------- */
  var tokenP = null, txTok = null;
  function fetchToken() { return fetch(ENQ + "?token=1", { credentials: "same-origin" }).then(function (r) { return r.json(); }).then(function (d) { if (!d.token) throw 0; return { t: d.token, at: Date.now() }; }); }
  function getToken() { tokenP = fetchToken(); tokenP.catch(function () { tokenP = null; }); return tokenP; }
  function transcript(budget) {
    var lines = S.m.map(function (m) { return (m.role === "user" ? "Visitor: " : "Assistant: ") + plain(m.content).replace(/\n+/g, " "); });
    var t = lines.join("\n");
    return t.length > budget ? "…" + t.slice(t.length - budget) : t;
  }
  function baseFields(extra) {
    var f = { name: S.lead.name, phone: S.lead.phone, email: S.lead.email || "", consent: "yes", website: "",
      form_page: /^\/[a-z0-9\/\-]*$/.test(location.pathname) ? location.pathname : "/" };
    for (var k in extra) if (extra[k]) f[k] = extra[k];
    if (!f.email) delete f.email;
    return f;
  }
  function postLead(fields) {
    var p = tokenP || getToken(); tokenP = null;
    return p.then(function (tk) {
      return new Promise(function (res) { setTimeout(function () { res(tk); }, Math.max(0, 2300 - (Date.now() - tk.at))); });
    }).then(function (tk) {
      var fd = new URLSearchParams(); for (var k in fields) fd.set(k, fields[k]); fd.set("token", tk.t);
      return fetch(ENQ, { method: "POST", body: fd, credentials: "same-origin" }).then(function (r) { return r.json(); });
    });
  }
  function summary() { var q = S.q; return "Service: " + (q.svc || "-") + "\nNeed: " + (q.need || "-") + "\nCompany: " + (q.co || "-") + "\nTiming: " + (q.when || "-"); }
  function book() {
    S.step = "booking"; save(); busy = true; var t = typing();
    var head = "SERVICE ENQUIRY (website chat)\n\n" + summary() + "\n\nConversation:\n";
    var svc = SERVICES.indexOf(S.q.svc) >= 0 || S.q.svc === "Not sure yet" ? S.q.svc : "";
    postLead(baseFields({ source: "Website chat: service enquiry", service: svc, company: S.q.co, timing: S.q.when, need: S.q.need,
      message: head + transcript(1990 - head.length) }))
      .then(function (d) {
        t.remove(); busy = false;
        if (d && d.ok) {
          S.booked = true; S.step = "done"; save();
          addMsg("assistant", "All set, **" + first() + "** ✅ Your enquiry has reached the IzuTrix team. They will review it and follow up by email (**" + S.lead.email + "**).\n\nIs there anything else I can help you with?");
          chips([waChip(), callChip()]);
        } else { S.step = "confirm"; save(); addMsg("assistant", "Sorry, that didn't go through" + (d && d.message ? " (" + d.message + ")" : "") + ". Please try again, or email **" + EMAIL + "**."); chips(stepChips()); }
      })
      .catch(function () { t.remove(); busy = false; S.step = "confirm"; save(); addMsg("assistant", "Sorry, that didn't go through. Please try again, or email **" + EMAIL + "**."); chips(stepChips()); });
  }
  /* conversation copy for the team when a visitor chats but leaves without booking (max 2 per visit) */
  function prepTx() { if (S.lead && !S.booked && (S.tx || 0) < MAX_TX && !txTok) fetchToken().then(function (t) { txTok = t; }).catch(function () {}); }
  function sendTx() {
    if (!S.lead || S.booked || (S.tx || 0) >= MAX_TX || !txTok || (S.typed || 0) - (S.txAt || 0) < 2 || Date.now() - txTok.at < 2100 || !navigator.sendBeacon) return;
    var head = "WEBSITE CHAT CONVERSATION (no enquiry sent yet)\n\n" + (S.q.svc ? summary() + "\n\n" : "") + "Conversation:\n";
    var f = baseFields({ source: "Website chat: conversation", message: head + transcript(1990 - head.length) }), fd = new FormData();
    for (var k in f) fd.append(k, f[k]); fd.append("token", txTok.t);
    if (navigator.sendBeacon(ENQ, fd)) { S.tx = (S.tx || 0) + 1; S.txAt = S.typed; txTok = null; save(); }
  }
  window.addEventListener("pagehide", sendTx);
  document.addEventListener("visibilitychange", function () { if (document.visibilityState === "hidden") sendTx(); else prepTx(); });

  /* ---------- details sheet ("Let's get started") ---------- */
  function openGate() {
    gate.hidden = false; root.classList.add("gate-open"); getToken();
    setTimeout(function () { gate.classList.add("in"); sheet.querySelector("#dpc-gn").focus(); }, 20);
  }
  function closeGate() { gate.classList.remove("in"); root.classList.remove("gate-open"); setTimeout(function () { gate.hidden = true; }, 220); }
  function normPhone(cc, raw) {
    var d = raw.replace(/[^\d+]/g, "");
    if (/^\+/.test(d)) return d; if (/^00/.test(d)) return "+" + d.slice(2);
    if (cc === "+") return "+" + d;
    if (cc !== "+1" && /^0/.test(d)) d = d.slice(1);
    return cc + " " + d;
  }
  sheet.querySelector(".dpc-gx").addEventListener("click", function () { S.pending = ""; save(); closeGate(); });
  gate.querySelector(".dpc-gate-bg").addEventListener("click", function () { closeGate(); });
  sheet.addEventListener("submit", function (e) {
    e.preventDefault();
    var err = sheet.querySelector(".dpc-err"), btn = sheet.querySelector(".dpc-go");
    var g = function (id) { return sheet.querySelector("#" + id); };
    var name = g("dpc-gn").value.trim(), email = g("dpc-ge").value.trim(), phone = normPhone(g("dpc-gc").value, g("dpc-gp").value.trim());
    var digits = phone.replace(/\D/g, ""), bad = null;
    if (g("dpc-gw").value) return;
    if (name.length < 2) bad = ["dpc-gn", "Please enter your name."];
    else if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email)) bad = ["dpc-ge", email ? "Please check your email address." : "Please enter your email address."];
    else if (digits.length < 8 || digits.length > 15) bad = ["dpc-gp", "Please enter your phone or WhatsApp number."];
    sheet.querySelectorAll("[aria-invalid]").forEach(function (i) { i.removeAttribute("aria-invalid"); });
    if (bad) { err.textContent = bad[1]; err.hidden = false; var f = sheet.querySelector("#" + bad[0]); f.setAttribute("aria-invalid", "true"); f.focus(); return; }
    err.hidden = true; btn.disabled = true; btn.textContent = "Starting…";
    S.lead = { name: name, email: email, phone: phone };
    var go = function () { btn.disabled = false; btn.textContent = "Start chatting"; S.started = true; save(); closeGate(); begin(); prepTx(); };
    postLead(baseFields({ source: "Website chat: new chat", message: "A visitor has started a chat with the website assistant (page " + location.pathname + "). Please follow up by email." }))
      .then(function (d) {
        if (d && d.ok === false && d.errors) { S.lead = null; save(); var k = Object.keys(d.errors)[0]; err.textContent = d.errors[k]; err.hidden = false; btn.disabled = false; btn.textContent = "Start chatting"; getToken(); return; }
        S.lead.sent = !!(d && d.ok); go();
      })
      .catch(function () { go(); });
  });

  /* ---------- screens ---------- */
  function welcome() {
    body.innerHTML = "";
    var w = el("div", "dpc-welcome",
      "<h3>Welcome 👋</h3><p>What can I help you with today? IT or computer support, digital marketing, AI automation, or something else?</p>" +
      '<button type="button" class="dpc-start">Start a Chat →</button>');
    body.appendChild(w);
    w.querySelector(".dpc-start").addEventListener("click", function () { if (S.lead) { S.started = true; save(); begin(); } else openGate(); });
  }
  function begin() {
    body.innerHTML = "";
    if (!S.m.length) {
      addMsg("assistant", "Thanks, **" + first() + "**! 👋 " + INTRO + ". I can answer your questions and pass your enquiry to the IzuTrix team.");
      S.step = "svc"; save();
      if (S.pending) { var p = S.pending; S.pending = ""; save(); setTimeout(function () { handle(p); }, 300); }
      else later(askStep, 500);
    } else {
      S.m.forEach(function (m) { render(m.role, m.content); });
      if (S.step === "booking") S.step = "confirm";
      var c = stepChips(); if (c.length) chips(c);
    }
    setTimeout(function () { ta.focus(); }, 60);
  }

  /* ---------- open / close ---------- */
  function open(v) {
    S.open = v; if (v) S.seen = true; save();
    badge.hidden = !!S.seen;
    root.classList.toggle("is-open", v); launch.setAttribute("aria-expanded", v ? "true" : "false");
    launch.setAttribute("aria-label", v ? "Close chat" : "Chat with " + BOT);
    var tz = $(".dpc-teaser"); if (tz) tz.remove();
    if (v) { if (S.started && S.lead) begin(); else welcome(); setTimeout(function () { ($(".dpc-start") || ta).focus(); }, 60); }
    else closeGate();
    if (window.matchMedia("(max-width:560px)").matches) document.documentElement.style.overflow = v ? "hidden" : "";
  }
  launch.addEventListener("click", function () { open(!root.classList.contains("is-open")); });
  minB.addEventListener("click", function () { open(false); launch.focus(); });
  document.addEventListener("keydown", function (e) {
    if (e.key !== "Escape" || !root.classList.contains("is-open")) return;
    if (!gate.hidden) closeGate(); else { open(false); launch.focus(); }
  });
  form.addEventListener("submit", function (e) { e.preventDefault(); var v = ta.value; ta.value = ""; grow(); handle(v); });
  ta.addEventListener("keydown", function (e) { if (e.key === "Enter" && !e.shiftKey) { e.preventDefault(); form.requestSubmit ? form.requestSubmit() : form.dispatchEvent(new Event("submit")); } });
  function grow() { ta.style.height = "auto"; ta.style.height = Math.min(ta.scrollHeight, 110) + "px"; sendB.disabled = busy || !ta.value.trim(); }
  ta.addEventListener("input", grow);

  /* voice input where the browser supports it */
  var SR = window.SpeechRecognition || window.webkitSpeechRecognition;
  if (SR) {
    micB.hidden = false; var rec = null;
    micB.addEventListener("click", function () {
      if (rec) { rec.stop(); return; }
      rec = new SR(); rec.lang = "en-GB"; rec.interimResults = true;
      micB.classList.add("on"); micB.setAttribute("aria-label", "Stop listening");
      rec.onresult = function (e) { var s = ""; for (var i = 0; i < e.results.length; i++) s += e.results[i][0].transcript; ta.value = s; grow(); };
      rec.onend = function () { micB.classList.remove("on"); micB.setAttribute("aria-label", "Speak your message"); rec = null; if (ta.value.trim()) form.requestSubmit(); };
      rec.onerror = function () { if (rec) rec.stop(); };
      rec.start();
    });
  }

  function teaser() {
    if (S.teased || S.open || S.started) return;
    S.teased = true; save();
    var t = el("div", "dpc-teaser", "<b>Hi there 👋</b>Need IT support, digital marketing or AI automation for your business? Ask me anything.<button type=\"button\" aria-label=\"Dismiss\">×</button>");
    t.addEventListener("click", function (e) { if (e.target.tagName === "BUTTON") { t.remove(); return; } open(true); });
    root.appendChild(t);
    setTimeout(function () { if (t.parentNode) t.remove(); }, 15000);
  }

  function mount() {
    document.body.appendChild(root); place();
    badge.hidden = !!S.seen;
    window.addEventListener("resize", place);
    if (S.open) open(true);
    prepTx();
    setTimeout(teaser, 7000);
  }
  // mount after the page has loaded and the main thread is idle, so the widget never delays the first paint
  function later2() { (window.requestIdleCallback || function (f) { setTimeout(f, 200); })(mount, { timeout: 2500 }); }
  if (document.readyState === "complete") later2(); else window.addEventListener("load", later2, { once: true });
})();
