/* =====================================================
   NEXORA — UI Interactions (Vanilla JS)
   ===================================================== */

document.addEventListener('DOMContentLoaded', function () {

  /* ---------- Sticky navbar on scroll ---------- */
  const navbar = document.querySelector('.navbar-nexora');
  const handleScroll = () => {
    if (window.scrollY > 40) {
      navbar?.classList.add('scrolled');
    } else {
      navbar?.classList.remove('scrolled');
    }
  };
  window.addEventListener('scroll', handleScroll);
  handleScroll();

  /* ---------- Mobile menu toggle animation ---------- */
  const toggler = document.querySelector('.navbar-toggler-custom');
  const navCollapse = document.getElementById('mainNav');

  if (toggler && navCollapse) {
    navCollapse.addEventListener('show.bs.collapse', () => toggler.classList.add('active'));
    navCollapse.addEventListener('hide.bs.collapse', () => toggler.classList.remove('active'));

    // Close menu on link click (mobile)
    navCollapse.querySelectorAll('.nav-link').forEach(link => {
      link.addEventListener('click', () => {
        if (navCollapse.classList.contains('show')) {
          bootstrap.Collapse.getOrCreateInstance(navCollapse).hide();
        }
      });
    });
  }

  /* ---------- Smooth scroll for in-page anchors ---------- */
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      const targetId = this.getAttribute('href');
      if (targetId.length > 1) {
        const target = document.querySelector(targetId);
        if (target) {
          e.preventDefault();
          const offset = 90;
          const top = target.getBoundingClientRect().top + window.pageYOffset - offset;
          window.scrollTo({ top, behavior: 'smooth' });
        }
      }
    });
  });

  /* ---------- Scroll reveal (lightweight IntersectionObserver) ---------- */
  const revealEls = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && revealEls.length) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

    revealEls.forEach((el, i) => {
      el.style.transitionDelay = `${(i % 4) * 0.08}s`;
      observer.observe(el);
    });
  } else {
    revealEls.forEach(el => el.classList.add('is-visible'));
  }

  /* ---------- Back to top button ---------- */
  const backToTop = document.querySelector('.back-to-top');
  if (backToTop) {
    window.addEventListener('scroll', () => {
      backToTop.classList.toggle('show', window.scrollY > 400);
    });
    backToTop.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  /* ---------- Bootstrap form validation UI ---------- */
  document.querySelectorAll('.needs-validation').forEach(form => {
    form.addEventListener('submit', function (e) {
      if (!form.checkValidity()) {
        e.preventDefault();
        e.stopPropagation();
      } else {
        e.preventDefault();
        const btn = form.querySelector('button[type="submit"]');
        if (btn) {
          const original = btn.innerHTML;
          btn.innerHTML = 'Sending...';
          btn.disabled = true;
          setTimeout(() => {
            btn.innerHTML = 'Message sent ✓';
            setTimeout(() => {
              btn.innerHTML = original;
              btn.disabled = false;
              form.reset();
              form.classList.remove('was-validated');
            }, 2200);
          }, 1000);
        }
      }
      form.classList.add('was-validated');
    }, false);
  });

  /* ---------- Instagram post embed ---------- */
  document.querySelectorAll('.instagram-post[data-ig-url]').forEach(post => {
    const rawUrl = post.getAttribute('data-ig-url');
    const embedUrl = `${rawUrl.replace(/\/$/, '')}/embed/`;

    const iframe = document.createElement('iframe');
    iframe.src = embedUrl;
    iframe.title = 'Postingan Instagram Roti’O Indonesia';
    iframe.setAttribute('loading', 'lazy');
    iframe.setAttribute('scrolling', 'no');
    iframe.setAttribute('allowtransparency', 'true');

    post.appendChild(iframe);
  });

// ---------- Animated number counters  STATS STRIP ----------
  const counters = document.querySelectorAll('.stat-number');
  const duration = 2000; // durasi animasi dalam ms

  const easeOutCubic = t => 1 - Math.pow(1 - t, 3);

  function animateCounter(el) {
    const target = parseInt(el.dataset.target, 10);
    const suffix = el.dataset.suffix || '';
    const start = performance.now();

    function tick(now) {
      const progress = Math.min((now - start) / duration, 1);
      const value = Math.floor(easeOutCubic(progress) * target);
      el.textContent = value.toLocaleString('id-ID') + suffix;

      if (progress < 1) {
        requestAnimationFrame(tick);
      } else {
        el.textContent = target.toLocaleString('id-ID') + suffix;
      }
    }
    requestAnimationFrame(tick);
  }

  const counterObserver = new IntersectionObserver((entries, obs) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        animateCounter(entry.target);
        obs.unobserve(entry.target);
      }
    });
  }, { threshold: 0.4 });

  counters.forEach(c => counterObserver.observe(c));

  /* ---------- Temukan Outlet Kami ---------- */
const storeCards = document.querySelectorAll('.store-card');
const storeSearch = document.getElementById('storeSearch');
const storeCity = document.getElementById('storeCity');
const storeMap = document.getElementById('storeMap');
const storeEmpty = document.getElementById('storeEmpty');

if (storeCards.length) {
  const filterStores = () => {
    const keyword = (storeSearch?.value || '').toLowerCase().trim();
    const city = storeCity?.value || '';
    let visible = 0;

    storeCards.forEach(card => {
      const matchText = card.textContent.toLowerCase().includes(keyword);
      const matchCity = !city || card.dataset.city === city;
      const show = matchText && matchCity;
      card.classList.toggle('d-none', !show);
      if (show) visible++;
    });

    storeEmpty?.classList.toggle('d-none', visible > 0);
  };

  storeSearch?.addEventListener('input', filterStores);
  storeCity?.addEventListener('change', filterStores);

  storeCards.forEach(card => {
    card.addEventListener('click', () => {
      storeCards.forEach(c => c.classList.remove('active'));
      card.classList.add('active');
      if (storeMap) {
        const q = encodeURIComponent(card.dataset.query);
        storeMap.src = `https://www.google.com/maps?q=${q}&output=embed`;
      }
    });
  });
}

// ---------- Store City Dropdown ----------

const cityInput = document.getElementById('storeCity');
const items = document.querySelectorAll('#storeCityBtn + .dropdown-menu .dropdown-item');
items.forEach(item => item.addEventListener('click', () => {
  document.getElementById('storeCityBtn').textContent = item.textContent;
  items.forEach(i => i.classList.toggle('active', i === item));
  cityInput.value = item.dataset.value;
  cityInput.dispatchEvent(new Event('change', { bubbles: true }));
}));

 // Portfolio filter (vanilla JS)
    document.querySelectorAll('.filter-btn').forEach(btn => {
      btn.addEventListener('click', function () {
        document.querySelectorAll('.filter-btn').forEach(b => {
          b.classList.remove('active', 'btn-primary');
          b.classList.add('btn-light-custom');
        });
        this.classList.add('active', 'btn-primary');
        this.classList.remove('btn-light-custom');

        const filter = this.dataset.filter;
        document.querySelectorAll('[data-category]').forEach(item => {
          if (filter === 'all' || item.dataset.category === filter) {
            item.style.display = '';
          } else {
            item.style.display = 'none';
          }
        });
      });

});

})
