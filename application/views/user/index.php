<div class="page-wrapper py-5">
<div class="container">
<div class="page-container">
  <!-- Page Header -->
  <div class="page-header mb-4">
    <div class="header-content">
      <div class="header-left">
        <h1 class="page-title">
          <i class="fas fa-users-cog"></i>
          User Management
        </h1>
        <p class="page-subtitle">Manage system users and credentials</p>
      </div>
      <div class="header-actions">
          <a href="<?= site_url('User/add') ?>" 
            class="btn btn-add-user"
            style="
              background: linear-gradient(135deg, #00d4ff, #00a3cc);
              color: #fff;
              font-weight: 600;
              padding: 0.9rem 1.8rem;
              border-radius: 12px;
              display: inline-flex;
              align-items: center;
              gap: 0.5rem;
              font-size: 1.05rem;
              box-shadow: 0 0 10px rgba(0, 212, 255, 0.4);
              transition: all 0.3s ease;
            "
            onmouseover="this.style.boxShadow='0 0 18px rgba(0, 212, 255, 0.8)'; this.style.transform='translateY(-2px)';"
            onmouseout="this.style.boxShadow='0 0 10px rgba(0, 212, 255, 0.4)'; this.style.transform='translateY(0)';">
            <i class="fas fa-user-plus"></i>
            <span>Add New User</span>
          </a>

          <!-- Login Button -->
          <a href="<?= site_url('Login/index') ?>" 
            class="btn btn-login"
            style="
              background: transparent;
              border: 2px solid #00d4ff;
              color: #00d4ff;
              font-weight: 600;
              padding: 0.9rem 1.8rem;
              border-radius: 12px;
              display: inline-flex;
              align-items: center;
              gap: 0.5rem;
              font-size: 1.05rem;
              margin-left: 1rem;
              transition: all 0.3s ease;
            "
            onmouseover="this.style.background='rgba(0,212,255,0.1)';"
            onmouseout="this.style.background='transparent';">
            <i class="fas fa-sign-in-alt"></i>
            <span>Login</span>
          </a>
      </div>
    </div>
  </div>

  <!-- Content Card -->
  <div class="content-card mt-4">
    <div class="table-container" style="padding: 2rem;">
      <table class="data-table" style="font-size: 1.1rem;">
        <thead>
          <tr>
            <th><i class="fas fa-user"></i> Username</th>
            <th><i class="fas fa-key"></i> Password</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($Users)): ?>
            <?php foreach ($Users as $users): ?>
              <tr>
                <td>
                  <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?= htmlspecialchars($users->users_id) ?></span>
                  </div>
                </td>
                <td>
                  <span class="password-field">
                    <i class="fas fa-lock" style="color: #00d4ff; margin-right: 0.5rem;"></i>
                    <?= htmlspecialchars($users->pword) ?>
                  </span>
                </td>

              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="3" class="no-data">
                <i class="fas fa-inbox"></i>
                <p>No users found</p>
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</div>
