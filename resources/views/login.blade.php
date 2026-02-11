<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>VUPIQ Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        /* =========================
       PAGE SECTION
    ========================= */
        .login-section {
            min-height: 100vh;
            background: url('images/welcome.png') center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        /* =========================
       GLASS CONTAINER
    ========================= */
        .login-card {
            width: 80%;
            max-width: 860px;
            border-radius: 32px;
            padding: 60px;
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            color: #fff;
        }

        /* =========================
       LOGO
    ========================= */
        .login-logo {
            max-width: 394px;
            height: auto;
            margin-bottom: 24px;
        }

        /* =========================
       TEXT
    ========================= */
        .login-title {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 8px;
            font-family: 'Orbitron', sans-serif;
        }

        .login-subtitle {
            font-size: 16px;
            opacity: 0.85;
            margin-bottom: 32px;
        }

        /* =========================
       INPUTS
    ========================= */
        .form-label {
            font-size: 16px;
            margin-bottom: 6px;
            font-family: 'Orbitron', sans-serif;
        }

        .form-control {
            background: #3b3b3b;
            border: none;
            border-radius: 10px;
            color: #fff;
            padding: 14px;
        }

        .form-control::placeholder {
            color: #bbb;
        }

        .form-control:focus {
            box-shadow: none;
            outline: 2px solid #7D86ED;
            background: #3b3b3b;
            color: #fff;
        }

        /* =========================
       PASSWORD ICON
    ========================= */
        .password-wrapper {
            position: relative;
        }

        .password-wrapper i {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #ccc;
            cursor: pointer;
        }

        /* =========================
       BUTTON
    ========================= */
        .btn-submit {
            width: 100%;
            height: 52px;
            border-radius: 12px;
            border: none;
            color: #fff;
            font-weight: 600;
            background: linear-gradient(101.67deg,
                    #93C3FD 0%,
                    #7D86ED 45.89%,
                    #5B63ED 100%);
        }

        /* =========================
       LINKS
    ========================= */
        .login-links {
            font-size: 14px;
        }

        .login-links a {
            color: #9fb4ff;
            text-decoration: none;
        }

        .login-links a:hover {
            text-decoration: underline;
        }

        /* =========================
       RESPONSIVE
    ========================= */
        @media (max-width: 768px) {
            .login-card {
                padding: 32px;
            }

            .login-logo {
                max-width: 200px;
            }

            .login-title {
                font-size: 26px;
            }
        }

        @media (max-width: 576px) {
            .login-card {
                padding: 24px;
                width: 320px;
            }

        }
    </style>

</head>
<body>

    <section class="login-section">
        <div class="login-card">

            <!-- LOGO -->
            <img src="images/vupiq-logo.png"
                class="login-logo"
                alt="VUPIQ Build">

            <!-- TITLE -->
            <h2 class="login-title">Welcome Back</h2>
            <p class="login-subtitle">
                Sign in to continue building your website effortlessly with AI.
            </p>

            <!-- FORM -->
            <form>
                <!-- USERNAME -->
                <div class="mb-3">
                    <label class="form-label">Username or Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" placeholder="Enter Your Mail">
                </div>

                <!-- PASSWORD -->
                <div class="mb-3">
                    <label class="form-label">Password *</label>
                    <div class="password-wrapper">
                        <input type="password" id="password" class="form-control" placeholder="Enter Your Password">
                        <span class="toggle-password" data-target="password">
                            <i class="fa-solid fa-eye eye-open"></i>
                            <i class="fa-solid fa-eye-slash eye-closed d-none"></i>
                        </span>
                    </div>

                </div>

                <!-- OPTIONS -->
                <div class="d-flex justify-content-between align-items-center mb-4 login-links">
                    <div>
                        <input type="checkbox" id="remember">
                        <label for="remember"> Remember Me</label>
                    </div>
                    <a href="{{ 'change-password' }}">Forgot Password?</a>
                </div>

                <div class="mb-4 login-links">
                    Don’t have any account? <a href="{{'signup'}}">Register Now</a>
                </div>

                <!-- SUBMIT -->
                <button type="submit" class="btn-submit">
                    Submit
                </button>
            </form>

        </div>
    </section>
     <script>
  document.addEventListener('DOMContentLoaded', () => {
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
  });
</script>
</body>

</html>