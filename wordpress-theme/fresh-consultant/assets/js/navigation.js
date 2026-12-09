(function (window, document) {
  'use strict';

  var Fresh = window.Fresh;
  if (!Fresh) {
    return;
  }

  function initDropdowns() {
    var parentItems = Fresh.qsa('.site-nav__item--has-children, .site-nav__list .menu-item-has-children');
    if (!parentItems.length) {
      return;
    }

    function setExpanded(item, expanded) {
      var trigger = Fresh.qs(':scope > a', item);
      item.classList.toggle('is-open', expanded);
      if (trigger) {
        trigger.setAttribute('aria-expanded', expanded ? 'true' : 'false');
      }
    }

    function closeAll(exceptItem) {
      parentItems.forEach(function (item) {
        if (item !== exceptItem) {
          setExpanded(item, false);
        }
      });
    }

    parentItems.forEach(function (item) {
      var trigger = Fresh.qs(':scope > a', item);
      if (!trigger) {
        return;
      }

      if (!trigger.hasAttribute('aria-expanded')) {
        trigger.setAttribute('aria-expanded', 'false');
      }
      if (!trigger.hasAttribute('aria-haspopup')) {
        trigger.setAttribute('aria-haspopup', 'true');
      }

      Fresh.on(trigger, 'click', function (event) {
        event.preventDefault();
        var nextState = !item.classList.contains('is-open');
        closeAll(item);
        setExpanded(item, nextState);
      });

      Fresh.on(item, 'mouseenter', function () {
        if (window.innerWidth > 1000) {
          closeAll(item);
          setExpanded(item, true);
        }
      });

      Fresh.on(item, 'mouseleave', function () {
        if (window.innerWidth > 1000) {
          setExpanded(item, false);
        }
      });

      Fresh.on(item, 'focusin', function () {
        closeAll(item);
        setExpanded(item, true);
      });

      Fresh.on(item, 'focusout', function (event) {
        if (!item.contains(event.relatedTarget)) {
          setExpanded(item, false);
        }
      });
    });

    Fresh.on(document, 'click', function (event) {
      var insideParent = parentItems.some(function (item) {
        return item.contains(event.target);
      });
      if (!insideParent) {
        closeAll(null);
      }
    });

    Fresh.on(document, 'keydown', function (event) {
      if (event.key !== 'Escape') {
        return;
      }

      var openItem = parentItems.find(function (item) {
        return item.classList.contains('is-open');
      });

      if (openItem) {
        var trigger = Fresh.qs(':scope > a', openItem);
        setExpanded(openItem, false);
        if (trigger && openItem.contains(document.activeElement)) {
          trigger.focus();
        }
      }
    });
  }

  function initFilterDropdowns() {
    var filterDetails = Fresh.qsa('.filter-dropdown');
    if (!filterDetails.length) {
      return;
    }

    Fresh.on(document, 'click', function (event) {
      filterDetails.forEach(function (detailsEl) {
        if (detailsEl.open && !detailsEl.contains(event.target)) {
          detailsEl.open = false;
        }
      });
    });

    Fresh.on(document, 'keydown', function (event) {
      if (event.key !== 'Escape') {
        return;
      }
      filterDetails.forEach(function (detailsEl) {
        if (detailsEl.open) {
          var summary = Fresh.qs('summary', detailsEl);
          detailsEl.open = false;
          if (summary && detailsEl.contains(document.activeElement)) {
            summary.focus();
          }
        }
      });
    });
  }

  function initMobileMenu() {
    var toggle = Fresh.qs('.site-header__menu-toggle');
    var nav = Fresh.qs('#site-primary-nav');
    if (!toggle || !nav) {
      return;
    }

    function setMenuOpen(isOpen) {
      nav.classList.toggle('is-open', isOpen);
      toggle.classList.toggle('is-open', isOpen);
      toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      document.body.classList.toggle('is-nav-open', isOpen);
    }

    Fresh.on(toggle, 'click', function () {
      var nextState = !nav.classList.contains('is-open');
      setMenuOpen(nextState);
    });

    Fresh.on(nav, 'click', function (event) {
      var link = event.target.closest('a');
      if (!link) {
        return;
      }
      var parentLi = link.parentElement;
      var isParentToggle = parentLi && (
        parentLi.classList.contains('site-nav__item--has-children') ||
        parentLi.classList.contains('menu-item-has-children')
      );
      if (!isParentToggle) {
        setMenuOpen(false);
      }
    });

    Fresh.on(document, 'keydown', function (event) {
      if (event.key === 'Escape' && nav.classList.contains('is-open')) {
        setMenuOpen(false);
        toggle.focus();
      }
    });

    Fresh.on(window, 'resize', function () {
      if (window.innerWidth > 1000 && nav.classList.contains('is-open')) {
        setMenuOpen(false);
      }
    });
  }

  function initHeaderSearch() {
    var searchButton = Fresh.qs('.site-header__search');
    var searchInput = Fresh.qs('#fresh-search-input');

    function focusSearchInput() {
      if (!searchInput) {
        return;
      }
      var form = Fresh.qs('#training-search');
      if (form && typeof form.scrollIntoView === 'function') {
        form.scrollIntoView({
          behavior: Fresh.prefersReducedMotion() ? 'auto' : 'smooth',
          block: 'center'
        });
      }
      searchInput.focus({ preventScroll: true });
    }

    if (searchButton && searchInput) {
      Fresh.on(searchButton, 'click', function (event) {
        event.preventDefault();
        focusSearchInput();
      });
    }

    if (searchInput && window.location.hash === '#training-search') {
      focusSearchInput();
    }
  }

  function initStickyHeader() {
    var header = Fresh.qs('.site-header');
    if (!header) {
      return;
    }

    function syncScrolledState() {
      header.classList.toggle('is-scrolled', window.scrollY > 16);
    }

    syncScrolledState();
    Fresh.on(window, 'scroll', syncScrolledState, { passive: true });
  }

  Fresh.onReady(function () {
    initStickyHeader();
    initDropdowns();
    initFilterDropdowns();
    initMobileMenu();
    initHeaderSearch();
  });
})(window, document);
