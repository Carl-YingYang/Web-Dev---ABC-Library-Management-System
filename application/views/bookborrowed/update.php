<div class="page-wrapper">
  <div class="page-container">
    
    <!-- Page Header -->
    <div class="page-header">
      <div class="header-content">
        <div class="header-left">
          <h1 class="page-title">
            <i class="fas fa-edit"></i> Update Borrowed Book
          </h1>
          <p class="page-description">
            Modify details of the borrowed record
          </p>
        </div>
        <div class="header-right">
          <a href="<?= site_url('Book_borrowed') ?>" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to List
          </a>
        </div>
      </div>
    </div>

    <!-- Validation Errors Alert -->
    <?php if (validation_errors()): ?>
      <div class="alert alert-danger">
        <i class="fas fa-exclamation-triangle"></i>
        <div class="alert-content">
          <?= validation_errors(); ?>
        </div>
      </div>
    <?php endif; ?>

    <!-- Record Not Found -->
    <?php if (!$bookborrowed): ?>
      <div class="content-card">
        <div class="card-body-custom">
          <div class="empty-state">
            <i class="fas fa-exclamation-circle"></i>
            <h5>Record Not Found!</h5>
            <p>The borrowed book record you're looking for doesn't exist.</p>
            <a href="<?= site_url('Book_borrowed') ?>" class="btn-add-first">
              <i class="fas fa-arrow-left"></i> Return to Borrowed Books List
            </a>
          </div>
        </div>
      </div>
    <?php else: ?>

      <!-- Update Form Card -->
      <div class="content-card">
        <div class="card-header-custom">
          <h4 class="card-title-custom">
            <i class="fas fa-book"></i> Loan Information
          </h4>
          <span class="badge-count">Loan ID: <?= $bookborrowed->loan_id ?></span>
        </div>
        
        <div class="card-body-custom">
          <form action="<?= site_url('Book_borrowed/update/'.$bookborrowed->loan_id) ?>" method="post" class="update-form">
            
            <div class="form-row">
              
              <!-- Book ID -->
              <div class="form-col">
                <div class="form-group-custom">
                  <label for="book_id" class="form-label">
                    <i class="fas fa-book"></i> Book ID
                    <span class="required-indicator">*</span>
                  </label>
                  <input 
                    type="text" 
                    class="form-control-custom" 
                    id="book_id" 
                    name="book_id" 
                    value="<?= htmlspecialchars($bookborrowed->book_id) ?>" 
                    placeholder="Enter Book ID"
                    required>
                </div>
              </div>

              <!-- Member ID -->
              <div class="form-col">
                <div class="form-group-custom">
                  <label for="member_id" class="form-label">
                    <i class="fas fa-user"></i> Member ID
                    <span class="required-indicator">*</span>
                  </label>
                  <input 
                    type="text" 
                    class="form-control-custom" 
                    id="member_id" 
                    name="member_id" 
                    value="<?= htmlspecialchars($bookborrowed->member_id) ?>" 
                    placeholder="Enter Member ID"
                    required>
                </div>
              </div>

            </div>

            <div class="form-row">

              <!-- Staff ID -->
              <div class="form-col">
                <div class="form-group-custom">
                  <label for="staff_id" class="form-label">
                    <i class="fas fa-user-tie"></i> Staff ID
                    <span class="required-indicator">*</span>
                  </label>
                  <input 
                    type="text" 
                    class="form-control-custom" 
                    id="staff_id" 
                    name="staff_id" 
                    value="<?= htmlspecialchars($bookborrowed->staff_id) ?>" 
                    placeholder="Enter Staff ID"
                    required>
                </div>
              </div>

              <!-- Borrow Date -->
              <div class="form-col">
                <div class="form-group-custom">
                  <label for="borrow_date" class="form-label">
                    <i class="fas fa-calendar-alt"></i> Borrow Date
                    <span class="required-indicator">*</span>
                  </label>
                  <input 
                    type="date" 
                    class="form-control-custom" 
                    id="borrow_date" 
                    name="borrow_date" 
                    value="<?= $bookborrowed->borrow_date ? htmlspecialchars($bookborrowed->borrow_date) : date('Y-m-d') ?>" 
                    required>
                </div>
              </div>

            </div>

            <div class="form-row">

              <!-- Status -->
              <div class="form-col-full">
                <div class="form-group-custom">
                  <label for="status" class="form-label">
                    <i class="fas fa-info-circle"></i> Status
                    <span class="required-indicator">*</span>
                  </label>
                  <select class="form-control-custom" id="status" name="status" required>
                    <option value="" disabled>Select Status</option>
                    <option value="Borrowed" <?= ($bookborrowed->status == 'Borrowed') ? 'selected' : '' ?>>Borrowed</option>
                    <option value="Returned" <?= ($bookborrowed->status == 'Returned') ? 'selected' : '' ?>>Returned</option>
                    <option value="Overdue" <?= ($bookborrowed->status == 'Overdue') ? 'selected' : '' ?>>Overdue</option>
                  </select>
                </div>
              </div>

            </div>

            <!-- Form Actions -->
            <div class="form-actions">
              <button type="submit" class="btn-submit">
                <i class="fas fa-save"></i> Update Borrow Record
              </button>
              <a href="<?= site_url('Book_borrowed') ?>" class="btn-cancel">
                <i class="fas fa-times"></i> Cancel
              </a>
            </div>

          </form>
        </div>
      </div>

    <?php endif; ?>

  </div>
</div>