<div class="dashboard-container">
  <div class="container">
    
    <!-- Hero Section -->
    <div class="dashboard-hero">
      <h1>Welcome to ABC Library</h1>
      <p>Manage staff, members, and book details easily using our modern library system.</p>
    </div>

    <!-- Quick Links Section -->
    <div class="quick-links-section">
      <h2>Quick Links</h2>
      <ul class="quick-links-grid">
        <!-- Featured card - Staff (bigger) -->
        <li class="quick-link-card">
          <a href="<?= site_url('Staff'); ?>">
            <i class="fas fa-user-tie"></i>
            <span>Staff Management</span>
          </a>
        </li>

        <!-- Members -->
        <li class="quick-link-card">
          <a href="<?= site_url('Members'); ?>">
            <i class="fas fa-users"></i>
            <span>Members</span>
          </a>
        </li>

        <!-- Book Details -->
        <li class="quick-link-card">
          <a href="<?= site_url('Details'); ?>">
            <i class="fas fa-info-circle"></i>
            <span>Book Details</span>
          </a>
        </li>

        <!-- Book Borrowed -->
        <li class="quick-link-card">
          <a href="<?= site_url('Book_borrowed'); ?>">
            <i class="fas fa-book"></i>
            <span>Book Borrowed</span>
          </a>
        </li>
      </ul>
    </div>

  </div>
</div>