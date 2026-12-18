(() => {
  const $ = (s, r = document) => r.querySelector(s), $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const nav = $('#lpNav'), bar = $('.lp-bar'), burger = $('#lpBurger'), links = $('#lpLinks');
  const onScroll = () => {
    nav?.classList.toggle('on', scrollY > 20);
    bar?.style.setProperty('--p', (scrollY / Math.max(1, document.documentElement.scrollHeight - innerHeight)).toFixed(3));
  };
  addEventListener('scroll', onScroll, { passive: true }); onScroll();
  burger?.addEventListener('click', () => {
    const o = links.classList.toggle('open'); burger.setAttribute('aria-expanded', o);
  });
  $$('#lpLinks a').forEach(a => a.addEventListener('click', () => { links.classList.remove('open'); burger?.setAttribute('aria-expanded', false); }));
  // Muncul saat di-scroll + hitung naik
  const hitung = el => {
    const t = +el.dataset.n, dec = +(el.dataset.d || 0), t0 = performance.now();
    const step = n => { const k = Math.min(1, (n - t0) / 1600); el.textContent = (t * (1 - Math.pow(1 - k, 3))).toFixed(dec).replace('.', ','); k < 1 && requestAnimationFrame(step); };
    requestAnimationFrame(step);
  };
  const io = new IntersectionObserver(es => es.forEach(e => {
    if (!e.isIntersecting) return;
    e.target.classList.add('on'); $$('[data-n]', e.target).forEach(hitung); io.unobserve(e.target);
  }), { threshold: .18 });
  $$('.rv').forEach(el => io.observe(el));
  // Cahaya mengikuti kursor pada kartu fitur
  $$('.f').forEach(c => c.addEventListener('pointermove', e => {
    const r = c.getBoundingClientRect(); c.style.setProperty('--mx', e.clientX - r.left + 'px'); c.style.setProperty('--my', e.clientY - r.top + 'px');
  }));
  // Gerak halus kartu hero mengikuti kursor
  const st = $('.stage');
  st?.addEventListener('pointermove', e => {
    const r = st.getBoundingClientRect(), x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
    st.style.transform = `rotateY(${x * 8}deg) rotateX(${-y * 8}deg)`;
  });
  st?.addEventListener('pointerleave', () => st.style.transform = '');
  // Demo chat yang mengetik sendiri
  const chat = $('#chat'); if (!chat) return;
  const naskah = [['u', 'Tadi sarapan nasi uduk dan es teh manis.'], ['a', 'Tercatat: nasi uduk ±520 kkal dan es teh ±90 kkal. Gula hari ini sudah 22 g.'], ['u', 'Kepala agak pusing, apa ya?'], ['a', 'Coba minum air dan istirahat. Bila berlanjut atau memburuk, periksa ke tenaga medis.']];
  const tidur = ms => new Promise(r => setTimeout(r, ms));
  (async function putar() {
    if (matchMedia('(prefers-reduced-motion:reduce)').matches) { naskah.forEach(([w, t]) => chat.insertAdjacentHTML('beforeend', `<div class="m ${w}">${t}</div>`)); return; }
    for (;;) {
      for (const [w, t] of naskah) {
        if (w === 'a') { chat.insertAdjacentHTML('beforeend', '<div class="m a" id="ty"><span class="dot"></span><span class="dot"></span><span class="dot"></span></div>'); await tidur(1100); $('#ty').remove(); }
        chat.insertAdjacentHTML('beforeend', `<div class="m ${w}">${t}</div>`); await tidur(1700);
      }
      await tidur(2500); chat.innerHTML = '';
    }
  })();
})();
