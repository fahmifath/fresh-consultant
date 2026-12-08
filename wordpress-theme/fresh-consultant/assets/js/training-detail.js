(function (window, document) {
  'use strict';

  var Fresh = window.Fresh;
  if (!Fresh) {
    return;
  }

  function initDetailTabs() {
    var tabLinks = Fresh.qsa('.detail-tabs__link[data-tab-target]');
    if (!tabLinks.length) {
      return;
    }

    var sections = [];
    tabLinks.forEach(function (link) {
      var targetId = link.getAttribute('data-tab-target');
      var section = targetId ? document.getElementById(targetId) : null;
      if (section) {
        sections.push({ id: targetId, link: link, section: section });
      }
    });

    if (!sections.length) {
      return;
    }

    var lockSpyUntil = 0;

    function setActiveTab(targetId) {
      tabLinks.forEach(function (link) {
        var isActive = link.getAttribute('data-tab-target') === targetId;
        link.classList.toggle('is-active', isActive);
        link.setAttribute('aria-selected', isActive ? 'true' : 'false');
        if (isActive) {
          link.setAttribute('aria-current', 'true');
        } else {
          link.removeAttribute('aria-current');
        }
      });
    }

    tabLinks.forEach(function (link) {
      Fresh.on(link, 'click', function (event) {
        var targetId = link.getAttribute('data-tab-target');
        var section = targetId ? document.getElementById(targetId) : null;
        if (!section) {
          return;
        }

        event.preventDefault();
        setActiveTab(targetId);
        lockSpyUntil = Date.now() + 700;

        var top = section.getBoundingClientRect().top + window.scrollY - 24;
        window.scrollTo({
          top: Math.max(0, top),
          behavior: Fresh.prefersReducedMotion() ? 'auto' : 'smooth'
        });

        if (window.history && typeof window.history.replaceState === 'function') {
          window.history.replaceState(null, '', '#' + targetId);
        }
      });
    });

    if ('IntersectionObserver' in window) {
      var observer = new window.IntersectionObserver(
        function (entries) {
          if (Date.now() < lockSpyUntil) {
            return;
          }

          var visible = entries
            .filter(function (entry) {
              return entry.isIntersecting;
            })
            .sort(function (a, b) {
              return a.boundingClientRect.top - b.boundingClientRect.top;
            });

          if (visible.length) {
            setActiveTab(visible[0].target.id);
          }
        },
        {
          rootMargin: '-15% 0px -65% 0px',
          threshold: 0
        }
      );

      sections.forEach(function (item) {
        observer.observe(item.section);
      });
    }
  }

  Fresh.onReady(function () {
    initDetailTabs();
  });
})(window, document);
