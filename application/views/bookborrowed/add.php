<div class="page-wrapper py-5">
  <div class="container">
    
    <!-- Page Header -->
    <div class="page-header mb-5">
      <div class="row align-items-center">
        <div class="col-12">
          <h1 class="page-title mb-2">
            <i class="fas fa-book-reader"></i> Add New Borrowed Book
          </h1>
          <p class="page-description mb-0">
            Fill out the form below to record a new borrowed book
          </p>
        </div>
      </div>
    </div>

    <!-- Form Card -->
    <div class="content-card mb-5">
      <div class="card-header-custom">
        <h4 class="card-title-custom mb-0">
          <i class="fas fa-file-alt"></i> Borrow Information
        </h4>
      </div>
      
      <div class="card-body-custom">
        
        <!-- Validation Errors -->
        <?php if (validation_errors()): ?>
          <div class="alert alert-danger mb-4">
            <i class="fas fa-exclamation-triangle"></i>
            <div>
              <?= validation_errors(); ?>
            </div>
          </div>
        <?php endif; ?>

        <!-- Form -->
        <form action="<?= site_url('Book_borrowed/add') ?>" method="post">
          
          <div class="row">
            
            <!-- Book ID -->
            <div class="col-md-6 mb-4">
              <div class="form-group">
                <label for="book_id" class="form-label">
                  <i class="fas fa-book"></i> Book ID <span class="text-danger">*</span>
                </label>
                <input 
                  type="text" 
                  class="form-control" 
                  name="book_id" 
                  id="book_id" 
                  placeholder="Enter book ID"
                  value="<?= set_value('book_id') ?>" 
                  required>
              </div>
            </div>

            <!-- Member ID -->
            <div class="col-md-6 mb-4">
              <div class="form-group">
                <label for="member_id" class="form-label">
                  <i class="fas fa-user"></i> Member ID <span class="text-danger">*</span>
                </label>
                <input 
                  type="text" 
                  class="form-control" 
                  name="member_id" 
                  id="member_id" 
                  placeholder="Enter member ID"
                  value="<?= set_value('member_id') ?>" 
                  required>
              </div>
            </div>

            <!-- Staff ID -->
            <div class="col-md-6 mb-4">
              <div class="form-group">
                <label for="staff_id" class="form-label">
                  <i class="fas fa-user-tie"></i> Staff ID <span class="text-danger">*</span>
                </label>
                <input 
                  type="text" 
                  class="form-control" 
                  name="staff_id" 
                  id="staff_id" 
                  placeholder="Enter staff ID"
                  value="<?= set_value('staff_id') ?>" 
                  required>
              </div>
            </div>

            <!-- Borrow Date -->
            <div class="col-md-6 mb-4">
              <div class="form-group">
                <label for="borrow_date" class="form-label">
                  <i class="fas fa-calendar-alt"></i> Borrow Date <span class="text-danger">*</span>
                </label>
                <input 
                  type="date" 
                  class="form-control" 
                  name="borrow_date" 
                  id="borrow_date" 
                  value="<?= set_value('borrow_date') ?>" 
                  required>
              </div>
            </div>

            <!-- Status -->
            <div class="col-md-12 mb-4">
              <div class="form-group">
                <label for="status" class="form-label">
                  <i class="fas fa-info-circle"></i> Book Status <span class="text-danger">*</span>
                </label>
                <select 
                  class="form-control" 
                  name="status" 
                  id="status" 
                  required>
                  <option value="">-- Select Status --</option>
                  <option value="Borrowed" <?= set_select('status','Borrowed') ?>>Borrowed</option>
                  <option value="Overdue" <?= set_select('status','Overdue') ?>>Overdue</option>
                  <option value="Returned" <?= set_select('status','Returned') ?>>Returned</option>
                </select>
              </div>
            </div>

          </div>

          <!-- Form Actions -->
          <div class="form-actions mt-4">
            <button type="submit" class="btn btn-primary btn-lg">
              <i class="fas fa-plus-circle"></i> Add Borrow Record
            </button>
            <a href="<?= site_url('Book_borrowed') ?>" class="btn btn-secondary btn-lg">
              <i class="fas fa-times"></i> Cancel
            </a>
          </div>

        </form>

      </div>
    </div>

  </div>
</div>