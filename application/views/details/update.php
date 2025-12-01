<div class="page-wrapper">
  <div class="page-container">
    <!-- Page Header -->
    <div class="page-header">
      <div class="header-content">
        <div class="header-left">
          <h1 class="page-title">
            <i class="fas fa-book"></i> Update Book Information
          </h1>
          <p class="page-description">Modify book details and availability</p>
        </div>
        <div class="header-right">
          <a href="<?= site_url('details/index') ?>" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Books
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
      <?php if(!$details): ?>
        <!-- Empty State -->
        <div class="empty-state">
          <i class="fas fa-book-open"></i>
          <h5>Book Not Found</h5>
          <p>The book details you're looking for could not be found.</p>
          <a href="<?= site_url('details/index') ?>" class="btn-add-first">
            <i class="fas fa-list"></i> Back to Books
          </a>
        </div>

      <?php else: ?>
        <!-- Update Form -->
        <form action="<?= site_url('Details/update/'.$details->book_id) ?>" method="post" class="update-form" style="padding: 2rem;">
          
          <!-- Book ID (Read-only) -->
          <div class="form-row">
            <div class="form-col">
              <div class="form-group-custom">
                <label for="book_id" class="form-label">
                  <i class="fas fa-barcode"></i> Book ID
                </label>
                <input type="text" id="book_id" class="form-control-custom" value="<?= $details->book_id ?>" readonly>
              </div>
            </div>
          </div>

          <!-- Title & Author -->
          <div class="form-row">
            <div class="form-col">
              <div class="form-group-custom">
                <label for="title" class="form-label">
                  <i class="fas fa-heading"></i> Title
                  <span class="required-indicator">*</span>
                </label>
                <input type="text" name="title" id="title" class="form-control-custom" value="<?= $details->title ?>" required>
              </div>
            </div>
            <div class="form-col">
              <div class="form-group-custom">
                <label for="author" class="form-label">
                  <i class="fas fa-user-edit"></i> Author
                </label>
                <input type="text" name="author" id="author" class="form-control-custom" value="<?= $details->author ?>">
              </div>
            </div>
          </div>

          <!-- Publisher & Category -->
          <div class="form-row">
            <div class="form-col">
              <div class="form-group-custom">
                <label for="publisher" class="form-label">
                  <i class="fas fa-building"></i> Publisher
                </label>
                <input type="text" name="publisher" id="publisher" class="form-control-custom" value="<?= $details->publisher ?>">
              </div>
            </div>
            <div class="form-col">
              <div class="form-group-custom">
                <label for="category" class="form-label">
                  <i class="fas fa-tag"></i> Category
                </label>
                <input type="text" name="category" id="category" class="form-control-custom" value="<?= $details->category ?>">
              </div>
            </div>
          </div>

          <!-- Total Copies & Available Copies -->
          <div class="form-row">
            <div class="form-col">
              <div class="form-group-custom">
                <label for="total_copies" class="form-label">
                  <i class="fas fa-boxes"></i> Total Copies
                </label>
                <input type="number" name="total_copies" id="total_copies" class="form-control-custom" value="<?= $details->total_copies ?>" min="0">
              </div>
            </div>
            <div class="form-col">
              <div class="form-group-custom">
                <label for="available_copies" class="form-label">
                  <i class="fas fa-check-circle"></i> Available Copies
                </label>
                <input type="number" name="available_copies" id="available_copies" class="form-control-custom" value="<?= $details->available_copies ?>" min="0">
              </div>
            </div>
          </div>

          <!-- Form Actions -->
          <div class="form-actions">
            <button type="submit" class="btn-submit">
              <i class="fas fa-save"></i> Update Book
            </button>
            <a href="<?= site_url('details/index') ?>" class="btn-cancel">
              <i class="fas fa-times"></i> Cancel
            </a>
          </div>
        </form>
      <?php endif; ?>
    </div>
  </div>
</div>