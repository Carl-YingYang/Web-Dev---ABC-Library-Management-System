<div class="page-wrapper py-5">
  <div class="container">
    
    <!-- Page Header -->
    <div class="page-header mb-5">
      <div class="row align-items-center">
        <div class="col-12">
          <h1 class="page-title mb-2">
            <i class="fas fa-book-medical"></i> Add New Book
          </h1>
          <p class="page-description mb-0">
            Enter details for a new book
          </p>
        </div>
      </div>
    </div>

    <!-- Form Card -->
    <div class="content-card mb-5">
      <div class="card-header-custom">
        <h4 class="card-title-custom mb-0">
          <i class="fas fa-book-open"></i> Book Information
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
        <form action="<?= site_url('Details/add') ?>" method="post">
          
          <div class="row">
            
            <!-- Title -->
            <div class="col-md-12 mb-4">
              <div class="form-group">
                <label for="title" class="form-label">
                  <i class="fas fa-heading"></i> Title <span class="text-danger">*</span>
                </label>
                <input 
                  type="text" 
                  class="form-control" 
                  name="title" 
                  id="title" 
                  placeholder="Enter book title"
                  value="<?= set_value('title') ?>" 
                  required>
              </div>
            </div>

            <!-- Author -->
            <div class="col-md-6 mb-4">
              <div class="form-group">
                <label for="author" class="form-label">
                  <i class="fas fa-pen"></i> Author
                </label>
                <input 
                  type="text" 
                  class="form-control" 
                  name="author" 
                  id="author" 
                  placeholder="Enter author name"
                  value="<?= set_value('author') ?>">
              </div>
            </div>

            <!-- Publisher -->
            <div class="col-md-6 mb-4">
              <div class="form-group">
                <label for="publisher" class="form-label">
                  <i class="fas fa-building"></i> Publisher
                </label>
                <input 
                  type="text" 
                  class="form-control" 
                  name="publisher" 
                  id="publisher" 
                  placeholder="Enter publisher name"
                  value="<?= set_value('publisher') ?>">
              </div>
            </div>

            <!-- Category -->
            <div class="col-md-12 mb-4">
              <div class="form-group">
                <label for="category" class="form-label">
                  <i class="fas fa-tag"></i> Category
                </label>
                <input 
                  type="text" 
                  class="form-control" 
                  name="category" 
                  id="category" 
                  placeholder="Enter book category (e.g., Fiction, Science, History)"
                  value="<?= set_value('category') ?>">
              </div>
            </div>

            <!-- Total Copies -->
            <div class="col-md-6 mb-4">
              <div class="form-group">
                <label for="total_copies" class="form-label">
                  <i class="fas fa-boxes"></i> Total Copies
                </label>
                <input 
                  type="number" 
                  class="form-control" 
                  name="total_copies" 
                  id="total_copies" 
                  placeholder="0"
                  min="0"
                  value="<?= set_value('total_copies') ?>">
              </div>
            </div>

            <!-- Available Copies -->
            <div class="col-md-6 mb-4">
              <div class="form-group">
                <label for="available_copies" class="form-label">
                  <i class="fas fa-check-circle"></i> Available Copies
                </label>
                <input 
                  type="number" 
                  class="form-control" 
                  name="available_copies" 
                  id="available_copies" 
                  placeholder="0"
                  min="0"
                  value="<?= set_value('available_copies') ?>">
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
              <i class="fas fa-plus-circle"></i> Add Book
            </button>
            <a href="<?= site_url('details/index') ?>" class="btn btn-secondary btn-lg">
              <i class="fas fa-times"></i> Cancel
            </a>
          </div>

        </form>

      </div>
    </div>

  </div>
</div>