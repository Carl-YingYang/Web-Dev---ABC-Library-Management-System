<div class="page-wrapper py-5">
  <div class="container">
    
    <!-- Page Header -->
    <div class="page-header mb-5">
      <div class="row align-items-center g-3">
        <div class="col-lg-8 col-md-7">
          <h1 class="page-title mb-2">
            <i class="fas fa-book"></i> Book Details Management
          </h1>
          <p class="page-description mb-0">
            Manage all book information and inventory
          </p>
        </div>
        <div class="col-lg-4 col-md-5 text-md-end text-center">
          <a href="<?= site_url('Details/add') ?>" class="btn-add-new">
            <i class="fas fa-plus-circle"></i> Add New Book
          </a>
        </div>
      </div>
    </div>

    <!-- Book Details List Card -->
    <div class="content-card mb-5">
      <div class="card-header-custom">
        <h4 class="card-title-custom mb-0">
          <i class="fas fa-list"></i> Book Details List
        </h4>
        <span class="badge-count"><?= count($Details) ?> Total</span>
      </div>
      
      <div class="card-body-custom">
        <?php if (!empty($Details)): ?>
          <div class="table-responsive">
            <table class="table table-striped table-hover align-middle" id="myTable">
              <thead>
                <tr>
                  <th scope="col"><i class="fas fa-book-open"></i> Title</th>
                  <th scope="col"><i class="fas fa-pen"></i> Author</th>
                  <th scope="col"><i class="fas fa-tag"></i> Category</th>
                  <th scope="col"><i class="fas fa-boxes"></i> Total Copies</th>
                  <th scope="col"><i class="fas fa-check-circle"></i> Available</th>
                  <th scope="col" class="text-center"><i class="fas fa-cog"></i> Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($Details as $book_details): ?>
                  <tr>
                    <td><strong><?= htmlspecialchars($book_details->title) ?></strong></td>
                    <td><?= htmlspecialchars($book_details->author) ?></td>
                    <td><span class="badge-position"><?= htmlspecialchars($book_details->category) ?></span></td>
                    <td><?= htmlspecialchars($book_details->total_copies) ?></td>
                    <td>
                      <?php if ($book_details->available_copies > 0): ?>
                        <span class="badge-available"><?= htmlspecialchars($book_details->available_copies) ?> Available</span>
                      <?php else: ?>
                        <span class="badge-borrowed">Out of Stock</span>
                      <?php endif; ?>
                    </td>
                    <td class="text-center">
                      <div class="action-buttons">
                        <a href="<?= site_url('Details/view/'.$book_details->book_id) ?>" 
                           class="btn-action btn-view" 
                           title="View Details">
                          <i class="fas fa-eye"></i>
                        </a>
                        <a href="<?= site_url('Details/update/'.$book_details->book_id) ?>" 
                           class="btn-action btn-edit" 
                           title="Edit">
                          <i class="fas fa-edit"></i>
                        </a>
                        <a href="<?= site_url('Details/delete/'.$book_details->book_id) ?>" 
                           class="btn-action btn-delete" 
                           title="Delete" 
                           onclick="return confirm('Are you sure you want to delete this book?')">
                          <i class="fas fa-trash-alt"></i>
                        </a>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <div class="empty-state-wrapper">
            <div class="empty-state">
              <i class="fas fa-inbox"></i>
              <h5>No Books Found</h5>
              <p>Get started by adding your first book to the library catalog</p>
              <a href="<?= site_url('Details/add') ?>" class="btn-add-first">
                <i class="fas fa-plus-circle"></i> Add Your First Book
              </a>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>

  </div>
</div>