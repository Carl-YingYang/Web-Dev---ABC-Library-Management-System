<div class="page-wrapper py-5">
  <div class="container">
    
    <?php if($detail): ?>
      
      <!-- Page Header -->
      <div class="page-header mb-5">
        <div class="row align-items-center g-3">
          <div class="col-lg-8 col-md-7">
            <h1 class="page-title mb-2">
              <i class="fas fa-book"></i> Book Details
            </h1>
            <p class="page-description mb-0">
              View complete book information
            </p>
          </div>
        </div>
      </div>

      <!-- Book Details Card -->
      <div class="content-card mb-4">
        <div class="card-header-custom">
          <h4 class="card-title-custom mb-0">
            <i class="fas fa-info-circle"></i> Book Information
          </h4>
          <span class="badge-info">Book ID: <?= htmlspecialchars($detail->book_id) ?></span>
        </div>
        
        <div class="card-body-custom">
          <div class="row g-4">
            
            <!-- Left Column -->
            <div class="col-md-6">
              <!-- Title -->
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-book-open"></i> Title
                </label>
                <div class="detail-value detail-value-highlight">
                  <?= htmlspecialchars($detail->title) ?>
                </div>
              </div>

              <!-- Author -->
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-pen-fancy"></i> Author
                </label>
                <div class="detail-value"><?= htmlspecialchars($detail->author) ?></div>
              </div>

              <!-- Publisher -->
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-building"></i> Publisher
                </label>
                <div class="detail-value"><?= htmlspecialchars($detail->publisher) ?></div>
              </div>

              <!-- Category -->
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-tags"></i> Category
                </label>
                <div class="detail-value">
                  <span class="badge-position"><?= htmlspecialchars($detail->category) ?></span>
                </div>
              </div>
            </div>

            <!-- Right Column -->
            <div class="col-md-6">
              <!-- Total Copies -->
              <?php if (isset($detail->total_copies)): ?>
                <div class="detail-item">
                  <label class="detail-label">
                    <i class="fas fa-boxes"></i> Total Copies
                  </label>
                  <div class="detail-value">
                    <span class="badge-info"><?= htmlspecialchars($detail->total_copies) ?> copies</span>
                  </div>
                </div>
              <?php endif; ?>

              <!-- Available Copies -->
              <?php if (isset($detail->available_copies)): ?>
                <div class="detail-item">
                  <label class="detail-label">
                    <i class="fas fa-check-circle"></i> Available Copies
                  </label>
                  <div class="detail-value">
                    <?php if ($detail->available_copies > 0): ?>
                      <span class="badge-available"><?= htmlspecialchars($detail->available_copies) ?> available</span>
                    <?php else: ?>
                      <span class="badge-borrowed">Out of stock</span>
                    <?php endif; ?>
                  </div>
                </div>
              <?php endif; ?>

              <!-- Date Created -->
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-calendar-plus"></i> Date Created
                </label>
                <div class="detail-value"><?= htmlspecialchars($detail->date_created) ?></div>
              </div>

              <!-- Created By -->
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-user-check"></i> Created By
                </label>
                <div class="detail-value"><?= htmlspecialchars($detail->created_by) ?></div>
              </div>
            </div>

          </div>
        </div>
      </div>

      <!-- Action Buttons -->
      <div class="view-actions">
        <a href="<?= site_url('details/index') ?>" class="btn-back">
          <i class="fas fa-arrow-left"></i> Back to Books List
        </a>
        <div class="view-actions-right">
          <a href="<?= site_url('Details/update/'.$detail->book_id) ?>" class="btn-edit-secondary">
            <i class="fas fa-edit"></i> Edit Book
          </a>
        </div>
      </div>

    <?php else: ?>
      
      <!-- Not Found Message -->
      <div class="empty-state-wrapper">
        <div class="empty-state">
          <i class="fas fa-exclamation-triangle"></i>
          <h5>Book Not Found</h5>
          <p>The requested book details could not be found in the system.</p>
          <a href="<?= site_url('details/index') ?>" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Books List
          </a>
        </div>
      </div>

    <?php endif; ?>

  </div>
</div>