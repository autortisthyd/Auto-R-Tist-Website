// Autortist (Auto-R-tist): the only script the theme loads. Everything works without it
// except the mobile menu toggle, reels and lightbox, which degrade to links.
(() => {
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];

  // Mobile menu
  const toggle = document.querySelector('.nav-toggle');
  toggle?.addEventListener('click', () => {
    const open = toggle.getAttribute('aria-expanded') !== 'true';
    toggle.setAttribute('aria-expanded', open);
    document.body.classList.toggle('nav-open', open);
  });

  // Site opening: the garage door finishes on its own (CSS) or on a click/key.
  const root = document.documentElement;
  if (root.classList.contains('intro')) {
    const door = document.querySelector('.intro-door');
    const done = () => root.classList.add('intro-done');
    door?.addEventListener('animationend', (e) => e.animationName === 'door-up' && done());
    door?.addEventListener('click', done);
    addEventListener('keydown', done, { once: true });
    setTimeout(done, 3600); // safety net
  }

  // Hero video: no motion for visitors who ask for less of it
  const hv = document.querySelector('.hero-video');
  if (hv && matchMedia('(prefers-reduced-motion: reduce)').matches) { hv.removeAttribute('autoplay'); hv.pause(); }

  // Long reviews: clamp to a few lines, with a Read more toggle when the text is cut
  $$('.rev-card').forEach((c) => {
    const p = c.querySelector('blockquote p');
    if (!p || p.scrollHeight <= p.clientHeight + 2) return;
    const b = document.createElement('button');
    b.type = 'button'; b.className = 'rev-more'; b.textContent = 'Read more';
    b.addEventListener('click', () => { const o = c.classList.toggle('open'); b.textContent = o ? 'Show less' : 'Read more'; });
    p.parentElement.after(b);
  });

  // Video hero: the floating header turns solid once you scroll past the top of the video
  if (document.body.classList.contains('video-hero')) {
    const hdr = document.querySelector('.site-header');
    const set = () => hdr.classList.toggle('solid', scrollY > 60);
    addEventListener('scroll', set, { passive: true }); set();
  }

  // Drag-to-compare illustrations on service pages
  $$('.demo-range').forEach((r) => r.addEventListener('input', () =>
    r.parentElement.style.setProperty('--pos', `${r.value}%`)));

  // Instagram reels: the embed loads only after a tap (TRD 6.3)
  $$('.reel').forEach((b) =>
    b.addEventListener('click', () => {
      const f = document.createElement('iframe');
      f.src = `https://www.instagram.com/reel/${encodeURIComponent(b.dataset.reel)}/embed`;
      f.width = '360'; f.height = '640'; f.allow = 'autoplay; encrypted-media';
      f.title = 'Instagram reel by Autortist (Auto-R-tist)';
      b.replaceWith(f);
    }, { once: true }));

  // Testimonials player (templates/testimonials.php): a tapped card pops open a player that plays every
  // video one after another (autoplay next can be switched off), with prev/next, dots, arrow keys and swipe.
  // Without JS the cards are plain links to the video file / YouTube.
  const vp = document.querySelector('.vplayer');
  if (vp) {
    const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const cards = $$('.vcard');
    const list = cards.map((c) => ({ yt: c.dataset.yt, src: c.dataset.src, cap: c.dataset.cap, tall: c.classList.contains('tall') }));
    const stage = vp.querySelector('.vp-stage'), cap = vp.querySelector('.vp-cap'), count = vp.querySelector('.vp-count');
    const dots = vp.querySelector('.vp-dots'), auto = vp.querySelector('.vp-auto');
    let i = 0;
    dots.replaceChildren(...list.map((v, n) => {
      const b = document.createElement('button');
      b.type = 'button'; b.setAttribute('aria-label', `Video ${n + 1}${v.cap ? `: ${v.cap}` : ''}`);
      b.onclick = () => show(n, n < i ? -1 : 1);
      return b;
    }));
    const show = (n, dir = 1) => {
      i = (n + list.length) % list.length;
      const v = list[i];
      let el;
      if (v.yt) {
        el = document.createElement('iframe');
        el.src = `https://www.youtube-nocookie.com/embed/${encodeURIComponent(v.yt)}?autoplay=1&rel=0&playsinline=1&enablejsapi=1&origin=${encodeURIComponent(location.origin)}`;
        el.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen'; el.allowFullscreen = true;
        el.title = v.cap || 'Customer video';
        // Ask the player to report its state, so "ended" can move on to the next video
        el.addEventListener('load', () => {
          const say = (o) => el.contentWindow.postMessage(JSON.stringify(o), '*');
          say({ event: 'listening', id: 'vp' });
          say({ event: 'command', func: 'addEventListener', args: ['onStateChange'], id: 'vp' });
        });
      } else {
        el = document.createElement('video');
        el.src = v.src; el.controls = el.autoplay = el.playsInline = true;
        if (v.cap) el.setAttribute('aria-label', v.cap);
        el.addEventListener('ended', () => { if (auto.checked && list.length > 1) show(i + 1); });
        el.play().catch(() => {});
      }
      el.className = 'vp-media' + (v.tall ? ' tall' : '');
      stage.style.setProperty('--dir', dir);
      stage.replaceChildren(el);
      stage.classList.remove('swap'); void stage.offsetWidth; stage.classList.add('swap'); // replay the slide-in
      cap.textContent = v.cap || '';
      count.textContent = `${i + 1} / ${list.length}`;
      [...dots.children].forEach((d, k) => d.toggleAttribute('aria-current', k === i));
    };
    addEventListener('message', (e) => {
      const f = stage.querySelector('iframe');
      if (!f || e.source !== f.contentWindow || !vp.open) return;
      let d; try { d = JSON.parse(e.data); } catch (_) { return; }
      const st = d.event === 'onStateChange' ? d.info : d.info && d.info.playerState;
      if (st === 0 && auto.checked && list.length > 1) show(i + 1);
    });
    cards.forEach((c, n) => {
      c.addEventListener('click', (e) => { e.preventDefault(); vp.showModal(); show(n); });
      const pv = c.querySelector('video');
      const tm = c.querySelector('.vcard-time');
      const dur = () => { const s = Math.round(pv.duration); if (s) { tm.textContent = `${Math.floor(s / 60)}:${String(s % 60).padStart(2, '0')}`; tm.hidden = false; } };
      if (pv && tm) { if (pv.readyState) dur(); else pv.addEventListener('loadedmetadata', dur, { once: true }); }
    });

    // In the grid: once it scrolls into view, the uploaded videos play one after another, the playing card
    // pops forward. Sound is on when the browser allows it (after any tap or click on the page); until
    // then they play muted with a "Tap for sound" button. Off for visitors who ask for less motion.
    const seq = cards.filter((c) => c.querySelector('video'));
    if (seq.length && !reduce) {
      let k = 0, seen = false, sound = false;
      const vid = (c) => c.querySelector('video');
      const snd = document.createElement('button');
      snd.type = 'button'; snd.className = 'vcard-sound'; snd.textContent = 'Tap for sound';
      const run = () => {
        if (!seen || vp.open) return;
        const c = seq[k], v = vid(c);
        seq.forEach((x) => { if (x !== c) { x.classList.remove('playing'); vid(x).pause(); } });
        c.classList.add('playing');
        v.muted = !sound;
        v.play().catch(() => { v.muted = true; v.play().catch(() => {}); }).finally(() => {
          if (v.muted) c.append(snd); else snd.remove();
        });
      };
      seq.forEach((c, n) => {
        const v = vid(c);
        v.loop = false; v.preload = 'auto';
        let bar = document.createElement('span'); bar.className = 'vcard-bar'; c.append(bar);
        v.addEventListener('timeupdate', () => bar.style.setProperty('--p', v.duration ? v.currentTime / v.duration : 0));
        v.addEventListener('ended', () => { v.currentTime = 0.1; c.classList.remove('playing'); k = (n + 1) % seq.length; run(); });
      });
      snd.addEventListener('click', (e) => { e.preventDefault(); e.stopPropagation(); sound = true; snd.remove(); const v = vid(seq[k]); v.muted = false; v.play().catch(() => {}); });
      // any tap/click/key on the page lets the browser play sound from then on
      ['pointerdown', 'keydown'].forEach((ev) => addEventListener(ev, (e) => { if (e.target !== snd && !sound) { sound = true; } }, { once: true, capture: true }));
      new IntersectionObserver(([e]) => {
        seen = e.isIntersecting;
        if (seen) run(); else seq.forEach((x) => vid(x).pause());
      }, { threshold: 0.2 }).observe(document.querySelector('.tvids') || document.querySelector('.vgrid'));
      vp.addEventListener('close', () => run());
      cards.forEach((c) => c.addEventListener('click', () => seq.forEach((x) => vid(x).pause())));
    }
    vp.querySelector('.vp-prev').onclick = () => show(i - 1, -1);
    vp.querySelector('.vp-next').onclick = () => show(i + 1, 1);
    vp.querySelector('.vp-close').onclick = () => vp.close();
    vp.addEventListener('close', () => stage.replaceChildren()); // stops playback
    vp.addEventListener('click', (e) => { if (e.target === vp) vp.close(); });
    vp.addEventListener('keydown', (e) => {
      if (e.target.closest('video')) return; // arrows seek inside the video's own controls
      if (e.key === 'ArrowLeft') show(i - 1, -1);
      if (e.key === 'ArrowRight') show(i + 1, 1);
    });
    let x0 = null;
    vp.addEventListener('touchstart', (e) => { x0 = e.touches[0].clientX; }, { passive: true });
    vp.addEventListener('touchend', (e) => {
      const dx = e.changedTouches[0].clientX - x0;
      if (Math.abs(dx) > 60 && !e.target.closest('video')) show(i + (dx < 0 ? 1 : -1), dx < 0 ? 1 : -1);
    });
  }

  // Gallery filter chips (shown only with JS): hide photos of other services, the rest fade back in
  const gf = document.querySelector('.gal-filter');
  if (gf) {
    gf.hidden = false;
    const btns = $$('button', gf), tiles = $$('.gal-wall > li');
    btns.forEach((b) => b.addEventListener('click', () => {
      btns.forEach((x) => x.setAttribute('aria-pressed', x === b));
      let n = 0;
      tiles.forEach((li) => {
        const on = !b.dataset.f || li.dataset.sv.split(' ').includes(b.dataset.f);
        li.hidden = !on;
        li.classList.remove('gal-in');
        if (on) { void li.offsetWidth; li.style.setProperty('--d', `${Math.min(n++, 8) * 0.06}s`); li.classList.add('gal-in'); }
      });
    }));
  }

  // Reviews slider (parts/reviews.php): dots, swipe and a slow autoplay over a native scroll-snap row
  $$('.rev-stage').forEach((st) => {
    const tr = st.querySelector('.rev-track'), cards = $$('.rev-card', tr);
    if (cards.length < 2) return;
    const dots = st.parentElement.querySelector('.rev-dots');
    const step = () => cards[1].offsetLeft - cards[0].offsetLeft;
    let i = 0, hold = false, t;
    const mark = () => $$('button', dots).forEach((d, k) => d.setAttribute('aria-current', k === i));
    const go = (n) => { i = (n + cards.length) % cards.length; tr.scrollTo({ left: i * step(), behavior: 'smooth' }); mark(); };
    cards.forEach((c, k) => {
      const d = document.createElement('button');
      d.type = 'button'; d.setAttribute('aria-label', `Review ${k + 1} of ${cards.length}`);
      d.addEventListener('click', () => go(k));
      dots.append(d);
    });
    dots.hidden = false;
    tr.addEventListener('scroll', () => { clearTimeout(t); t = setTimeout(() => { i = Math.round(tr.scrollLeft / step()); mark(); }, 80); }, { passive: true });
    mark();
    // autoplay: paused while the pointer, focus or a finger is on it, and for visitors who ask for less motion
    ['pointerenter', 'focusin', 'touchstart'].forEach((e) => st.addEventListener(e, () => { hold = true; }, { passive: true }));
    ['pointerleave', 'focusout'].forEach((e) => st.addEventListener(e, () => { hold = false; }));
    if (!matchMedia('(prefers-reduced-motion: reduce)').matches) setInterval(() => { if (!hold && !document.hidden && !st.querySelector('.open')) go(i + 1); }, 7000);
  });

  // Photo lightbox on <dialog>: case-study photos that link to their image file ("Link to: Media file")
  const dlg = document.querySelector('.lightbox');
  if (dlg) {
    const links = $$('a.lb, .case-body a').filter((a) => a.classList.contains('lb') || (a.querySelector('img') && /\.(jpe?g|png|webp|gif|avif)(\?|$)/i.test(a.href)));
    let i = 0;
    const img = dlg.querySelector('img'), cap = dlg.querySelector('.lb-cap');
    const show = (n) => {
      i = (n + links.length) % links.length;
      const a = links[i];
      img.src = a.href;
      img.alt = cap.textContent = a.dataset.caption || a.closest('figure')?.querySelector('figcaption')?.textContent || a.querySelector('img')?.alt || '';
    };
    links.forEach((a, n) => a.addEventListener('click', (e) => { e.preventDefault(); show(n); dlg.showModal(); }));
    dlg.querySelector('.lb-prev').onclick = () => show(i - 1);
    dlg.querySelector('.lb-next').onclick = () => show(i + 1);
    dlg.querySelector('.lb-close').onclick = () => dlg.close();
    dlg.addEventListener('click', (e) => { if (e.target === dlg) dlg.close(); });
    dlg.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowLeft') show(i - 1);
      if (e.key === 'ArrowRight') show(i + 1);
    });
    let x0 = null;
    dlg.addEventListener('touchstart', (e) => { x0 = e.touches[0].clientX; }, { passive: true });
    dlg.addEventListener('touchend', (e) => {
      const dx = e.changedTouches[0].clientX - x0;
      if (Math.abs(dx) > 40) show(i + (dx < 0 ? 1 : -1));
    });
  }

  // Scroll motion: text, card grids (staggered) and photos animate in once, below the fold only
  if ('IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const mo = new IntersectionObserver((es) => es.forEach((e) => {
      if (e.isIntersecting) { e.target.classList.add('in'); mo.unobserve(e.target); }
    }), { rootMargin: '0px 0px -8% 0px' });
    const below = (el) => el.getBoundingClientRect().top > innerHeight * 0.9;
    const add = (el, cls, d) => { if (!below(el) || el.classList.contains('reveal')) return; el.classList.add(cls); if (d) el.style.setProperty('--d', d); mo.observe(el); };
    $$('.section-head > *, .section h2:not(.section-head h2), .answer, .motto-h, .cta-inner > *, .rev-intro > *, .ig-panel, .case-info, .finder-body, .pl-grid > div:first-child').forEach((el) => add(el, 'anim'));
    $$('.rev-stage').forEach((el) => add(el, 'anim'));
    $$('.svc-cards, .proc, .options, .logo-row, .pl-stack, .ticks, .steps, .faq-list, .vm, .reel-cards, .gal-wall').forEach((list) =>
      [...list.children].forEach((li, i) => add(li, 'anim', `${Math.min(i, 6) * 0.08}s`)));
    // Testimonial cards pop in one by one, also above the fold (CSS .pop)
    $$('.vgrid > li').forEach((li, i) => { li.classList.add('pop'); li.style.setProperty('--d', `${(i % 8) * 0.09}s`); mo.observe(li); });
    $$('.svc-photo, .bay-frame, .proc-photo, .reel-cards a').forEach((el, i) => add(el, 'anim-img', el.closest('li') ? `${(i % 4) * 0.08}s` : 0));
  }

  // Section reveal, once, below the fold only (DESIGN 7)
  if ('IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const io = new IntersectionObserver((es) => es.forEach((e) => {
      if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
    }), { rootMargin: '0px 0px -10% 0px' });
    $$('.reveal').forEach((el) => {
      if (el.getBoundingClientRect().top > innerHeight) { el.classList.add('pre'); io.observe(el); }
    });
  }
})();

