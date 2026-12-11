(function () {
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var csrf = $('meta[name="csrf-token"]').content;
  var reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Mobile menu
  var menu = $('#menu'), links = $('#links');
  menu.onclick = function () { var o = links.classList.toggle('open'); menu.setAttribute('aria-expanded', o); };
  links.onclick = function (e) { if (e.target.tagName === 'A') { links.classList.remove('open'); menu.setAttribute('aria-expanded', false); } };

  // Theme toggle (remembered in the browser)
  $('#theme').onclick = function () {
    var r = document.documentElement, dark = r.dataset.theme ? r.dataset.theme === 'dark' : !matchMedia('(prefers-color-scheme: light)').matches;
    r.dataset.theme = dark ? 'light' : 'dark';
    try { localStorage.setItem('theme', r.dataset.theme); } catch (e) {}
  };

  // Highlight the current section in the nav
  var navA = [].slice.call(document.querySelectorAll('#links a')), secs = navA.map(function (a) { return $(a.getAttribute('href')); });
  addEventListener('scroll', function () {
    var y = scrollY + 140, cur = 0; secs.forEach(function (s, i) { if (s && s.offsetTop <= y) cur = i; });
    navA.forEach(function (a, i) { a.classList.toggle('active', i === cur); });
  }, { passive: true });

  // Typing line
  var roles = ['Full stack developer', 'PHP and MySQL applications', 'Learning AI and machine learning'], ri = 0, ci = 0, del = false, el = $('#typed');
  (function tick() {
    if (reduce) { el.textContent = roles[0]; return; }
    var w = roles[ri]; ci += del ? -1 : 1; el.textContent = w.slice(0, ci);
    if (!del && ci === w.length) { del = true; return setTimeout(tick, 1600); }
    if (del && ci === 0) { del = false; ri = (ri + 1) % roles.length; }
    setTimeout(tick, del ? 35 : 80);
  })();

  // Scroll reveal for section headings and cards
  var io = new IntersectionObserver(function (es) { es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } }); }, { threshold: .12 });
  document.querySelectorAll('.pcard, .card, .timeline > li').forEach(function (n, i) { n.classList.add('rv'); n.style.transitionDelay = (i % 3) * 90 + 'ms'; io.observe(n); });

  // 3D tilt + glow on project cards
  if (!reduce && matchMedia('(hover: hover)').matches) {
    document.querySelectorAll('.tilt').forEach(function (c) {
      c.addEventListener('mousemove', function (e) {
        var r = c.getBoundingClientRect(), x = (e.clientX - r.left) / r.width, y = (e.clientY - r.top) / r.height;
        c.style.setProperty('--ry', ((x - .5) * 8).toFixed(2) + 'deg');
        c.style.setProperty('--rx', ((.5 - y) * 8).toFixed(2) + 'deg');
        c.style.setProperty('--mx', (x * 100) + '%'); c.style.setProperty('--my', (y * 100) + '%');
      });
      c.addEventListener('mouseleave', function () { c.style.setProperty('--rx', '0deg'); c.style.setProperty('--ry', '0deg'); });
    });
  }

  // Contact form (client-side check, then PHP validates again)
  var f = $('#contactForm'), fm = $('#formMsg');
  f.addEventListener('submit', function (e) {
    e.preventDefault(); fm.className = '';
    var d = new FormData(f), em = (d.get('email') || '').trim();
    if ((d.get('name') || '').trim().length < 2) return say('Please enter your name.', 1);
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(em)) return say('Please enter a valid email address.', 1);
    if ((d.get('message') || '').trim().length < 10) return say('Your message should be at least 10 characters.', 1);
    var b = f.querySelector('button'); b.disabled = true; b.textContent = 'Sending…';
    fetch('api/contact.php', { method: 'POST', headers: { 'X-CSRF-Token': csrf }, body: d })
      .then(function (r) { return r.json(); })
      .then(function (j) { say(j.message, !j.success); if (j.success) f.reset(); })
      .catch(function () { say('Network error. Please try again.', 1); })
      .finally(function () { b.disabled = false; b.textContent = 'Send message'; });
  });
  function say(t, bad) { fm.textContent = t; fm.className = bad ? 'err' : 'ok'; }

  // AI chatbot
  var chat = $('#chat'), btn = $('#chatBtn'), box = $('#cmsgs'), inp = $('#cin');
  function toggle(o) { chat.classList.toggle('open', o); chat.setAttribute('aria-hidden', !o); btn.setAttribute('aria-expanded', o); if (o) inp.focus(); }
  btn.onclick = function () { toggle(!chat.classList.contains('open')); };
  $('#chatX').onclick = function () { toggle(false); };
  function add(t, c) { var d = document.createElement('div'); d.className = 'm ' + c; d.textContent = t; box.appendChild(d); box.scrollTop = box.scrollHeight; return d; }
  function ask(q) {
    q = q.trim(); if (!q) return; add(q, 'u'); inp.value = '';
    var wait = add('Thinking…', 'b');
    fetch('api/chatbot.php', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf }, body: JSON.stringify({ message: q }) })
      .then(function (r) { return r.json(); })
      .then(function (j) { wait.textContent = j.reply || j.message || 'Sorry, something went wrong.'; })
      .catch(function () { wait.textContent = 'I could not reach the server. Email deebhandari049@gmail.com instead.'; })
      .finally(function () { box.scrollTop = box.scrollHeight; });
  }
  $('#chatForm').onsubmit = function (e) { e.preventDefault(); ask(inp.value); };
  document.querySelector('.cchips').onclick = function (e) { if (e.target.tagName === 'BUTTON') ask(e.target.textContent); };
})();
