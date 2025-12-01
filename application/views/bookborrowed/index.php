<div class="page-wrapper py-5">
  <div class="container">
    
    <!-- Page Header -->
    <div class="page-header mb-5">
      <div class="row align-items-center g-3">
        <div class="col-lg-8 col-md-7">
          <h1 class="page-title mb-2">
            <i class="fas fa-book-reader"></i> Book Borrow Status
          </h1>
          <p class="page-description mb-0">
            Track all borrowed books and their details
          </p>
        </div>
        <div class="col-lg-4 col-md-5 text-md-end text-center">
          <a href="<?= site_url('Book_borrowed/add') ?>" class="btn-add-new">
            <i class="fas fa-plus-circle"></i> Add New Borrow
          </a>
        </div>
      </div>
    </div>

    <!-- Borrowed Books List Card -->
    <div class="content-card mb-5">
      <div class="card-header-custom">
        <h4 class="card-title-custom mb-0">
          <i class="fas fa-list"></i> Borrowed Books
        </h4>
        <span class="badge-count"><?= count($bookborrowed) ?> Total</span>
      </div>
      
      <div class="card-body-custom">
        <?php if (!empty($bookborrowed)): ?>
          <div class="table-responsive">
            <table class="table table-striped table-hover align-middle" id="myTable">
              <thead>
                <tr>
                  <th scope="col"><i class="fas fa-book"></i> Book ID</th>
                  <th scope="col"><i class="fas fa-user-tie"></i> Staff ID</th>
                  <th scope="col"><i class="fas fa-calendar-alt"></i> Borrow Date</th>
                  <th scope="col" class="text-center"><i class="fas fa-cog"></i> Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($bookborrowed as $books_borrowed): ?>
                  <tr>
                    <td><?= htmlspecialchars($books_borrowed->book_id) ?></td>
                    <td><?= htmlspecialchars($books_borrowed->staff_id) ?></td>
                    <td>
                      <span class="badge-position">
                        <i class="fas fa-clock"></i> <?= date('M d, Y', strtotime($books_borrowed->borrow_date)) ?>
                      </span>
                    </td>
                    <td class="text-center">
                      <div class="action-buttons">
                        <a href="<?= site_url('Book_borrowed/view/'.$books_borrowed->loan_id) ?>" 
                           class="btn-action btn-view" 
                           title="View Details">
                          <i class="fas fa-eye"></i>
                        </a>
                        <a href="<?= site_url('Book_borrowed/update/'.$books_borrowed->loan_id) ?>" 
                           class="btn-action btn-edit" 
                           title="Edit">
                          <i class="fas fa-edit"></i>
                        </a>
                        <a href="<?= site_url('Book_borrowed/delete/'.$books_borrowed->loan_id) ?>" 
                           class="btn-action btn-delete" 
                           title="Delete" 
                           onclick="return confirm('Are you sure you want to delete this borrow record?')">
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
              <h5>No Borrowed Books Found</h5>
              <p>No books are currently borrowed from the library</p>
              <a href="<?= site_url('Book_borrowed/add') ?>" class="btn-add-first">
                <i class="fas fa-plus-circle"></i> Add New Borrow Record
              </a>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>

  </div>
</div>