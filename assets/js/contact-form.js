/**
 * Aanur Contact Form AJAX Handler
 */
document.addEventListener('DOMContentLoaded', function () {
  var contactForms = document.querySelectorAll('.aanur-ajax-contact-form');

  contactForms.forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();

      var submitBtn = form.querySelector('button[type="submit"]');
      var responseBox = form.querySelector('.aanur-form-response');
      if (!responseBox) {
        responseBox = document.createElement('div');
        responseBox.className = 'aanur-form-response';
        responseBox.style.cssText = 'grid-column: 1 / -1; margin-top: 16px; padding: 14px 18px; border-radius: 8px; font-family: var(--aanur-font-body); font-size: 14px;';
        form.appendChild(responseBox);
      }

      var originalBtnText = submitBtn ? submitBtn.innerHTML : '';
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.setAttribute('aria-busy', 'true');
        submitBtn.innerHTML = 'Sending...';
      }

      responseBox.style.display = 'none';
      responseBox.setAttribute('role', 'status');
      responseBox.setAttribute('aria-live', 'polite');
      responseBox.className = 'aanur-form-response';

      var formData = new FormData(form);
      formData.append('action', 'aanur_submit_contact');
      if (window.aanurData && window.aanurData.nonce) {
        formData.append('nonce', window.aanurData.nonce);
      }

      var ajaxUrl = (window.aanurData && window.aanurData.ajaxUrl) ? window.aanurData.ajaxUrl : '/wp-admin/admin-ajax.php';

      fetch(ajaxUrl, {
        method: 'POST',
        body: formData
      })
      .then(function (res) { return res.json(); })
      .then(function (data) {
        if (data.success) {
          responseBox.style.display = 'block';
          responseBox.style.background = 'rgba(22, 101, 52, 0.1)';
          responseBox.style.border = '1px solid #166534';
          responseBox.style.color = '#166534';
          responseBox.textContent = data.data.message || 'Thank you! Your message has been sent successfully.';
          form.reset();
        } else {
          responseBox.style.display = 'block';
          responseBox.style.background = 'rgba(185, 28, 28, 0.08)';
          responseBox.style.border = '1px solid #B91C1C';
          responseBox.style.color = '#B91C1C';
          responseBox.textContent = data.data.message || 'An error occurred. Please try again or email us directly.';
        }
      })
      .catch(function () {
        responseBox.style.display = 'block';
        responseBox.style.background = 'rgba(185, 28, 28, 0.08)';
        responseBox.style.border = '1px solid #B91C1C';
        responseBox.style.color = '#B91C1C';
        responseBox.textContent = 'Network error. Please try again or reach out at hello@aanur.com';
      })
      .finally(function () {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.removeAttribute('aria-busy');
          submitBtn.innerHTML = originalBtnText;
        }
      });
    });
  });
});
