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

        var top = section.getBoundingClientRect().top + window.scrollY - 112;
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

  function initQuickForm() {
    var form = Fresh.qs('#fresh-quick-form');
    if (!form) {
      return;
    }

    var config = window.freshConfig || {};
    var quickFields = Array.isArray(config.quickFields) ? config.quickFields : [];
    var messages = config.messages || {};
    var feedbackEl = Fresh.qs('.quick-form__feedback', form);
    var submitBtn = Fresh.qs('.quick-form__submit', form);

    function getFieldInputs() {
      return Fresh.qsa('[data-field-wrapper] input, [data-field-wrapper] textarea', form);
    }

    function collectValues() {
      var values = {};
      getFieldInputs().forEach(function (input) {
        if (input.name) {
          values[input.name] = input.value;
        }
      });
      return values;
    }

    function hideFeedback() {
      if (!feedbackEl) {
        return;
      }
      feedbackEl.textContent = '';
      feedbackEl.classList.remove('is-success', 'is-error');
      feedbackEl.hidden = true;
    }

    function showFeedback(message, type) {
      if (!feedbackEl) {
        return;
      }
      feedbackEl.textContent = message;
      feedbackEl.classList.toggle('is-success', type === 'success');
      feedbackEl.classList.toggle('is-error', type === 'error');
      feedbackEl.hidden = false;
    }

    getFieldInputs().forEach(function (input) {
      Fresh.on(input, 'input', function () {
        if (input.classList.contains('is-invalid') && typeof Fresh.validate === 'function') {
          var err = Fresh.validate(input.name, input.value);
          if (!err) {
            Fresh.clearFieldError(form, input.name);
          } else {
            Fresh.showFieldError(form, input.name, err);
          }
        }
        hideFeedback();
      });
    });

    Fresh.on(form, 'submit', function (event) {
      event.preventDefault();
      hideFeedback();

      if (typeof Fresh.validateFields !== 'function' || typeof Fresh.submitRegistration !== 'function') {
        return;
      }

      var values = collectValues();
      var errors = Fresh.validateFields(quickFields, values);

      if (Object.keys(errors).length > 0) {
        var firstInvalid = Fresh.applyFormErrors(form, errors);
        if (firstInvalid) {
          firstInvalid.focus();
        }
        return;
      }

      Fresh.clearFieldErrors(form);

      if (submitBtn) {
        submitBtn.disabled = true;
      }

      var payload = Object.assign({}, values, {
        form_type: 'quick',
        training_slug: (Fresh.qs('input[name="training_slug"]', form) || {}).value || '',
        website: (Fresh.qs('input[name="website"]', form) || {}).value || ''
      });

      Fresh.submitRegistration(payload)
        .then(function (data) {
          form.reset();
          Fresh.clearFieldErrors(form);
          showFeedback(
            (data && data.message) ||
            messages.quick_success ||
            'Pendaftaran berhasil dikirim. Tim kami akan segera menghubungi Anda.',
            'success'
          );
        })
        .catch(function (err) {
          if (err && err.errors) {
            var firstBad = Fresh.applyFormErrors(form, err.errors);
            if (firstBad) {
              firstBad.focus();
            }
          } else {
            showFeedback(
              (err && err.message) ||
              messages.submit_error ||
              'Pendaftaran gagal dikirim. Silakan coba lagi.',
              'error'
            );
          }
        })
        .finally(function () {
          if (submitBtn) {
            submitBtn.disabled = false;
          }
        });
    });
  }

  Fresh.onReady(function () {
    initDetailTabs();
    initQuickForm();
  });
})(window, document);
