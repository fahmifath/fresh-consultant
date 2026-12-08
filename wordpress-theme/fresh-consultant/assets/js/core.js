(function (window, document) {
  'use strict';

  var Fresh = window.Fresh || {};

  Fresh.qs = function (selector, root) {
    return (root || document).querySelector(selector);
  };

  Fresh.qsa = function (selector, root) {
    return Array.prototype.slice.call((root || document).querySelectorAll(selector));
  };

  Fresh.on = function (target, eventName, handler, options) {
    if (!target || typeof target.addEventListener !== 'function') {
      return;
    }
    target.addEventListener(eventName, handler, options || false);
  };

  Fresh.onReady = function (callback) {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', callback);
    } else {
      callback();
    }
  };

  Fresh.prefersReducedMotion = function () {
    return Boolean(
      window.matchMedia &&
      window.matchMedia('(prefers-reduced-motion: reduce)').matches
    );
  };

  Fresh.initReveal = function () {
    var items = Fresh.qsa('.reveal');
    if (!items.length) {
      return;
    }

    Fresh.qsa('.training-grid').forEach(function (grid) {
      Array.prototype.slice.call(grid.children).forEach(function (card, index) {
        if (card.classList.contains('reveal')) {
          card.style.animationDelay = (index % 3) * 90 + 'ms';
        }
      });
    });

    if (!('IntersectionObserver' in window) || Fresh.prefersReducedMotion()) {
      items.forEach(function (el) {
        el.classList.add('is-visible');
      });
      return;
    }

    var observer = new window.IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12 }
    );

    items.forEach(function (el) {
      observer.observe(el);
    });
  };

  window.Fresh = Fresh;

  Fresh.onReady(function () {
    Fresh.initReveal();
  });
})(window, document);
