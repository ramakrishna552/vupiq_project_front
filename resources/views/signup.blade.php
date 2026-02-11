<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>VUPIQ – Create Account</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font -->
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600;700&display=swap" rel="stylesheet">

  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

  <style>
    /* =======================
       PAGE BACKGROUND
    ======================= */
    body {
      margin: 0;
      font-family: 'Orbitron', sans-serif;
    }

    .signup-section {
      min-height: 100vh;
      background: url('images/welcome.png') center/cover no-repeat;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    /* =======================
       GLASS CARD
    ======================= */
    .signup-card {
      width: 100%;
      max-width: 860px;
      padding: 60px;
      border-radius: 32px;
      background: rgba(255, 255, 255, 0.12);
      backdrop-filter: blur(24px);
      -webkit-backdrop-filter: blur(20px);
      color: #fff;
      box-shadow: 0 20px 60px rgba(0,0,0,.3);
    }

    /* =======================
       LOGO
    ======================= */
    .signup-logo {
      max-width: 394px;
      margin-bottom: 24px;
    }

    /* =======================
       TEXT
    ======================= */
    .signup-title {
      font-size: 32px;
      font-weight: 700;
      margin-bottom: 8px;
    }

    .signup-subtitle {
      font-size: 16px;
      opacity: .85;
      margin-bottom: 32px;
      font-family: lato;
    }

    /* =======================
       FORM
    ======================= */
    .form-label {
      font-size: 14px;
      margin-bottom: 6px;
    }

    .form-control {
      background: #3b3b3b;
      border: none;
      border-radius: 10px;
      padding: 14px;
      color: #fff;
    }

    .form-control::placeholder {
      color: #bbb;
      font-family: lato;
    }

    .form-check-label{
        font-family: lato;
    }

    .form-control:focus {
      background: #3b3b3b;
      color: #fff;
      box-shadow: none;
      outline: 2px solid #7D86ED;
    }

    /* =======================
       PASSWORD ICON
    ======================= */
    .password-wrapper {
      position: relative;
    }

    .toggle-password {
      position: absolute;
      right: 16px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      color: #ccc;
    }

    /* =======================
       ERROR
    ======================= */
    .error input {
      outline: 2px solid #ef4444 !important;
    }

    /* =======================
       BUTTON
    ======================= */
    .btn-submit {
      width: 100%;
      height: 52px;
      border-radius: 12px;
      border: none;
      font-weight: 600;
      color: #fff;
      background: linear-gradient(
        101.67deg,
        #93C3FD 0%,
        #7D86ED 45.89%,
        #5B63ED 100%
      );
    }

    /* =======================
       RESPONSIVE
    ======================= */
    @media (max-width: 768px) {
      .signup-card {
        padding: 32px;
      }

      .signup-title {
        font-size: 26px;
      }

      .signup-logo {
        max-width: 220px;
      }
    }

    @media (max-width: 576px) {
      .signup-card {
        padding: 24px;
      }
    }
  </style>
</head>

<body>

<section class="signup-section">
  <div class="signup-card">

    <!-- LOGO -->
    <img src="images/vupiq-logo.png" class="signup-logo" alt="VUPIQ Build">

    <!-- TITLE -->
    <h2 class="signup-title">Create Your Free Account</h2>
    <p class="signup-subtitle">
      Get instant access to AI-powered tools that help you build, customize,
      and launch professional websites — without coding.
    </p>

    <!-- FORM -->
    <form>

      <!-- NAME -->
      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <label class="form-label">First Name *</label>
          <input type="text" class="form-control" placeholder="Enter Your First Name">
        </div>

        <div class="col-md-6">
          <label class="form-label">Last Name *</label>
          <input type="text" class="form-control" placeholder="Enter Your Last Name">
        </div>
      </div>

      <!-- EMAIL -->
      <div class="mb-3">
        <label class="form-label">Email Address *</label>
        <input type="email" class="form-control w-100" placeholder="Enter Your Address">
      </div>

      <!-- PASSWORD -->
      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <label class="form-label">Password *</label>
          <div class="password-wrapper">
            <input type="password" id="password" class="form-control" placeholder="Enter Your Password">
            <span class="toggle-password" data-target="password">
              <i class="fa-solid fa-eye eye-open"></i>
              <i class="fa-solid fa-eye-slash eye-closed d-none"></i>
            </span>
          </div>
        </div>

        <div class="col-md-6">
          <label class="form-label">Confirm Password *</label>
          <div class="password-wrapper">
            <input type="password" id="confirm_password" class="form-control" placeholder="Confirm Password">
            <span class="toggle-password" data-target="confirm_password">
              <i class="fa-solid fa-eye eye-open"></i>
              <i class="fa-solid fa-eye-slash eye-closed d-none"></i>
            </span>
          </div>
          <small class="text-danger d-none" id="match-error">
            Passwords do not match
          </small>
        </div>
      </div>

      <!-- TERMS -->
      <div class="form-check mb-4">
        <input class="form-check-input" type="checkbox" id="terms">
        <label class="form-check-label">
          I agree with
          <a href="#" class="text-info">Privacy Policy</a>,
          <a href="#" class="text-info">Terms of Service</a>,
          <a href="#" class="text-info">Security Policy</a>
        </label>
      </div>

      <!-- SUBMIT -->
      <button type="submit" class="btn btn-submit">
        Submit
      </button>

    </form>
  </div>
</section>

<!-- =======================
     JAVASCRIPT
======================= -->
<script>
/* SHOW / HIDE PASSWORD */
document.querySelectorAll('.toggle-password').forEach(toggle => {
  toggle.addEventListener('click', () => {
    const input = document.getElementById(toggle.dataset.target);
    const openEye = toggle.querySelector('.eye-open');
    const closedEye = toggle.querySelector('.eye-closed');

    if (input.type === 'password') {
      input.type = 'text';
      openEye.classList.add('d-none');
      closedEye.classList.remove('d-none');
    } else {
      input.type = 'password';
      openEye.classList.remove('d-none');
      closedEye.classList.add('d-none');
    }
  });
});

/* CONFIRM PASSWORD CHECK */
const password = document.getElementById('password');
const confirm = document.getElementById('confirm_password');
const error = document.getElementById('match-error');

confirm.addEventListener('input', () => {
  if (confirm.value && confirm.value !== password.value) {
    error.classList.remove('d-none');
  } else {
    error.classList.add('d-none');
  }
});
</script>

</body>
</html>
