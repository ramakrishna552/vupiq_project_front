@extends('layouts.user')

@section('content')

<div style="height: 80px; width: 100%; background:#000;"></div>

<section class="faq-hero-wrapper">
    <div class="faq-hero-container d-flex align-items-start justify-content-between">

        <!-- LEFT CONTENT -->
        <div class="faq-content">
            <p class="faq-subtitle">
                Change Password
            </p>

            <h1 class="faq-title text-white">
                Update your password to keep your account secure.
            </h1>

            <div class="faq-breadcrumb">
                <span>Home</span>
                <span class="mx-2">»</span>
                <span class="active">Change Password</span>
            </div>
        </div>

        <!-- RIGHT IMAGE -->
        <div class="faq-image">
            <img src="{{ asset('images/ai-hand.png') }}" alt="AI Hand">
        </div>

    </div>
</section>

<div style="height: 80px; width: 100%; background:#000;"></div>

<section class="password-section">
  <div class="password-container">

    <form class="password-form">

      <!-- CURRENT PASSWORD -->
      <div class="form-group password-field">
        <label for="current_password">Current Password <span>*</span></label>

        <div class="input-wrapper">
          <input type="password" id="current_password">

          <span class="toggle-password" data-target="current_password">
            <svg class="eye-open" width="18" height="18" viewBox="0 0 24 24" fill="none">
              <path d="M1 12C3.5 7 7.5 4 12 4C16.5 4 20.5 7 23 12C20.5 17 16.5 20 12 20C7.5 20 3.5 17 1 12Z"
                stroke="white" stroke-width="1.5"/>
              <circle cx="12" cy="12" r="3" stroke="white" stroke-width="1.5"/>
            </svg>

            <svg class="eye-closed" width="18" height="18" viewBox="0 0 24 24" fill="none">
              <path d="M3 3L21 21" stroke="white" stroke-width="1.5"/>
              <path d="M6.5 6.5C4.5 8 2.9 10 1 12C3.5 17 7.5 20 12 20"
                stroke="white" stroke-width="1.5"/>
            </svg>
          </span>
        </div>
      </div>

      <!-- NEW PASSWORD -->
      <div class="form-group password-field">
        <label for="password">New Password <span>*</span></label>

        <div class="input-wrapper">
          <input type="password" id="password">

          <span class="toggle-password" data-target="password">
            <svg class="eye-open" width="18" height="18" viewBox="0 0 24 24" fill="none">
              <path d="M1 12C3.5 7 7.5 4 12 4C16.5 4 20.5 7 23 12C20.5 17 16.5 20 12 20C7.5 20 3.5 17 1 12Z"
                stroke="white" stroke-width="1.5"/>
              <circle cx="12" cy="12" r="3" stroke="white" stroke-width="1.5"/>
            </svg>

            <svg class="eye-closed" width="18" height="18" viewBox="0 0 24 24" fill="none">
              <path d="M3 3L21 21" stroke="white" stroke-width="1.5"/>
              <path d="M6.5 6.5C4.5 8 2.9 10 1 12C3.5 17 7.5 20 12 20"
                stroke="white" stroke-width="1.5"/>
            </svg>
          </span>
        </div>

        <!-- <div class="strength-meter">
          <span></span>
        </div> -->

        <small class="error-text">Password must be stronger</small>
      </div>

      <!-- CONFIRM PASSWORD -->
      <div class="form-group password-field">
        <label for="confirm_password">Confirm Password <span>*</span></label>

        <div class="input-wrapper">
          <input type="password" id="confirm_password">

          <span class="toggle-password" data-target="confirm_password">
            <svg class="eye-open" width="18" height="18" viewBox="0 0 24 24" fill="none">
              <path d="M1 12C3.5 7 7.5 4 12 4C16.5 4 20.5 7 23 12C20.5 17 16.5 20 12 20C7.5 20 3.5 17 1 12Z"
                stroke="white" stroke-width="1.5"/>
              <circle cx="12" cy="12" r="3" stroke="white" stroke-width="1.5"/>
            </svg>

            <svg class="eye-closed" width="18" height="18" viewBox="0 0 24 24" fill="none">
              <path d="M3 3L21 21" stroke="white" stroke-width="1.5"/>
              <path d="M6.5 6.5C4.5 8 2.9 10 1 12C3.5 17 7.5 20 12 20"
                stroke="white" stroke-width="1.5"/>
            </svg>
          </span>
        </div>

        <small class="error-text">Passwords do not match</small>
      </div>

      <button class="submit-btn">Submit</button>

    </form>
  </div>
</section>



<script>
/* SHOW / HIDE PASSWORD */
document.querySelectorAll('.toggle-password').forEach(toggle => {
  toggle.addEventListener('click', () => {
    const input = document.getElementById(toggle.dataset.target);
    const openEye = toggle.querySelector('.eye-open');
    const closedEye = toggle.querySelector('.eye-closed');

    if (input.type === 'password') {
      input.type = 'text';
      openEye.style.display = 'none';
      closedEye.style.display = 'block';
    } else {
      input.type = 'password';
      openEye.style.display = 'block';
      closedEye.style.display = 'none';
    }
  });
});

/* PASSWORD STRENGTH */
const passwordInput = document.getElementById('password');
const meter = document.querySelector('.strength-meter span');

passwordInput.addEventListener('input', () => {
  meter.className = '';
  if (!passwordInput.value) return;

  if (passwordInput.value.length < 6) {
    meter.classList.add('strength-weak');
  } else if (/[A-Z]/.test(passwordInput.value) && /\d/.test(passwordInput.value)) {
    meter.classList.add('strength-strong');
  } else {
    meter.classList.add('strength-medium');
  }
});

/* CONFIRM MATCH */
const confirmInput = document.getElementById('confirm_password');
confirmInput.addEventListener('input', () => {
  const group = confirmInput.closest('.form-group');
  group.classList.toggle(
    'error',
    confirmInput.value && confirmInput.value !== passwordInput.value
  );
});
</script>





@endsection