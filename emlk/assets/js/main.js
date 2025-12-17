(function () {
  var state = {
    liked: {},
    page: 2,
    loading: false,
    hasMore: true,
    context: {},
  };

  function safeJsonParse(str, fallback) {
    try {
      return JSON.parse(str);
    } catch (e) {
      return fallback;
    }
  }

  function initStateFromServer() {
    if (typeof window.emlkData !== 'object' || !window.emlkData) return;
    state.page = typeof emlkData.startPage === 'number' ? emlkData.startPage : 2;
    state.context = emlkData.context || {};
  }

  function readLiked() {
    state.liked = safeJsonParse(localStorage.getItem('emlk_liked') || '{}', {});
  }

  function persistLiked() {
    localStorage.setItem('emlk_liked', JSON.stringify(state.liked));
  }

  function setLikedUI(btn, isLiked) {
    if (!btn) return;
    btn.classList.toggle('liked', !!isLiked);
    btn.setAttribute('aria-pressed', isLiked ? 'true' : 'false');
  }

  function hydrateLikes(scope) {
    (scope || document).querySelectorAll('.like-btn').forEach(function (btn) {
      setLikedUI(btn, !!state.liked[btn.dataset.id]);
    });
  }

  function postForm(url, data) {
    return fetch(url, {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: data,
    });
  }

  function handleLike(btn) {
    var id = btn.dataset.id;
    if (!id) return;

    var cntEl = btn.querySelector('.like-count');
    var current = cntEl ? parseInt(cntEl.textContent || '0', 10) || 0 : 0;

    var isLiked = !!state.liked[id];

    if (isLiked) {
      delete state.liked[id];
      if (cntEl) cntEl.textContent = String(Math.max(0, current - 1));
    } else {
      state.liked[id] = true;
      if (cntEl) cntEl.textContent = String(current + 1);
    }

    setLikedUI(btn, !isLiked);
    persistLiked();

    if (!window.emlkData) return;
    postForm(
      emlkData.ajax,
      'action=emlk_like&nonce=' +
        encodeURIComponent(emlkData.nonce) +
        '&id=' +
        encodeURIComponent(id) +
        '&act=' +
        encodeURIComponent(isLiked ? 'unlike' : 'like')
    )
      .then(function (r) {
        return r.json();
      })
      .then(function (d) {
        if (!d || !d.success || !d.data || typeof d.data.likes !== 'number') return;
        if (cntEl) cntEl.textContent = String(d.data.likes);
      })
      .catch(function () {});
  }

  function share(url) {
    if (!url) return;
    if (navigator.share) {
      navigator.share({ url: url }).catch(function () {});
      return;
    }

    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(url).then(
        function () {
          alert('Link kopyalandı!');
        },
        function () {
          window.prompt('Linki kopyala:', url);
        }
      );
      return;
    }

    window.prompt('Linki kopyala:', url);
  }

  function wireFeedClicks() {
    document.addEventListener('click', function (e) {
      var likeBtn = e.target.closest('.like-btn');
      if (likeBtn) {
        e.preventDefault();
        e.stopPropagation();
        handleLike(likeBtn);
        return;
      }

      var shareBtn = e.target.closest('.share-btn');
      if (shareBtn) {
        e.preventDefault();
        e.stopPropagation();
        share(shareBtn.dataset.url);
        return;
      }

      var card = e.target.closest('.feed-item, .related-item');
      if (!card) return;

      if (e.target.closest('a,button')) return;

      var href = card.dataset.href;
      if (href) window.location.href = href;
    });
  }

  function initMobileNav() {
    var openBtn = document.getElementById('mOpen');
    var closeBtn = document.getElementById('mClose');
    var nav = document.getElementById('mNav');
    var overlay = document.getElementById('mOverlay');

    if (!openBtn || !closeBtn || !nav || !overlay) return;

    function open() {
      nav.classList.add('open');
      overlay.classList.add('open');
      document.body.style.overflow = 'hidden';
      closeBtn.focus();
    }

    function close() {
      nav.classList.remove('open');
      overlay.classList.remove('open');
      document.body.style.overflow = '';
      openBtn.focus();
    }

    openBtn.addEventListener('click', open);
    closeBtn.addEventListener('click', close);
    overlay.addEventListener('click', close);
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') close();
    });
  }

  function loadMore() {
    if (state.loading || !state.hasMore || !window.emlkData) return;

    var list = document.getElementById('feedList');
    var loader = document.getElementById('feedLoader');

    if (!list) return;

    state.loading = true;
    if (loader) loader.classList.add('visible');

    postForm(
      emlkData.ajax,
      'action=emlk_load&nonce=' +
        encodeURIComponent(emlkData.nonce) +
        '&page=' +
        encodeURIComponent(state.page) +
        '&context=' +
        encodeURIComponent(JSON.stringify(state.context || {}))
    )
      .then(function (r) {
        return r.json();
      })
      .then(function (d) {
        if (d && d.success && d.data && d.data.html) {
          list.insertAdjacentHTML('beforeend', d.data.html);
          hydrateLikes(list);
          state.page = d.data.next || state.page + 1;
          state.hasMore = !!d.data.more;
        } else {
          state.hasMore = false;
        }
      })
      .catch(function () {
        state.hasMore = false;
      })
      .finally(function () {
        state.loading = false;
        if (loader) loader.classList.remove('visible');
      });
  }

  function initInfiniteScroll() {
    var sentinel = document.getElementById('feedSentinel');
    var list = document.getElementById('feedList');

    if (!sentinel || !list) return;

    if (!('IntersectionObserver' in window)) {
      window.addEventListener(
        'scroll',
        function () {
          if (state.loading || !state.hasMore) return;
          if (window.innerHeight + window.scrollY >= document.body.offsetHeight - 900) loadMore();
        },
        { passive: true }
      );
      return;
    }

    var io = new IntersectionObserver(
      function (entries) {
        if (entries.some(function (e) { return e.isIntersecting; })) loadMore();
      },
      { rootMargin: '1200px' }
    );

    io.observe(sentinel);
  }

  document.addEventListener('DOMContentLoaded', function () {
    initStateFromServer();
    readLiked();
    hydrateLikes(document);
    wireFeedClicks();
    initMobileNav();
    initInfiniteScroll();
  });
})();
