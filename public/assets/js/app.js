(function () {
  'use strict';

  // ---- Logo always goes to the very top of the landing page ----
  // The homepage embeds its own subscribe/OTP box as its last section, so a
  // visitor scrolled down there sees something visually identical to the
  // /subscribe page. If they're already on "/", clicking the logo is a
  // same-URL link the browser won't treat as a real navigation, so the
  // scroll position never resets — it looks like the logo "took them to
  // the subscription part" when they're actually just still at the bottom
  // of the same page. Force it explicitly instead of trusting navigation.
  document.querySelectorAll('a.logo').forEach(function (link) {
    link.addEventListener('click', function (e) {
      var target = link.getAttribute('href');
      var samePage = target === window.location.pathname
        || (target === '/' && (window.location.pathname === '/' || window.location.pathname === ''));
      if (samePage) {
        e.preventDefault();
        window.scrollTo({ top: 0, behavior: 'smooth' });
      }
    });
  });

  // ---- Theme toggle ----
  var THEME_COOKIE = 'imbd_theme';
  function setThemeCookie(value) {
    document.cookie = THEME_COOKIE + '=' + value + '; path=/; max-age=31536000; SameSite=Lax';
  }
  document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var root = document.documentElement;
      var next = root.dataset.theme === 'dark' ? 'light' : 'dark';
      root.dataset.theme = next;
      setThemeCookie(next);
      btn.textContent = next === 'dark' ? '☀' : '☾';
    });
  });

  // ---- Double-submit guard on forms marked data-guard ----
  document.querySelectorAll('form[data-guard]').forEach(function (form) {
    form.addEventListener('submit', function () {
      var btn = form.querySelector('button[type="submit"], input[type="submit"]');
      if (!btn || btn.dataset.busy === 'true') return;

      btn.dataset.busy = 'true';
      btn.dataset.label = btn.textContent;
      btn.textContent = 'একটু অপেক্ষা করুন…';
      btn.setAttribute('aria-disabled', 'true');

      window.addEventListener('pageshow', function () {
        btn.dataset.busy = 'false';
        btn.textContent = btn.dataset.label || btn.textContent;
        btn.removeAttribute('aria-disabled');
      }, { once: true });
    });
  });

  // ---- Confirm-before-submit forms (admin delete, account delete) ----
  document.addEventListener('submit', function (e) {
    var form = e.target.closest('.js-confirm-delete');
    if (form && !window.confirm(form.dataset.confirm || 'নিশ্চিত?')) {
      e.preventDefault();
    }
  });

  // ---- Generic "go back" button (CSP forbids javascript: URIs) ----
  document.querySelectorAll('[data-go-back]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      if (window.history.length > 1) window.history.back();
      else window.location.href = '/';
    });
  });

  // ---- Toast ----
  function toast(message, ms) {
    var el = document.createElement('div');
    el.className = 'toast';
    el.setAttribute('role', 'status');
    el.textContent = message;
    document.body.appendChild(el);
    requestAnimationFrame(function () { el.classList.add('is-visible'); });
    setTimeout(function () {
      el.classList.remove('is-visible');
      setTimeout(function () { el.remove(); }, 220);
    }, ms || 3200);
  }
  window.IMBD = window.IMBD || {};
  window.IMBD.toast = toast;

  // ---- Progress ring ----
  function initProgressRing(el) {
    var target = parseInt(el.dataset.target || '1', 10);
    var achieved = parseInt(el.dataset.achieved || '0', 10);
    var circle = el.querySelector('.fill');
    if (!circle) return;
    var radius = circle.r.baseVal.value;
    var circumference = 2 * Math.PI * radius;
    circle.style.strokeDasharray = circumference + ' ' + circumference;

    function paint(value) {
      var ratio = Math.max(0, Math.min(1, target > 0 ? value / target : 0));
      var offset = circumference - ratio * circumference;
      circle.style.strokeDashoffset = offset;
      var countEl = el.querySelector('.progress-ring__count');
      if (countEl) countEl.textContent = value + '/' + target;
    }

    el.paint = paint;
    paint(achieved);
  }
  document.querySelectorAll('.progress-ring[data-target]').forEach(initProgressRing);

  window.IMBD.pulseRing = function (el, newValue) {
    if (!el) return;
    if (el.paint) el.paint(newValue);
    el.classList.remove('progress-ring--pulse');
    void el.offsetWidth;
    el.classList.add('progress-ring--pulse');
  };

  window.IMBD.bumpStreak = function (value) {
    var el = document.getElementById('js-streak-count');
    if (el) el.textContent = value;
  };

  // ---- Server-computed dynamic sizes (CSP-safe: JS DOM property, not an inline style
  // attribute) — scaleX/scaleY, not width/height, so the browser animates a transform
  // instead of thrashing layout on every frame. ----
  document.querySelectorAll('[data-bar-height]').forEach(function (el) {
    var pct = Math.max(parseFloat(el.dataset.barHeight) || 0, 3); // keep a visible sliver at 0
    el.style.transform = 'scaleY(' + (pct / 100) + ')';
  });
  document.querySelectorAll('[data-bar-width]').forEach(function (el) {
    var pct = parseFloat(el.dataset.barWidth) || 0;
    el.style.transform = 'scaleX(' + (pct / 100) + ')';
  });

  // ---- CSRF-aware fetch helper ----
  window.IMBD.post = function (url, data) {
    var body = new URLSearchParams(data || {});
    var tokenInput = document.querySelector('input[name="_token"]');
    if (tokenInput && !body.has('_token')) {
      body.set('_token', tokenInput.value);
    }
    return fetch(url, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json',
      },
      body: body.toString(),
    }).then(function (res) {
      return res.json().then(function (json) {
        return { ok: res.ok, status: res.status, data: json };
      });
    });
  };

  // ---- Exclusive-word unlock modal ----
  window.IMBD.showUnlockModal = function (word) {
    var backdrop = document.getElementById('js-unlock-modal');
    if (!backdrop || !word) return;
    var headwordEl = backdrop.querySelector('[data-field="headword"]');
    var defEl = backdrop.querySelector('[data-field="definition_bn"]');
    if (headwordEl) headwordEl.textContent = word.headword || '';
    if (defEl) defEl.textContent = word.definition_bn || word.definition_en || '';
    backdrop.classList.add('is-open');
  };
  document.addEventListener('click', function (e) {
    if (e.target.matches('[data-close-modal]') || e.target.classList.contains('modal-backdrop')) {
      var backdrop = document.getElementById('js-unlock-modal');
      if (backdrop) backdrop.classList.remove('is-open');
    }
  });

  // ---- Mobile number input mask (digits only, 11 chars) ----
  var msisdnInput = document.getElementById('msisdn');
  if (msisdnInput) {
    msisdnInput.addEventListener('input', function () {
      msisdnInput.value = msisdnInput.value.replace(/\D/g, '').slice(0, 11);
    });
  }

  // ---- Scroll-reveal for [data-reveal] sections ----
  var revealEls = document.querySelectorAll('[data-reveal]');
  if (revealEls.length) {
    if ('IntersectionObserver' in window) {
      var revealObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-revealed');
            revealObserver.unobserve(entry.target);
          }
        });
      }, { threshold: 0.15 });
      revealEls.forEach(function (el) { revealObserver.observe(el); });
    } else {
      revealEls.forEach(function (el) { el.classList.add('is-revealed'); });
    }
  }

  // ---- Animated counters for [data-count-to] stat values ----
  function animateCount(el) {
    var target = parseFloat(el.dataset.countTo || '0');
    var decimals = parseInt(el.dataset.countDecimals || '0', 10);
    var start = performance.now();
    var duration = 900;
    function tick(now) {
      var progress = Math.min(1, (now - start) / duration);
      var eased = 1 - Math.pow(1 - progress, 3);
      el.textContent = (target * eased).toFixed(decimals);
      if (progress < 1) requestAnimationFrame(tick);
    }
    requestAnimationFrame(tick);
  }
  var countEls = document.querySelectorAll('[data-count-to]');
  if (countEls.length) {
    if ('IntersectionObserver' in window) {
      var countObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            animateCount(entry.target);
            countObserver.unobserve(entry.target);
          }
        });
      }, { threshold: 0.4 });
      countEls.forEach(function (el) { countObserver.observe(el); });
    } else {
      countEls.forEach(function (el) { el.textContent = el.dataset.countTo; });
    }
  }

  // ---- Header gains a shadow once the page scrolls (public or app topbar, never both) ----
  var scrollHeader = document.querySelector('.site-header, .app-topbar');
  if (scrollHeader) {
    var onScroll = function () {
      scrollHeader.classList.toggle('is-scrolled', window.scrollY > 4);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  // ---- Homepage sample-quiz teaser: click-to-reveal, purely client-side ----
  document.querySelectorAll('.sample-quiz').forEach(function (box) {
    var correct = box.dataset.answer;
    var options = box.querySelectorAll('.quiz-option');
    var answered = false;
    options.forEach(function (btn) {
      btn.addEventListener('click', function () {
        if (answered) return;
        answered = true;
        options.forEach(function (o) {
          if (o.dataset.answer === correct) o.classList.add('is-correct');
          else if (o === btn) o.classList.add('is-incorrect');
        });
        var hint = box.querySelector('.js-sample-quiz-hint');
        if (hint) {
          hint.textContent = (btn.dataset.answer === correct ? 'ঠিক ধরেছেন! 🎉 ' : 'এইবার হয়নি। ') +
            'পুরো Quiz Access পেতে Subscribe করুন।';
        }
      });
    });
  });
})();
