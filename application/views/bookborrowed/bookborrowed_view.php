<div class="page-wrapper py-5">
  <div class="container">
    
    <?php if ($bookborrowed): ?>
      
      <!-- Page Header -->
      <div class="page-header mb-5">
        <div class="row align-items-center g-3">
          <div class="col-lg-8 col-md-7">
            <h1 class="page-title mb-2">
              <i class="fas fa-book-reader"></i> Borrowed Book Details
            </h1>
            <p class="page-description mb-0">
              View complete information about this borrowed record
            </p>
          </div>
        </div>
      </div>

      <!-- Borrow Details Card -->
      <div class="content-card mb-4">
        <div class="card-header-custom">
          <h4 class="card-title-custom mb-0">
            <i class="fas fa-receipt"></i> Loan Information
          </h4>
          <span class="badge-info">Loan ID: <?= htmlspecialchars($bookborrowed->loan_id) ?></span>
        </div>
        
        <div class="card-body-custom">
          <div class="row g-4">
            
            <!-- Left Column -->
            <div class="col-md-6">
              <!-- Book ID -->
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-book"></i> Book ID
                </label>
                <div class="detail-value">
                  <span class="badge-info"><?= htmlspecialchars($bookborrowed->book_id) ?></span>
                </div>
              </div>

              <!-- Member ID -->
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-user"></i> Member ID
                </label>
                <div class="detail-value">
                  <span class="badge-info"><?= htmlspecialchars($bookborrowed->member_id) ?></span>
                </div>
              </div>

              <!-- Staff ID -->
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-user-tie"></i> Staff ID (Processed By)
                </label>
                <div class="detail-value">
                  <span class="badge-info"><?= htmlspecialchars($bookborrowed->staff_id) ?></span>
                </div>
              </div>
            </div>

            <!-- Right Column -->
            <div class="col-md-6">
              <!-- Borrow Date -->
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-calendar-alt"></i> Borrow Date
                </label>
                <div class="detail-value"><?= htmlspecialchars($bookborrowed->borrow_date) ?></div>
              </div>

              <!-- Status -->
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-info-circle"></i> Status
                </label>
                <div class="detail-value">
                  <?php 
                    $status = strtolower($bookborrowed->status);
                    if ($status === 'borrowed'): ?>
                      <span class="badge-borrowed"><?= htmlspecialchars($bookborrowed->status) ?></span>
                    <?php elseif ($status === 'returned'): ?>
                      <span class="badge-available"><?= htmlspecialchars($bookborrowed->status) ?></span>
                    <?php elseif ($status === 'overdue'): ?>
                      <span class="badge-overdue"><?= htmlspecialchars($bookborrowed->status) ?></span>
                    <?php else: ?>
                      <span class="badge-position"><?= htmlspecialchars($bookborrowed->status) ?></span>
                    <?php endif; ?>
                </div>
              </div>

              <!-- Return Date (if exists) -->
              <?php if (isset($bookborrowed->return_date) && !empty($bookborrowed->return_date)): ?>
                <div class="detail-item">
                  <label class="detail-label">
                    <i class="fas fa-calendar-check"></i> Return Date
                  </label>
                  <div class="detail-value"><?= htmlspecialchars($bookborrowed->return_date) ?></div>
                </div>
              <?php endif; ?>
            </div>

          </div>
        </div>
      </div>

      <!-- Action Buttons -->
      <div class="view-actions">
        <a href="<?= site_url('Book_borrowed') ?>" class="btn-back">
          <i class="fas fa-arrow-left"></i> Back to Borrowed Books
        </a>
        <div class="view-actions-right">
          <a href="<?= site_url('Book_borrowed/update/'.$bookborrowed->loan_id) ?>" class="btn-edit-secondary">
            <i class="fas fa-edit"></i> Edit Record
          </a>
        </div>
      </div>

    <?php else: ?>
      
      <!-- Not Found Message -->
      <div class="empty-state-wrapper">
        <div class="empty-state">
          <i class="fas fa-exclamation-triangle"></i>
          <h5>Borrow Record Not Found</h5>
          <p>The requested borrowed book record could not be found in the system.</p>
          <a href="<?= site_url('Book_borrowed') ?>" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Borrowed Books
          </a>
        </div>
      </div>

    <?php endif; ?>

  </div>
</div>