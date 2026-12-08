(function (window, document) {
  'use strict';

  var Fresh = window.Fresh;
  if (!Fresh) {
    return;
  }

  var DRAFT_KEY = 'fresh_registration_draft';

  function loadDraft() {
    try {
      var raw = window.sessionStorage.getItem(DRAFT_KEY);
      if (!raw) {
        return null;
      }
      var parsed = JSON.parse(raw);
      return parsed && typeof parsed === 'object' ? parsed : null;
    } catch (e) {
      return null;
    }
  }

  function saveDraft(stepNumber, values) {
    try {
      window.sessionStorage.setItem(
        DRAFT_KEY,
        JSON.stringify({
          step: stepNumber,
          values: values
        })
      );
    } catch (e) {
      // Ignore storage quota or private mode restrictions.
    }
  }

  function clearDraft() {
    try {
      window.sessionStorage.removeItem(DRAFT_KEY);
    } catch (e) {
      // Ignore storage errors.
    }
  }

  function initRegistrationWizard() {
    var form = Fresh.qs('#fresh-registration-wizard');
    if (!form) {
      return;
    }

    var config = window.freshConfig || {};
    var steps = Array.isArray(config.steps) ? config.steps : [];
    var messages = config.messages || {};
    var totalSteps = steps.length || 3;

    var stepPanels = Fresh.qsa('.registration-step', form);
    var progressSegments = Fresh.qsa('.registration-progress__segment', form);
    var counterEl = Fresh.qs('#fresh-step-counter', form);
    var stepNameEl = Fresh.qs('#fresh-step-name', form);
    var sectionTitleEl = Fresh.qs('#fresh-step-section-title', form);
    var prevBtn = Fresh.qs('#fresh-wizard-prev', form);
    var nextBtn = Fresh.qs('#fresh-wizard-next', form);
    var nextLabelEl = Fresh.qs('.registration-wizard__next-label', form);
    var feedbackEl = Fresh.qs('#fresh-wizard-feedback', form);
    var successPanel = Fresh.qs('#fresh-registration-success');

    var currentStep = 1;

    function getFieldInputs() {
      return Fresh.qsa('[data-field-wrapper] input, [data-field-wrapper] textarea', form);
    }

    function collectValues() {
      var data = {};
      getFieldInputs().forEach(function (input) {
        if (input.name) {
          data[input.name] = input.value;
        }
      });
      return data;
    }

    function restoreValues(savedValues) {
      if (!savedValues || typeof savedValues !== 'object') {
        return;
      }

      getFieldInputs().forEach(function (input) {
        if (input.name && Object.prototype.hasOwnProperty.call(savedValues, input.name)) {
          input.value = savedValues[input.name];
        }
      });
    }

    function getStepDefinition(stepNumber) {
      for (var i = 0; i < steps.length; i++) {
        if (Number(steps[i].number) === Number(stepNumber)) {
          return steps[i];
        }
      }
      return null;
    }

    function findStepForField(fieldName) {
      for (var i = 0; i < steps.length; i++) {
        var fields = Array.isArray(steps[i].fields) ? steps[i].fields : [];
        for (var j = 0; j < fields.length; j++) {
          if (fields[j].name === fieldName) {
            return Number(steps[i].number);
          }
        }
      }
      return 1;
    }

    function hideFeedback() {
      if (feedbackEl) {
        feedbackEl.textContent = '';
        feedbackEl.hidden = true;
      }
    }

    function showFeedback(message) {
      if (feedbackEl) {
        feedbackEl.textContent = message;
        feedbackEl.hidden = false;
      }
    }

    function formatCounter(stepNumber) {
      var tpl = messages.step_counter || 'Langkah %1$d dari %2$d';
      return String(tpl)
        .replace('%1$d', String(stepNumber))
        .replace('%2$d', String(totalSteps));
    }

    function goToStep(stepNumber, options) {
      var clamped = Math.max(1, Math.min(totalSteps, Number(stepNumber) || 1));
      var stepDef = getStepDefinition(clamped);
      var activePanel = null;

      currentStep = clamped;

      stepPanels.forEach(function (panel) {
        var isMatch = Number(panel.getAttribute('data-step')) === clamped;
        panel.classList.toggle('is-active', isMatch);
        if (isMatch) {
          activePanel = panel;
        }
      });

      progressSegments.forEach(function (segment) {
        var segStep = Number(segment.getAttribute('data-progress-step'));
        segment.classList.toggle('is-active', segStep <= clamped);
      });

      if (counterEl) {
        counterEl.textContent = formatCounter(clamped);
      }

      if (stepNameEl) {
        stepNameEl.textContent = stepDef
          ? stepDef.step_name
          : (activePanel ? activePanel.getAttribute('data-step-name') : '');
      }

      if (sectionTitleEl) {
        sectionTitleEl.textContent = stepDef
          ? stepDef.section_title
          : (activePanel ? activePanel.getAttribute('data-section-title') : '');
      }

      if (prevBtn) {
        prevBtn.hidden = clamped === 1;
      }

      var isLast = clamped === totalSteps;
      if (nextBtn) {
        nextBtn.classList.toggle('is-submit', isLast);
      }
      if (nextLabelEl) {
        nextLabelEl.textContent = isLast
          ? (messages.submit_label || 'Kirim Pendaftaran')
          : (messages.next_label || 'Selanjutnya');
      }

      if (!options || options.persist !== false) {
        saveDraft(currentStep, collectValues());
      }

      if (options && options.focusFirst && activePanel) {
        var firstInput = Fresh.qs('input, textarea', activePanel);
        if (firstInput) {
          firstInput.focus();
        }
      }
    }

    function showSuccessState() {
      clearDraft();
      form.hidden = true;
      if (successPanel) {
        successPanel.classList.add('is-active');
      }
    }

    function setSubmitting(isSubmitting) {
      if (nextBtn) {
        nextBtn.disabled = isSubmitting;
      }
      if (prevBtn) {
        prevBtn.disabled = isSubmitting;
      }
    }

    function handleStepAdvance() {
      hideFeedback();
      var stepDef = getStepDefinition(currentStep);
      var values = collectValues();
      var stepKey = stepDef ? stepDef.key : currentStep;
      var errors = Fresh.validateStep(stepKey, values);

      if (Object.keys(errors).length > 0) {
        var firstInvalid = Fresh.applyFormErrors(form, errors);
        if (firstInvalid) {
          firstInvalid.focus();
        }
        return;
      }

      Fresh.clearFieldErrors(form);

      if (currentStep < totalSteps) {
        goToStep(currentStep + 1, { focusFirst: true });
        return;
      }

      // If AJAX submission handler is loaded (step 13), delegate submission.
      if (typeof Fresh.submitRegistration === 'function') {
        var payload = Object.assign({}, values, {
          form_type: 'wizard',
          training_slug: (Fresh.qs('input[name="training_slug"]', form) || {}).value || '',
          website: (Fresh.qs('input[name="website"]', form) || {}).value || ''
        });

        setSubmitting(true);

        Fresh.submitRegistration(payload)
          .then(function () {
            showSuccessState();
          })
          .catch(function (err) {
            if (err && err.errors) {
              var errorKeys = Object.keys(err.errors);
              if (errorKeys.length) {
                var targetStep = findStepForField(errorKeys[0]);
                goToStep(targetStep);
                var firstBad = Fresh.applyFormErrors(form, err.errors);
                if (firstBad) {
                  firstBad.focus();
                }
              }
            } else {
              showFeedback(
                (err && err.message) ||
                messages.submit_error ||
                'Pendaftaran gagal dikirim. Silakan coba lagi.'
              );
            }
          })
          .finally(function () {
            setSubmitting(false);
          });
      } else {
        showSuccessState();
      }
    }

    // Restore draft and apply prefill when training_title is empty.
    var draft = loadDraft();
    if (draft && draft.values) {
      restoreValues(draft.values);
    }

    var titleInput = Fresh.qs('input[name="training_title"]', form);
    var slugInput = Fresh.qs('input[name="training_slug"]', form);
    if (config.prefill && config.prefill.training_title && titleInput && titleInput.value.trim() === '') {
      titleInput.value = config.prefill.training_title;
      if (slugInput && config.prefill.training_slug) {
        slugInput.value = config.prefill.training_slug;
      }
    }

    var initialStep = (draft && draft.step) ? draft.step : 1;
    goToStep(initialStep, { persist: false });

    getFieldInputs().forEach(function (input) {
      Fresh.on(input, 'input', function () {
        if (input.classList.contains('is-invalid')) {
          var err = Fresh.validate(input.name, input.value);
          if (!err) {
            Fresh.clearFieldError(form, input.name);
          } else {
            Fresh.showFieldError(form, input.name, err);
          }
        }
        hideFeedback();
        saveDraft(currentStep, collectValues());
      });
    });

    if (prevBtn) {
      Fresh.on(prevBtn, 'click', function () {
        hideFeedback();
        Fresh.clearFieldErrors(form);
        if (currentStep > 1) {
          goToStep(currentStep - 1, { focusFirst: true });
        }
      });
    }

    if (nextBtn) {
      Fresh.on(nextBtn, 'click', function () {
        handleStepAdvance();
      });
    }

    Fresh.on(form, 'submit', function (event) {
      event.preventDefault();
      handleStepAdvance();
    });
  }

  Fresh.onReady(function () {
    initRegistrationWizard();
  });
})(window, document);
