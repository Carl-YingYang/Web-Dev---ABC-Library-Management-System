<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($title) ? $title : 'ABC Library - Login' ?></title>

  <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/custom.css'); ?>">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

  <style>
    /* Login Page Specific Styles */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html, body {
      height: 100%;
      width: 100%;
    }

    body {
      background: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      overflow: hidden;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body::before {
      content: '';
      position: fixed;
      width: 600px;
      height: 600px;
      background: radial-gradient(circle, rgba(0, 212, 255, 0.12) 0%, transparent 70%);
      top: -250px;
      right: -250px;
      border-radius: 50%;
      animation: float 25s ease-in-out infinite;
      pointer-events: none;
      z-index: 0;
    }

    body::after {
      content: '';
      position: fixed;
      width: 500px;
      height: 500px;
      background: radial-gradient(circle, rgba(0, 153, 255, 0.1) 0%, transparent 70%);
      bottom: -200px;
      left: -200px;
      border-radius: 50%;
      animation: float 20s ease-in-out infinite reverse;
      pointer-events: none;
      z-index: 0;
    }

    @keyframes float {
      0%, 100% { transform: translate(0, 0) scale(1); }
      50% { transform: translate(30px, 30px) scale(1.05); }
    }

    .login-wrapper {
      position: relative;
      z-index: 1;
      width: 100%;
      max-width: 420px;
      padding: 1.5rem;
    }

    .login-card {
      background: rgba(15, 32, 39, 0.6);
      backdrop-filter: blur(20px);
      border-radius: 18px;
      border: 2px solid rgba(0, 212, 255, 0.35);
      box-shadow: 
        0 8px 32px rgba(0, 0, 0, 0.4),
        0 0 40px rgba(0, 212, 255, 0.15),
        inset 0 1px 0 rgba(255, 255, 255, 0.1);
      overflow: hidden;
      animation: slideUp 0.7s cubic-bezier(0.4, 0, 0.2, 1);
    }

    @keyframes slideUp {
      from {
        opacity: 0;
        transform: translateY(50px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .login-header {
      background: linear-gradient(180deg, rgba(0, 212, 255, 0.08) 0%, rgba(0, 153, 255, 0.04) 100%);
      border-bottom: 1px solid rgba(0, 212, 255, 0.25);
      padding: 2.5rem 2rem;
      text-align: center;
    }

    .login-icon {
      font-size: 3.5rem;
      color: #00d4ff;
      margin-bottom: 1rem;
      filter: drop-shadow(0 0 20px rgba(0, 212, 255, 0.8));
      animation: pulse-glow 3s ease-in-out infinite;
    }

    @keyframes pulse-glow {
      0%, 100% { filter: drop-shadow(0 0 20px rgba(0, 212, 255, 0.8)); }
      50% { filter: drop-shadow(0 0 30px rgba(0, 212, 255, 1)); }
    }

    .login-title {
      color: #ffffff;
      font-size: 2rem;
      font-weight: 800;
      margin: 0 0 0.3rem;
      text-shadow: 0 0 15px rgba(0, 212, 255, 0.4);
      letter-spacing: 1px;
    }

    .login-subtitle {
      color: rgba(0, 212, 255, 0.8);
      font-size: 0.85rem;
      margin: 0;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .login-body {
      padding: 2.2rem 2rem;
    }

    /* Alert */
    .alert-error {
      background: rgba(255, 107, 107, 0.12);
      border: 2px solid rgba(255, 107, 107, 0.5);
      color: #ff6b6b;
      padding: 1rem 1.2rem;
      border-radius: 10px;
      margin-bottom: 1.8rem;
      display: flex;
      align-items: flex-start;
      gap: 0.8rem;
      animation: slideInDown 0.4s ease;
    }

    .alert-error i {
      font-size: 1.2rem;
      flex-shrink: 0;
      margin-top: 0.2rem;
    }

    @keyframes slideInDown {
      from {
        opacity: 0;
        transform: translateY(-15px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Form Group */
    .form-group-login {
      margin-bottom: 1.6rem;
    }

    .form-label-login {
      color: #ffffff;
      font-weight: 700;
      font-size: 0.95rem;
      margin-bottom: 0.6rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      text-shadow: 0 0 8px rgba(0, 212, 255, 0.25);
      letter-spacing: 0.4px;
    }

    .form-label-login i {
      color: #00d4ff;
      font-size: 1rem;
      filter: drop-shadow(0 0 6px rgba(0, 212, 255, 0.6));
    }

    .form-control-login {
      background: linear-gradient(135deg, rgba(255, 255, 255, 0.04) 0%, rgba(255, 255, 255, 0.01) 100%);
      border: 2px solid rgba(0, 212, 255, 0.3);
      color: #ffffff;
      padding: 0.9rem 1rem;
      border-radius: 9px;
      font-size: 0.95rem;
      width: 100%;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }

    .form-control-login::placeholder {
      color: rgba(255, 255, 255, 0.25);
    }

    .form-control-login:hover {
      border-color: rgba(0, 212, 255, 0.5);
      box-shadow: 0 4px 15px rgba(0, 212, 255, 0.2);
    }

    .form-control-login:focus {
      border-color: #00d4ff;
      background: linear-gradient(135deg, rgba(0, 212, 255, 0.1) 0%, rgba(0, 153, 255, 0.05) 100%);
      outline: none;
      box-shadow: 
        0 0 15px rgba(0, 212, 255, 0.4),
        0 0 30px rgba(0, 212, 255, 0.2),
        inset 0 0 8px rgba(0, 212, 255, 0.08);
      transform: translateY(-1px);
    }

    /* Login Button */
    .btn-login {
      width: 100%;
      padding: 1rem;
      background: linear-gradient(135deg, #00d4ff 0%, #0099ff 100%);
      color: #ffffff;
      border: none;
      border-radius: 9px;
      font-weight: 700;
      font-size: 1rem;
      cursor: pointer;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      box-shadow: 
        0 4px 20px rgba(0, 212, 255, 0.4),
        inset 0 1px 0 rgba(255, 255, 255, 0.2);
      text-transform: uppercase;
      letter-spacing: 1px;
      position: relative;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.7rem;
      margin-top: 0.5rem;
    }

    .btn-login::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.25), transparent);
      transition: left 0.5s ease;
    }

    .btn-login:hover::before {
      left: 100%;
    }

    .btn-login:hover {
      background: linear-gradient(135deg, #00e5ff 0%, #00b0ff 100%);
      transform: translateY(-3px);
      box-shadow: 
        0 0 35px rgba(0, 212, 255, 0.7),
        0 6px 25px rgba(0, 212, 255, 0.4);
    }

    .btn-login:active {
      transform: translateY(-1px);
    }

    .btn-login i {
      font-size: 1rem;
      transition: transform 0.3s ease;
    }

    .btn-login:hover i {
      transform: rotate(15deg);
    }

    /* Footer */
    .login-footer {
      margin-top: 1.8rem;
      padding-top: 1.5rem;
      border-top: 1px solid rgba(0, 212, 255, 0.15);
      text-align: center;
    }

    .login-footer p {
      color: rgba(255, 255, 255, 0.5);
      font-size: 0.9rem;
      margin: 0 0 0.6rem;
    }

    .register-link {
      color: #00d4ff;
      text-decoration: none;
      font-weight: 700;
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      font-size: 0.9rem;
      text-shadow: 0 0 8px rgba(0, 212, 255, 0.3);
    }

    .register-link:hover {
      color: #33ddff;
      text-decoration: none;
      text-shadow: 0 0 15px rgba(0, 212, 255, 0.6);
    }

    .register-link i {
      transition: transform 0.3s ease;
      font-size: 0.95rem;
    }

    .register-link:hover i {
      transform: translateX(3px);
    }

    /* Responsive */
    @media (max-width: 480px) {
      .login-wrapper {
        max-width: 100%;
        padding: 1rem;
      }

      .login-header {
        padding: 2rem 1.5rem;
      }

      .login-icon {
        font-size: 2.8rem;
        margin-bottom: 0.8rem;
      }

      .login-title {
        font-size: 1.6rem;
      }

      .login-body {
        padding: 1.8rem 1.5rem;
      }

      .btn-login {
        padding: 0.9rem;
        font-size: 0.95rem;
      }

      .form-control-login {
        padding: 0.85rem 0.95rem;
        font-size: 0.9rem;
      }

      .form-label-login {
        font-size: 0.9rem;
      }
    }
  </style>
</head>
<body>
  <div class="login-wrapper">
    <div class="login-card">
      <!-- Header -->
      <div class="login-header">
        <i class="fas fa-book-reader login-icon"></i>
        <h1 class="login-title">ABC Library</h1>
        <p class="login-subtitle">Staff Portal</p>
      </div>

      <!-- Body -->
      <div class="login-body">
        <form action="<?= site_url('Login/login') ?>" method="post" autocomplete="off">
          
          <!-- Error Alert -->
          <?php if($this->session->flashdata('err')): ?>
            <div class="alert-error">
              <i class="fas fa-exclamation-circle"></i>
              <div><?= $this->session->flashdata('err') ?></div>
            </div>
          <?php endif; ?>

          <!-- Username Field -->
          <div class="form-group-login">
            <label class="form-label-login">
              <i class="fas fa-user"></i> Username
            </label>
            <input 
              type="text" 
              name="users_id" 
              class="form-control-login" 
              placeholder="Enter username"
              required
              autocomplete="off">
          </div>

          <!-- Password Field -->
          <div class="form-group-login">
            <label class="form-label-login">
              <i class="fas fa-lock"></i> Password
            </label>
            <input 
              type="password" 
              name="pword" 
              class="form-control-login" 
              placeholder="Enter password"
              required
              autocomplete="off">
          </div>

          <!-- Login Button -->
          <button type="submit" class="btn-login">
            <i class="fas fa-sign-in-alt"></i> Login
          </button>
        </form>

        <!-- Footer -->
        <div class="login-footer">
          <p>New user?</p>
          <a href="<?= site_url('User/index') ?>" class="register-link">
            <i class="fas fa-user-plus"></i> Register
          </a>
        </div>
      </div>
    </div>
  </div>

  <script src="<?= base_url('assets/js/bootstrap.js'); ?>"></script>
</body>
</html>