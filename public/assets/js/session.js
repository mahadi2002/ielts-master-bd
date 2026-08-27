(function () {
  'use strict';

  // The blended study session: one continuous card stack interleaving
  // new-word intro cards ('new') with due SM-2 review cards ('review').
  // Replaces the old separate flashcard.js (/app/learn) and review.js
  // (/app/review) scripts — same two POST endpoints underneath
  // (/app/learn/mark and /app/review/answer), one merged UI on top.

  var stage = document.getElementById('js-session-stage');
  if (!stage) return;

  var queue = JSON.parse(stage.dataset.queue || '[]');
  var goalRing = document.getElementById('js-goal-ring');
  var streakBefore = parseInt(stage.dataset.streakBefore || '0', 10);
  var index = 0;

  // Session-local tallies, shown on the recap screen once the queue empties.
  var sessionNewCount = 0;
  var sessionReviewCount = 0;
  var sessionCorrectReviews = 0; // "good" or "easy" ratings, for the accuracy ring

  var card = document.getElementById('js-flashcard');
  var elBadge = document.getElementById('js-fc-badge');
  var elHeadword = document.getElementById('js-fc-headword');
  var elIpa = document.getElementById('js-fc-ipa');
  var elDefEn = document.getElementById('js-fc-def-en');
  var elDefBn = document.getElementById('js-fc-def-bn');
  var elExample = document.getElementById('js-fc-example');
  var elSynonyms = document.getElementById('js-fc-synonyms');
  var elProgressText = document.getElementById('js-fc-progress-text');
  var actionsNew = document.getElementById('js-fc-actions-new');
  var actionsReview = document.getElementById('js-fc-actions-review');
  var btnKnow = document.getElementById('js-fc-know');
  var btnAgain = document.getElementById('js-fc-again');
  var doneState = document.getElementById('js-session-done');

  function currentCard() {
    return queue[index] || null;
  }

  function setButtonsDisabled(disabled) {
    if (btnKnow) btnKnow.disabled = disabled;
    if (btnAgain) btnAgain.disabled = disabled;
    actionsReview.querySelectorAll('.rating-btn').forEach(function (b) { b.disabled = disabled; });
  }

  function render() {
    if (index >= queue.length) {
      finish();
      return;
    }

    var item = currentCard();
    card.classList.remove('is-flipped');
    setButtonsDisabled(false);
    actionsReview.querySelectorAll('.rating-btn').forEach(function (b) { b.classList.remove('is-selected'); });

    var isReview = item.card_type === 'review';
    elBadge.textContent = isReview
      ? ('Review · ' + (parseInt(item.repetitions, 10) || 0) + ' repetitions')
      : (item.part_of_speech || 'নতুন শব্দ');

    elHeadword.textContent = item.headword || '';
    elIpa.textContent = item.ipa || '';
    elDefEn.textContent = item.definition_en || '';
    elDefBn.textContent = item.definition_bn || '';
    elExample.textContent = item.example_sentence ? ('"' + item.example_sentence + '"') : '';

    elSynonyms.innerHTML = '';
    if (!isReview && Array.isArray(item.synonyms) && item.synonyms.length) {
      item.synonyms.forEach(function (syn) {
        var chip = document.createElement('span');
        chip.className = 'synonym-chip';
        chip.textContent = syn;
        elSynonyms.appendChild(chip);
      });
    }

    actionsNew.classList.toggle('is-hidden', isReview);
    actionsReview.classList.toggle('is-hidden', !isReview);

    if (elProgressText) elProgressText.textContent = (index + 1) + ' / ' + queue.length + ' কার্ড';
  }

  function advance() {
    index++;
    render();
  }

  // ---- New-word cards: POST /app/learn/mark (unchanged backend) ----
  function markLearned(wordId) {
    setButtonsDisabled(true);
    window.IMBD.post('/app/learn/mark', { word_id: wordId }).then(function (res) {
      if (!res.ok) {
        window.IMBD.toast((res.data && res.data.error) || 'একটি সমস্যা হয়েছে।');
        setButtonsDisabled(false);
        return;
      }
      sessionNewCount++;
      var achieved = res.data.progress.achieved;
      if (goalRing) window.IMBD.pulseRing(goalRing, achieved);
      if (res.data.justCompleted) {
        window.IMBD.toast('আজকের লক্ষ্য পূর্ণ হয়েছে! 🎉');
        if (res.data.unlockedWord) window.IMBD.showUnlockModal(res.data.unlockedWord);
      }
      advance();
    });
  }

  // ---- Review cards: POST /app/review/answer (unchanged backend) ----
  function submitRating(progressId, rating, btn) {
    setButtonsDisabled(true);
    if (btn) btn.classList.add('is-selected');
    window.IMBD.post('/app/review/answer', { progress_id: progressId, rating: rating }).then(function (res) {
      if (!res.ok) {
        window.IMBD.toast((res.data && res.data.error) || 'একটি সমস্যা হয়েছে।');
        setButtonsDisabled(false);
        return;
      }
      sessionReviewCount++;
      if (rating === 'good' || rating === 'easy') sessionCorrectReviews++;
      advance();
    });
  }

  if (btnKnow) {
    btnKnow.addEventListener('click', function (e) {
      e.stopPropagation();
      var item = currentCard();
      if (item && item.card_type !== 'review') markLearned(item.id);
    });
  }
  if (btnAgain) {
    btnAgain.addEventListener('click', function (e) {
      e.stopPropagation();
      // "again" still counts as engaged-with for the day's goal, per learning-session UX.
      var item = currentCard();
      if (item && item.card_type !== 'review') markLearned(item.id);
    });
  }
  actionsReview.querySelectorAll('.rating-btn').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      var item = currentCard();
      if (item && item.card_type === 'review') submitRating(item.id, btn.dataset.rating, btn);
    });
  });

  // ---- Drag-follow: the card tracks the pointer live via --drag-x/--drag-rot
  // custom properties (see app.css), then either snaps back to center
  // (released short of the threshold) or flies the rest of the way off
  // screen before advancing (released past it) — instead of only reacting
  // on release. Pointer Events unify mouse + touch + pen in one listener set.
  //
  // Only 'new' cards swipe-to-confirm: a review card has four distinct SM-2
  // outcomes (again/hard/good/easy) that don't map cleanly onto a two-way
  // swipe, so a review card still drags for tactile feedback but always
  // snaps back — rating it requires an explicit button tap.
  var SWIPE_THRESHOLD = 80; // px
  var dragStartX = null;
  var dragDeltaX = 0;
  var dragging = false;
  var activePointerId = null;
  var justSwiped = false; // suppresses the phantom click a touch/pen swipe fires after release

  function setDrag(x, rotateDeg) {
    card.style.setProperty('--drag-x', x + 'px');
    card.style.setProperty('--drag-rot', rotateDeg + 'deg');
  }

  /** Snap the card back to center with no transition, so the next flip/drag starts clean. */
  function resetDragInstant() {
    card.classList.add('is-dragging');
    setDrag(0, 0);
    void card.offsetWidth; // force reflow before re-enabling the transition
    card.classList.remove('is-dragging');
  }

  card.addEventListener('pointerdown', function (e) {
    if (!e.isPrimary) return;
    dragStartX = e.clientX;
    dragDeltaX = 0;
    dragging = true;
    activePointerId = e.pointerId;
    card.classList.add('is-dragging');
    try { card.setPointerCapture(e.pointerId); } catch (err) { /* ignore */ }
  });

  card.addEventListener('pointermove', function (e) {
    if (!dragging || e.pointerId !== activePointerId) return;
    dragDeltaX = e.clientX - dragStartX;
    setDrag(dragDeltaX, dragDeltaX / 18);
  });

  function endDrag(e) {
    if (!dragging || e.pointerId !== activePointerId) return;
    dragging = false;
    card.classList.remove('is-dragging');
    try { card.releasePointerCapture(e.pointerId); } catch (err) { /* ignore */ }

    var item = currentCard();
    var pastThreshold = Math.abs(dragDeltaX) > SWIPE_THRESHOLD;
    var canSwipeConfirm = item && item.card_type !== 'review';

    if (pastThreshold && canSwipeConfirm) {
      justSwiped = true;
      var wordId = item.id;
      var flyX = (dragDeltaX > 0 ? 1 : -1) * (stage.offsetWidth + 200);
      setDrag(flyX, dragDeltaX / 18);

      var advanced = false;
      var onFlyOut = function () {
        if (advanced) return;
        advanced = true;
        card.removeEventListener('transitionend', onFlyOut);
        resetDragInstant();
        markLearned(wordId);
      };
      card.addEventListener('transitionend', onFlyOut);
      window.setTimeout(onFlyOut, 320); // safety net if transitionend doesn't fire
    } else {
      if (pastThreshold) justSwiped = true; // dragged far on a review card — still suppress the phantom flip-click
      setDrag(0, 0); // snap back
    }

    dragStartX = null;
    dragDeltaX = 0;
    activePointerId = null;
  }

  card.addEventListener('pointerup', endDrag);
  card.addEventListener('pointercancel', endDrag);

  card.addEventListener('click', function () {
    if (justSwiped) {
      justSwiped = false; // this click is the swipe's own phantom click — ignore once
      return;
    }
    card.classList.toggle('is-flipped');
  });

  // ---- Session-end recap ----
  function finish() {
    stage.classList.add('is-hidden');

    fetch('/app/session/summary', { headers: { 'Accept': 'application/json' } })
      .then(function (res) { return res.json(); })
      .then(function (data) {
        showRecap((data && data.streak && typeof data.streak.current === 'number') ? data.streak.current : streakBefore);
      })
      .catch(function () {
        showRecap(streakBefore); // network hiccup — still show the recap with what we know locally
      });
  }

  function showRecap(streakAfter) {
    var recapNew = document.getElementById('js-recap-new');
    var recapReview = document.getElementById('js-recap-review');
    var recapStreak = document.getElementById('js-recap-streak');
    var recapStreakLabel = document.getElementById('js-recap-streak-label');
    var ringWrap = document.getElementById('js-recap-ring-wrap');
    var ring = document.getElementById('js-recap-ring');
    var accuracyText = document.getElementById('js-recap-accuracy-text');

    // Values are set on the [data-count-to] elements before they're revealed,
    // so app.js's existing IntersectionObserver-driven count-up animates to
    // the right numbers the moment it sees them enter the viewport.
    if (recapNew) recapNew.dataset.countTo = String(sessionNewCount);
    if (recapReview) recapReview.dataset.countTo = String(sessionReviewCount);
    if (recapStreak) recapStreak.dataset.countTo = String(streakAfter);

    var delta = streakAfter - streakBefore;
    if (recapStreakLabel) {
      recapStreakLabel.textContent = delta > 0 ? ('Current Streak (+' + delta + ')') : 'Current Streak';
    }

    if (sessionReviewCount > 0) {
      var pct = Math.round((sessionCorrectReviews / sessionReviewCount) * 100);
      if (ring && ring.paint) ring.paint(pct);
      if (accuracyText) accuracyText.textContent = pct + '%';
    } else if (ringWrap) {
      ringWrap.classList.add('is-hidden');
    }

    doneState.classList.remove('is-hidden');
  }

  render();
})();
