<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add New User | ABC Library</title>

  <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/custom.css'); ?>">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

  <style>
    /* ==== Add User Page Styling (follows Login Reference) ==== */
    body {
      background: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: #fff;
    }

    .adduser-wrapper {
      width: 100%;
      max-width: 520px;
      background: rgba(15, 32, 39, 0.65);
      backdrop-filter: blur(18px);
      border-radius: 18px;
      border: 2px solid rgba(0, 212, 255, 0.3);
      box-shadow: 
        0 8px 32px rgba(0, 0, 0, 0.4),
        0 0 35px rgba(0, 212, 255, 0.15);
      padding: 2.5rem;
      animation: fadeIn 0.8s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(40px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .adduser-header {
      text-align: center;
      margin-bottom: 2rem;
    }

    .adduser-header i {
      font-size: 3rem;
      color: #00d4ff;
      filter: drop-shadow(0 0 15px rgba(0, 212, 255, 0.8));
      margin-bottom: 0.8rem;
    }

    .adduser-header h1 {
      font-weight: 800;
      font-size: 1.9rem;
      text-shadow: 0 0 15px rgba(0, 212, 255, 0.4);
    }

    .adduser-header p {
      color: rgba(0, 212, 255, 0.8);
      font-size: 0.9rem;
      text-transform: uppercase;
      letter-spacing: 1px;
      font-weight: 600;
    }

    form label {
      display: block;
      margin-top: 1rem;
      font-weight: 700;
      color: #fff;
      letter-spacing: 0.4px;
      text-shadow: 0 0 8px rgba(0, 212, 255, 0.25);
    }

    form input {
      width: 100%;
      background: rgba(255, 255, 255, 0.05);
      border: 2px solid rgba(0, 212, 255, 0.3);
      border-radius: 10px;
      color: #fff;
      padding: 0.9rem 1rem;
      font-size: 1rem;
      margin-top: 0.5rem;
      transition: 0.3s ease;
    }

    form input:focus {
      border-color: #00d4ff;
      box-shadow: 
        0 0 15px rgba(0, 212, 255, 0.4),
        inset 0 0 6px rgba(0, 212, 255, 0.1);
      outline: none;
      transform: translateY(-1px);
    }

    .form-actions {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: 2rem;
      gap: 1rem;
    }

    .btn-cancel,
    .btn-submit {
      flex: 1;
      padding: 0.9rem;
      border-radius: 10px;
      border: none;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      transition: all 0.3s ease;
    }

    .btn-cancel {
      background: rgba(255, 255, 255, 0.05);
      color: #00d4ff;
      border: 2px solid rgba(0, 212, 255, 0.4);
    }

    .btn-cancel:hover {
      background: rgba(0, 212, 255, 0.1);
      box-shadow: 0 0 15px rgba(0, 212, 255, 0.4);
    }

    .btn-submit {
      background: linear-gradient(135deg, #00d4ff 0%, #0099ff 100%);
      color: #fff;
      box-shadow: 0 4px 20px rgba(0, 212, 255, 0.4);
    }

    .btn-submit:hover {
      transform: translateY(-3px);
      box-shadow: 0 0 30px rgba(0, 212, 255, 0.7);
    }
  </style>
</head>
<body>

  <div class="adduser-wrapper">
    <div class="adduser-header">
      <i class="fas fa-user-plus"></i>
      <h1>Add New User</h1>
      <p>Enter user credentials below</p>
    </div>

    <?php if(validation_errors()): ?>
      <div class="alert alert-danger"><?= validation_errors(); ?></div>
    <?php endif; ?>

    <form action="<?= site_url('User/add') ?>" method="post">
      <label for="users_id"><i class="fas fa-user"></i> Username *</label>
      <input type="text" name="users_id" id="users_id" value="<?= set_value('users_id') ?>" required>

      <label for="pword"><i class="fas fa-lock"></i> Password *</label>
      <input type="password" name="pword" id="pword" value="<?= set_value('pword') ?>" required>

      <div class="form-actions">
        <a href="<?= site_url('User/index') ?>" class="btn-cancel">
          <i class="fas fa-arrow-left"></i> Cancel
        </a>
        <button type="submit" class="btn-submit">
          <i class="fas fa-plus-circle"></i> Add User
        </button>
      </div>
    </form>
  </div>

  <script src="<?= base_url('assets/js/bootstrap.js'); ?>"></script>
</body>
</html>
