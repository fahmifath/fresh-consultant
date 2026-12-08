(function (window) {
  'use strict';

  var Fresh = window.Fresh || {};

  Fresh.submitRegistration = function (payload) {
    var config = window.freshConfig || {};
    var messages = config.messages || {};
    var fallbackError = messages.submit_error || 'Pendaftaran gagal dikirim. Silakan coba lagi.';

    if (!config.ajaxUrl || !config.nonce) {
      return Promise.reject({
        status: 0,
        errors: null,
        message: fallbackError
      });
    }

    var body = new window.URLSearchParams();
    body.append('action', 'fresh_submit_registration');
    body.append('nonce', config.nonce);

    if (payload && typeof payload === 'object') {
      Object.keys(payload).forEach(function (key) {
        var val = payload[key];
        body.append(key, val === null || typeof val === 'undefined' ? '' : String(val));
      });
    }

    return window.fetch(config.ajaxUrl, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
      },
      credentials: 'same-origin',
      body: body.toString()
    })
      .then(function (response) {
        return response.json()
          .catch(function () {
            return null;
          })
          .then(function (json) {
            if (response.ok && json && json.success) {
              return json.data || {};
            }

            var errData = (json && json.data) ? json.data : {};
            return Promise.reject({
              status: response.status,
              errors: errData.errors || null,
              message: errData.message || fallbackError
            });
          });
      })
      .catch(function (err) {
        if (err && typeof err === 'object' && Object.prototype.hasOwnProperty.call(err, 'status')) {
          return Promise.reject(err);
        }

        return Promise.reject({
          status: 0,
          errors: null,
          message: fallbackError
        });
      });
  };

  window.Fresh = Fresh;
})(window);
