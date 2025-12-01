<!-- ========== NAVBAR ========== -->
<nav class="navbar navbar-expand-lg navbar-library">
  <div class="container">
    <a class="navbar-brand" href="<?= site_url('dashboard'); ?>">
      <i class="fas fa-book-reader"></i>ABC Library
    </a>

    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ml-auto">
        <li class="nav-item">
          <a class="nav-link <?= ($this->uri->segment(1) == 'Staff') ? 'active' : ''; ?>" href="<?= site_url('Staff'); ?>">
            <i class="fas fa-user-tie"></i> Staff
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($this->uri->segment(1) == 'Members') ? 'active' : ''; ?>" href="<?= site_url('Members'); ?>">
            <i class="fas fa-users"></i> Members
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($this->uri->segment(1) == 'Book_borrowed') ? 'active' : ''; ?>" href="<?= site_url('Book_borrowed'); ?>">
            <i class="fas fa-book"></i> Book Borrowed
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($this->uri->segment(1) == 'Details') ? 'active' : ''; ?>" href="<?= site_url('Details'); ?>">
            <i class="fas fa-info-circle"></i> Book Details
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>
 
<!-- ========== USER HEADER BAR ========== -->
<?php
  if($this->session->userdata('usr_info'))
  {
    $user = $this->session->userdata('usr_info');
?>
    <div class="user-header-bar">
      <div class="container-fluid">
        <div class="row align-items-center">
          <div class="col-12 text-right">
            <span class="welcome-text">Welcome back,</span>
            
            <div class="user-dropdown-wrapper">
              <button type="button" class="user-dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-user-circle"></i>
                <span class="username"><?= $user->users_id; ?></span>
                <i class="fas fa-chevron-down dropdown-icon"></i>
              </button>
              
              <div class="dropdown-menu dropdown-menu-right user-dropdown-menu">
                <div class="dropdown-header-custom">
                  <i class="fas fa-user-circle"></i>
                  <div class="dropdown-user-info">
                    <p class="dropdown-username"><?= $user->users_id; ?></p>
                    <p class="dropdown-role">Administrator</p>
                  </div>
                </div>
                
                <div class="dropdown-divider"></div>
                
                <div class="dropdown-divider"></div>
                
                <a class="dropdown-item dropdown-item-custom logout-item" href="<?= site_url('login/logout'); ?>">
                  <i class="fas fa-sign-out-alt"></i>
                  <span>Logout</span>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
<?php } ?>