// Service photo carousels (functions.php at_carousel): arrows, dots, swipe; auto-slides every 5 s
// unless the visitor is hovering, touching or focused on it, or prefers reduced motion.
document.querySelectorAll('[data-carousel]').forEach((c) => {
  const track = c.querySelector('.car-track');
  const slides = [...track.children];
  const dots = c.querySelector('.car-dots');
  let i = 0;
  let hold = false;
  const mark = () => [...dots.children].forEach((d, n) => d.setAttribute('aria-current', n === i));
  const go = (n) => { i = (n + slides.length) % slides.length; track.scrollTo({ left: slides[i].offsetLeft - slides[0].offsetLeft }); mark(); };
  slides.forEach((s, n) => {
    const d = document.createElement('button');
    d.type = 'button';
    d.setAttribute('aria-label', 'Photo ' + (n + 1));
    d.addEventListener('click', () => go(n));
    dots.append(d);
  });
  track.addEventListener('scroll', () => { const n = Math.round(track.scrollLeft / track.clientWidth); if (n !== i) { i = n; mark(); } }, { passive: true });
  c.querySelector('.car-prev').addEventListener('click', () => go(i - 1));
  c.querySelector('.car-next').addEventListener('click', () => go(i + 1));
  ['mouseenter', 'focusin', 'touchstart'].forEach((e) => c.addEventListener(e, () => { hold = true; }, { passive: true }));
  ['mouseleave', 'focusout'].forEach((e) => c.addEventListener(e, () => { hold = false; }));
  mark();
  if (!matchMedia('(prefers-reduced-motion: reduce)').matches) setInterval(() => { if (!hold && !document.hidden) go(i + 1); }, 5000);
});
