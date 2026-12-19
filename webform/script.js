(function () {
  const form = document.getElementById('enquiryForm');
  const alertBox = document.getElementById('alert');
  const submitBtn = document.getElementById('submitBtn');
  const message = document.getElementById('message');
  const counter = document.getElementById('counter');

  const rules = {
    full_name: (v) => {
      v = v.trim();
      if (!v) return 'Full name is required.';
      if (v.length < 2) return 'Name must be at least 2 characters.';
      if (!/^[\p{L} .'-]+$/u.test(v)) return 'Name contains invalid characters.';
      return '';
    },
    email: (v) => {
      v = v.trim();
      if (!v) return 'Email is required.';
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v)) return 'Enter a valid email address.';
      return '';
    },
    phone: (v) => {
      v = v.trim();
      if (!v) return 'Phone number is required.';
      if (!/^\+?[0-9 ()-]{7,20}$/.test(v)) return 'Enter a valid phone number.';
      return '';
    },
    course: (v) => (v ? '' : 'Please select a course.'),
    message: (v) => {
      v = v.trim();
      if (!v) return 'Message is required.';
      if (v.length < 10) return 'Message must be at least 10 characters.';
      return '';
    },
    consent: (_v, el) => (el.checked ? '' : 'You must agree to continue.'),
  };

  function validateField(name) {
    const el = form.elements[name];
    const msg = rules[name](el.value, el);
    const wrapper = el.closest('.field');
    document.getElementById('err-' + name).textContent = msg;
    wrapper.classList.toggle('invalid', !!msg);
    wrapper.classList.toggle('valid', !msg);
    return !msg;
  }

  // Live feedback
  Object.keys(rules).forEach((name) => {
    const el = form.elements[name];
    el.addEventListener('blur', () => validateField(name));
    el.addEventListener('input', () => {
      if (el.closest('.field').classList.contains('invalid')) validateField(name);
    });
    el.addEventListener('change', () => validateField(name));
  });

  message.addEventListener('input', () => {
    counter.textContent = message.value.length + '/500';
  });

  function showAlert(type, text) {
    alertBox.textContent = text;
    alertBox.className = 'alert ' + type;
    alertBox.hidden = false;
    alertBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    alertBox.hidden = true;

    const allValid = Object.keys(rules).map(validateField).every(Boolean);
    if (!allValid) {
      showAlert('fail', 'Please fix the highlighted fields.');
      return;
    }

    submitBtn.disabled = true;
    submitBtn.textContent = 'Submitting...';

    try {
      const res = await fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
      });
      const data = await res.json();

      if (data.success) {
        showAlert('success', data.message);
        form.reset();
        counter.textContent = '0/500';
        form.querySelectorAll('.field').forEach((f) => f.classList.remove('valid', 'invalid'));
      } else {
        // Show server-side field errors, if any
        if (data.errors) {
          Object.entries(data.errors).forEach(([name, msg]) => {
            const span = document.getElementById('err-' + name);
            if (span) {
              span.textContent = msg;
              span.closest('.field').classList.add('invalid');
            }
          });
        }
        showAlert('fail', data.message || 'Submission failed.');
      }
    } catch (err) {
      showAlert('fail', 'Network error. Please try again.');
    } finally {
      submitBtn.disabled = false;
      submitBtn.textContent = 'Submit';
    }
  });
})();
