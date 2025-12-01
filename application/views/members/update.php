<div class="page-wrapper">
  <div class="page-container">
    <!-- Page Header -->
    <div class="page-header">
      <div class="header-content">
        <div class="header-left">
          <h1 class="page-title">
            <i class="fas fa-user-edit"></i> Update Member Information
          </h1>
          <p class="page-description">Modify member details</p>
        </div>
        <div class="header-right">
          <a href="<?= site_url('members/index') ?>" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Members
          </a>
        </div>
      </div>
    </div>

    <!-- Validation Errors -->
    <?php if (validation_errors()): ?>
      <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle"></i>
        <div class="alert-content">
          <?= validation_errors(); ?>
        </div>
      </div>
    <?php endif; ?>

    <!-- Content Card -->
    <div class="content-card">
      <!-- Update Form -->
      <form action="<?= site_url('Members/update/'.$members->member_id) ?>" method="post" class="update-form" style="padding: 2rem;">
        
        <!-- Member ID (Read-only) -->
        <div class="form-row">
          <div class="form-col">
            <div class="form-group-custom">
              <label for="member_id" class="form-label">
                <i class="fas fa-id-card"></i> Member ID
              </label>
              <input type="text" id="member_id" class="form-control-custom" value="<?= $members->member_id ?>" readonly>
            </div>
          </div>
        </div>

        <!-- First Name & Last Name -->
        <div class="form-row">
          <div class="form-col">
            <div class="form-group-custom">
              <label for="first_name" class="form-label">
                <i class="fas fa-user"></i> First Name
                <span class="required-indicator">*</span>
              </label>
              <input type="text" name="first_name" id="first_name" class="form-control-custom" value="<?= $members->first_name ?>" required>
            </div>
          </div>
          <div class="form-col">
            <div class="form-group-custom">
              <label for="last_name" class="form-label">
                <i class="fas fa-user"></i> Last Name
                <span class="required-indicator">*</span>
              </label>
              <input type="text" name="last_name" id="last_name" class="form-control-custom" value="<?= $members->last_name ?>" required>
            </div>
          </div>
        </div>

        <!-- Email & Phone Number -->
        <div class="form-row">
          <div class="form-col">
            <div class="form-group-custom">
              <label for="email" class="form-label">
                <i class="fas fa-envelope"></i> Email Address
              </label>
              <input type="email" name="email" id="email" class="form-control-custom" value="<?= $members->email ?>">
            </div>
          </div>
          <div class="form-col">
            <div class="form-group-custom">
              <label for="phone_number" class="form-label">
                <i class="fas fa-phone"></i> Phone Number
              </label>
              <input type="text" name="phone_number" id="phone_number" class="form-control-custom" value="<?= $members->phone_number ?>">
            </div>
          </div>
        </div>

        <!-- Address -->
        <div class="form-row">
          <div class="form-col-full">
            <div class="form-group-custom">
              <label for="address" class="form-label">
                <i class="fas fa-map-marker-alt"></i> Address
              </label>
              <input type="text" name="address" id="address" class="form-control-custom" value="<?= $members->address ?>">
            </div>
          </div>
        </div>

        <!-- Updated By & Date Updated -->
        <div class="form-row">
          <div class="form-col">
            <div class="form-group-custom">
              <label for="updated_by" class="form-label">
                <i class="fas fa-user-check"></i> Updated By
              </label>
              <input type="text" name="updated_by" id="updated_by" class="form-control-custom" value="<?= isset($members->updated_by) ? $members->updated_by : '' ?>">
            </div>
          </div>
          <div class="form-col">
            <div class="form-group-custom">
              <label for="date_updated" class="form-label">
                <i class="fas fa-calendar-alt"></i> Date Updated
              </label>
              <input type="text" name="date_updated" id="date_updated" class="form-control-custom" value="<?= date('Y-m-d') ?>" readonly>
            </div>
          </div>
        </div>

        <!-- Form Actions -->
        <div class="form-actions">
          <button type="submit" class="btn-submit">
            <i class="fas fa-save"></i> Update Member
          </button>
          <a href="<?= site_url('members/index') ?>" class="btn-cancel">
            <i class="fas fa-times"></i> Cancel
          </a>
        </div>
      </form>
    </div>
  </div>
</div>