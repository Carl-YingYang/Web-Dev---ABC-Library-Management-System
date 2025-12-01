<div class="page-wrapper py-5">
  <div class="container">
    
    <!-- Page Header -->
    <div class="page-header mb-5">
      <div class="row align-items-center g-3">
        <div class="col-lg-8 col-md-7">
          <h1 class="page-title mb-2">
            <i class="fas fa-user-tie"></i> Staff Details
          </h1>
          <p class="page-description mb-0">
            View complete staff member information
          </p>
        </div>
      </div>
    </div>

    <!-- Staff Details Card -->
    <div class="content-card mb-4">
      <div class="card-header-custom">
        <h4 class="card-title-custom mb-0">
          <i class="fas fa-id-card"></i> Staff Information
        </h4>
        <span class="badge-info">ID: <?= htmlspecialchars($staff->staff_id) ?></span>
      </div>
      
      <div class="card-body-custom">
        <div class="row g-4">
          
          <!-- Left Column -->
          <div class="col-md-6">
            <!-- First Name -->
            <div class="detail-item">
              <label class="detail-label">
                <i class="fas fa-user"></i> First Name
              </label>
              <div class="detail-value"><?= htmlspecialchars($staff->first_name) ?></div>
            </div>

            <!-- Last Name -->
            <div class="detail-item">
              <label class="detail-label">
                <i class="fas fa-user"></i> Last Name
              </label>
              <div class="detail-value"><?= htmlspecialchars($staff->last_name) ?></div>
            </div>

            <!-- Position -->
            <div class="detail-item">
              <label class="detail-label">
                <i class="fas fa-briefcase"></i> Position
              </label>
              <div class="detail-value">
                <span class="badge-position"><?= htmlspecialchars($staff->position) ?></span>
              </div>
            </div>
          </div>

          <!-- Right Column -->
          <div class="col-md-6">
            <!-- Email -->
            <?php if (isset($staff->email) && !empty($staff->email)): ?>
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-envelope"></i> Email Address
                </label>
                <div class="detail-value">
                  <a href="mailto:<?= htmlspecialchars($staff->email) ?>" class="detail-link">
                    <?= htmlspecialchars($staff->email) ?>
                  </a>
                </div>
              </div>
            <?php endif; ?>

            <!-- Address -->
            <?php if (isset($staff->address) && !empty($staff->address)): ?>
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-map-marker-alt"></i> Address
                </label>
                <div class="detail-value"><?= htmlspecialchars($staff->address) ?></div>
              </div>
            <?php endif; ?>

            <!-- Date Created -->
            <?php if (isset($staff->date_created)): ?>
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-calendar-plus"></i> Date Created
                </label>
                <div class="detail-value"><?= htmlspecialchars($staff->date_created) ?></div>
              </div>
            <?php endif; ?>

            <!-- Created By -->
            <?php if (isset($staff->created_by)): ?>
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-user-check"></i> Created By
                </label>
                <div class="detail-value"><?= htmlspecialchars($staff->created_by) ?></div>
              </div>
            <?php endif; ?>
          </div>

        </div>
      </div>
    </div>

    <!-- Action Buttons -->
    <div class="view-actions">
      <a href="<?= site_url('Staff/index') ?>" class="btn-back">
        <i class="fas fa-arrow-left"></i> Back to Staff List
      </a>
      <div class="view-actions-right">
        <a href="<?= site_url('Staff/update/' . $staff->staff_id) ?>" class="btn-edit-secondary">
          <i class="fas fa-edit"></i> Edit Staff
        </a>
      </div>
    </div>

  </div>
</div>