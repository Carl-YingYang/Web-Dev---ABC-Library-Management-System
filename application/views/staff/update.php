<div class="page-wrapper">
  <div class="page-container">
    <!-- Page Header -->
    <div class="page-header">
      <div class="header-content">
        <div class="header-left">
          <h1 class="page-title">
            <i class="fas fa-user-tie"></i> Update Staff Information
          </h1>
          <p class="page-description">Modify staff member details</p>
        </div>
        <div class="header-right">
          <a href="<?= site_url('Staff/index') ?>" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Staff
          </a>
        </div>
      </div>
    </div>

    <!-- Validation Errors -->
    <?php if(validation_errors()): ?>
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
      <form action="<?= site_url('Staff/update/'.$staffs->staff_id) ?>" method="post" class="update-form" style="padding: 2rem;">
        
        <!-- Staff ID (Read-only) -->
        <div class="form-row">
          <div class="form-col">
            <div class="form-group-custom">
              <label for="staff_id" class="form-label">
                <i class="fas fa-id-card"></i> Staff ID
              </label>
              <input type="text" id="staff_id" class="form-control-custom" value="<?= $staffs->staff_id ?>" readonly>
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
              <input type="text" name="first_name" id="first_name" class="form-control-custom" value="<?= $staffs->first_name ?>" required>
            </div>
          </div>
          <div class="form-col">
            <div class="form-group-custom">
              <label for="last_name" class="form-label">
                <i class="fas fa-user"></i> Last Name
                <span class="required-indicator">*</span>
              </label>
              <input type="text" name="last_name" id="last_name" class="form-control-custom" value="<?= $staffs->last_name ?>" required>
            </div>
          </div>
        </div>

        <!-- Position & Email -->
        <div class="form-row">
          <div class="form-col">
            <div class="form-group-custom">
              <label for="position" class="form-label">
                <i class="fas fa-briefcase"></i> Position
                <span class="required-indicator">*</span>
              </label>
              <input type="text" name="position" id="position" class="form-control-custom" value="<?= $staffs->position ?>" required>
            </div>
          </div>
          <div class="form-col">
            <div class="form-group-custom">
              <label for="email" class="form-label">
                <i class="fas fa-envelope"></i> Email Address
              </label>
              <input type="email" name="email" id="email" class="form-control-custom" value="<?= $staffs->email ?>">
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
              <input type="text" name="updated_by" id="updated_by" class="form-control-custom" value="<?= $staffs->updated_by ?>">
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
            <i class="fas fa-save"></i> Update Staff
          </button>
          <a href="<?= site_url('Staff/index') ?>" class="btn-cancel">
            <i class="fas fa-times"></i> Cancel
          </a>
        </div>
      </form>
    </div>
  </div>
</div>