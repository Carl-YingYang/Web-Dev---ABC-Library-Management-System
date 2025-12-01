<div class="page-wrapper py-5">
  <div class="container">
    
    <!-- Page Header -->
    <div class="page-header mb-5">
      <div class="row align-items-center">
        <div class="col-12">
          <h1 class="page-title mb-2">
            <i class="fas fa-user-plus"></i> Add New Staff
          </h1>
          <p class="page-description mb-0">
            Enter details for a new staff member
          </p>
        </div>
      </div>
    </div>

    <!-- Form Card -->
    <div class="content-card mb-5">
      <div class="card-header-custom">
        <h4 class="card-title-custom mb-0">
          <i class="fas fa-id-card"></i> Staff Information
        </h4>
      </div>
      
      <div class="card-body-custom">
        
        <!-- Validation Errors -->
        <?php if(validation_errors()): ?>
          <div class="alert alert-danger mb-4">
            <i class="fas fa-exclamation-triangle"></i>
            <div>
              <?= validation_errors(); ?>
            </div>
          </div>
        <?php endif; ?>

        <!-- Form -->
        <form action="<?= site_url('Staff/add') ?>" method="post">
          
          <div class="row">
            
            <!-- First Name -->
            <div class="col-md-6 mb-4">
              <div class="form-group">
                <label for="first_name" class="form-label">
                  <i class="fas fa-user"></i> First Name <span class="text-danger">*</span>
                </label>
                <input 
                  type="text" 
                  class="form-control" 
                  name="first_name" 
                  id="first_name" 
                  placeholder="Enter first name"
                  value="<?= set_value('first_name') ?>" 
                  required>
              </div>
            </div>

            <!-- Last Name -->
            <div class="col-md-6 mb-4">
              <div class="form-group">
                <label for="last_name" class="form-label">
                  <i class="fas fa-user"></i> Last Name <span class="text-danger">*</span>
                </label>
                <input 
                  type="text" 
                  class="form-control" 
                  name="last_name" 
                  id="last_name" 
                  placeholder="Enter last name"
                  value="<?= set_value('last_name') ?>" 
                  required>
              </div>
            </div>

            <!-- Position -->
            <div class="col-md-6 mb-4">
              <div class="form-group">
                <label for="position" class="form-label">
                  <i class="fas fa-briefcase"></i> Position <span class="text-danger">*</span>
                </label>
                <input 
                  type="text" 
                  class="form-control" 
                  name="position" 
                  id="position" 
                  placeholder="Enter position"
                  value="<?= set_value('position') ?>" 
                  required>
              </div>
            </div>

            <!-- Email -->
            <div class="col-md-6 mb-4">
              <div class="form-group">
                <label for="email" class="form-label">
                  <i class="fas fa-envelope"></i> Email
                </label>
                <input 
                  type="email" 
                  class="form-control" 
                  name="email" 
                  id="email" 
                  placeholder="Enter email address"
                  value="<?= set_value('email') ?>">
              </div>
            </div>

            <!-- Address -->
            <div class="col-md-12 mb-4">
              <div class="form-group">
                <label for="address" class="form-label">
                  <i class="fas fa-map-marker-alt"></i> Address
                </label>
                <input 
                  type="text" 
                  class="form-control" 
                  name="address" 
                  id="address" 
                  placeholder="Enter address"
                  value="<?= set_value('address') ?>">
              </div>
            </div>

            <!-- Date Created -->
            <div class="col-md-6 mb-4">
              <div class="form-group">
                <label for="date_created" class="form-label">
                  <i class="fas fa-calendar-alt"></i> Date Created
                </label>
                <input 
                  type="date" 
                  class="form-control" 
                  name="date_created" 
                  id="date_created" 
                  value="<?= set_value('date_created') ?>">
              </div>
            </div>

            <!-- Created By -->
            <div class="col-md-6 mb-4">
              <div class="form-group">
                <label for="created_by" class="form-label">
                  <i class="fas fa-user-check"></i> Created By
                </label>
                <input 
                  type="text" 
                  class="form-control" 
                  name="created_by" 
                  id="created_by" 
                  placeholder="Enter creator name"
                  value="<?= set_value('created_by') ?>">
              </div>
            </div>

          </div>

          <!-- Form Actions -->
          <div class="form-actions mt-4">
            <button type="submit" class="btn btn-primary btn-lg">
              <i class="fas fa-plus-circle"></i> Add Staff Member
            </button>
            <a href="<?= site_url('Staff/index') ?>" class="btn btn-secondary btn-lg">
              <i class="fas fa-times"></i> Cancel
            </a>
          </div>

        </form>

      </div>
    </div>

  </div>
</div>