(function (window) {
  'use strict';

  var Fresh = window.Fresh || {};

  function getConfig() {
    return window.freshConfig || {};
  }

  function getMessages() {
    return getConfig().messages || {};
  }

  function formatMessage(template, label) {
    if (!template) {
      return '';
    }
    return String(template).replace('%s', label || '');
  }

  function findFieldDefinition(fieldName) {
    var config = getConfig();
    var steps = Array.isArray(config.steps) ? config.steps : [];
    var i;
    var j;

    for (i = 0; i < steps.length; i++) {
      var fields = Array.isArray(steps[i].fields) ? steps[i].fields : [];
      for (j = 0; j < fields.length; j++) {
        if (fields[j].name === fieldName) {
          return fields[j];
        }
      }
    }

    var quickFields = Array.isArray(config.quickFields) ? config.quickFields : [];
    for (i = 0; i < quickFields.length; i++) {
      if (quickFields[i].name === fieldName) {
        return quickFields[i];
      }
    }

    return null;
  }

  function findStepByKey(stepKey) {
    var steps = Array.isArray(getConfig().steps) ? getConfig().steps : [];
    for (var i = 0; i < steps.length; i++) {
      if (steps[i].key === stepKey || steps[i].number === stepKey) {
        return steps[i];
      }
    }
    return null;
  }

  Fresh.validate = function (fieldOrName, value) {
    var field = typeof fieldOrName === 'string' ? findFieldDefinition(fieldOrName) : fieldOrName;
    if (!field) {
      return '';
    }

    var messages = getMessages();
    var rules = Array.isArray(field.rules) ? field.rules : [];
    var label = field.label || field.name || '';
    var raw = value === null || typeof value === 'undefined' ? '' : String(value);
    var trimmed = raw.trim();
    var isRequired = Boolean(field.required) || rules.indexOf('required') !== -1;

    if (isRequired && trimmed === '') {
      return formatMessage(messages.required || '%s wajib diisi.', label);
    }

    if (trimmed === '') {
      return '';
    }

    if (field.max_length && trimmed.length > Number(field.max_length)) {
      return formatMessage(messages.max_length || '%s terlalu panjang.', label);
    }

    if (rules.indexOf('positive_int') !== -1 && !/^[1-9]\d*$/.test(trimmed)) {
      return messages.positive_int || 'Jumlah peserta harus berupa angka.';
    }

    if (rules.indexOf('email') !== -1 && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(trimmed)) {
      return messages.email || 'Format email tidak valid.';
    }

    if (rules.indexOf('phone') !== -1) {
      var validChars = /^\+?[\d\s-]+$/.test(trimmed);
      var digits = trimmed.replace(/\D/g, '');
      if (!validChars || digits.length < 8 || digits.length > 15) {
        return messages.phone || 'Nomor HP tidak valid.';
      }
    }

    return '';
  };

  Fresh.validateFields = function (fields, values) {
    var errors = {};
    var safeValues = values || {};

    if (!Array.isArray(fields)) {
      return errors;
    }

    fields.forEach(function (field) {
      var message = Fresh.validate(field, safeValues[field.name]);
      if (message) {
        errors[field.name] = message;
      }
    });

    return errors;
  };

  Fresh.validateStep = function (stepKey, values) {
    var step = findStepByKey(stepKey);
    if (!step) {
      return {};
    }
    return Fresh.validateFields(step.fields || [], values);
  };

  Fresh.showFieldError = function (formEl, fieldName, message) {
    if (!formEl) {
      return null;
    }

    var wrapper = formEl.querySelector('[data-field-wrapper="' + fieldName + '"]');
    if (!wrapper) {
      return null;
    }

    var input = wrapper.querySelector('input, textarea, select');
    var errorEl = wrapper.querySelector('.form-field__error');

    if (input) {
      input.classList.add('is-invalid');
      input.setAttribute('aria-invalid', 'true');
    }

    if (errorEl) {
      errorEl.textContent = message;
      errorEl.hidden = false;
    }

    return input;
  };

  Fresh.clearFieldError = function (formEl, fieldName) {
    if (!formEl) {
      return;
    }

    var wrapper = formEl.querySelector('[data-field-wrapper="' + fieldName + '"]');
    if (!wrapper) {
      return;
    }

    var input = wrapper.querySelector('input, textarea, select');
    var errorEl = wrapper.querySelector('.form-field__error');

    if (input) {
      input.classList.remove('is-invalid');
      input.removeAttribute('aria-invalid');
    }

    if (errorEl) {
      errorEl.textContent = '';
      errorEl.hidden = true;
    }
  };

  Fresh.clearFieldErrors = function (formEl) {
    if (!formEl) {
      return;
    }

    var wrappers = formEl.querySelectorAll('[data-field-wrapper]');
    Array.prototype.forEach.call(wrappers, function (wrapper) {
      var name = wrapper.getAttribute('data-field-wrapper');
      if (name) {
        Fresh.clearFieldError(formEl, name);
      }
    });
  };

  Fresh.applyFormErrors = function (formEl, errors) {
    var firstInvalid = null;

    Fresh.clearFieldErrors(formEl);

    if (!errors) {
      return null;
    }

    Object.keys(errors).forEach(function (fieldName) {
      var input = Fresh.showFieldError(formEl, fieldName, errors[fieldName]);
      if (!firstInvalid && input) {
        firstInvalid = input;
      }
    });

    return firstInvalid;
  };

  window.Fresh = Fresh;
})(window);
