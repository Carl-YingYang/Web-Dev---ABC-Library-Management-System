<div class="page-wrapper py-5">
  <div class="container">
    
    <?php if ($member): ?>
      
      <!-- Page Header -->
      <div class="page-header mb-5">
        <div class="row align-items-center g-3">
          <div class="col-lg-8 col-md-7">
            <h1 class="page-title mb-2">
              <i class="fas fa-user"></i> Member Details
            </h1>
            <p class="page-description mb-0">
              View complete member information
            </p>
          </div>
        </div>
      </div>

      <!-- Member Details Card -->
      <div class="content-card mb-4">
        <div class="card-header-custom">
          <h4 class="card-title-custom mb-0">
            <i class="fas fa-id-card"></i> Member Information
          </h4>
          <span class="badge-info">ID: <?= htmlspecialchars($member->member_id) ?></span>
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
                <div class="detail-value"><?= htmlspecialchars($member->first_name) ?></div>
              </div>

              <!-- Last Name -->
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-user"></i> Last Name
                </label>
                <div class="detail-value"><?= htmlspecialchars($member->last_name) ?></div>
              </div>

              <!-- Email -->
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-envelope"></i> Email Address
                </label>
                <div class="detail-value">
                  <?php if (!empty($member->email)): ?>
                    <a href="mailto:<?= htmlspecialchars($member->email) ?>" class="detail-link">
                      <?= htmlspecialchars($member->email) ?>
                    </a>
                  <?php else: ?>
                    <span class="text-muted">N/A</span>
                  <?php endif; ?>
                </div>
              </div>

              <!-- Phone Number -->
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-phone"></i> Phone Number
                </label>
                <div class="detail-value">
                  <?php if (!empty($member->phone_number)): ?>
                    <a href="tel:<?= htmlspecialchars($member->phone_number) ?>" class="detail-link">
                      <?= htmlspecialchars($member->phone_number) ?>
                    </a>
                  <?php else: ?>
                    <span class="text-muted">N/A</span>
                  <?php endif; ?>
                </div>
              </div>
            </div>

            <!-- Right Column -->
            <div class="col-md-6">
              <!-- Address -->
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-map-marker-alt"></i> Address
                </label>
                <div class="detail-value">
                  <?= !empty($member->address) ? htmlspecialchars($member->address) : '<span class="text-muted">N/A</span>' ?>
                </div>
              </div>

              <!-- Date Created -->
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-calendar-plus"></i> Date Created
                </label>
                <div class="detail-value"><?= htmlspecialchars($member->date_created) ?></div>
              </div>

              <!-- Created By -->
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-user-check"></i> Created By
                </label>
                <div class="detail-value"><?= htmlspecialchars($member->created_by) ?></div>
              </div>
            </div>

          </div>
        </div>
      </div>

      <!-- Action Buttons -->
      <div class="view-actions">
        <a href="<?= site_url('Members/index') ?>" class="btn-back">
          <i class="fas fa-arrow-left"></i> Back to Members List
        </a>
        <div class="view-actions-right">
          <a href="<?= site_url('Members/update/' . $member->member_id) ?>" class="btn-edit-secondary">
            <i class="fas fa-edit"></i> Edit Member
          </a>
        </div>
      </div>

    <?php else: ?>
      
      <!-- Not Found Message -->
      <div class="empty-state-wrapper">
        <div class="empty-state">
          <i class="fas fa-exclamation-triangle"></i>
          <h5>Member Not Found</h5>
          <p>The requested member could not be found in the system.</p>
          <a href="<?= site_url('Members/index') ?>" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Members List
          </a>
        </div>
      </div>

    <?php endif; ?>

  </div>
</div>