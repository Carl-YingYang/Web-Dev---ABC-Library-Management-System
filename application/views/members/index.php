<div class="page-wrapper py-5">
  <div class="container">
    
    <!-- Page Header -->
    <div class="page-header mb-5">
      <div class="row align-items-center g-3">
        <div class="col-lg-8 col-md-7">
          <h1 class="page-title mb-2">
            <i class="fas fa-users"></i> Members Management
          </h1>
          <p class="page-description mb-0">
            Manage all library members and their information
          </p>
        </div>
        <div class="col-lg-4 col-md-5 text-md-end text-center">
          <a href="<?= site_url('Members/add') ?>" class="btn-add-new">
            <i class="fas fa-plus-circle"></i> Add New Member
          </a>
        </div>
      </div>
    </div>

    <!-- Members List Card -->
    <div class="content-card mb-5">
      <div class="card-header-custom">
        <h4 class="card-title-custom mb-0">
          <i class="fas fa-list"></i> Members List
        </h4>
        <span class="badge-count"><?= count($Member) ?> Total</span>
      </div>
      
      <div class="card-body-custom">
        <?php if (!empty($Member)): ?>
          <div class="table-responsive">
            <table class="table table-striped table-hover align-middle" id="myTable">
              <thead>
                <tr>
                  <th scope="col"><i class="fas fa-id-card"></i> Member ID</th>
                  <th scope="col"><i class="fas fa-user"></i> First Name</th>
                  <th scope="col"><i class="fas fa-user"></i> Last Name</th>
                  <th scope="col" class="text-center"><i class="fas fa-cog"></i> Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($Member as $members): ?>
                  <tr class="data-row">
                    <td><?= htmlspecialchars($members->member_id) ?></td>
                    <td><?= htmlspecialchars($members->first_name) ?></td>
                    <td><?= htmlspecialchars($members->last_name) ?></td>
                    <td class="text-center">
                      <div class="action-buttons">
                        <a href="<?= site_url('Members/view/'.$members->member_id) ?>" 
                           class="btn-action btn-view" 
                           title="View Details">
                          <i class="fas fa-eye"></i>
                        </a>
                        <a href="<?= site_url('Members/update/'.$members->member_id) ?>" 
                           class="btn-action btn-edit" 
                           title="Edit">
                          <i class="fas fa-edit"></i>
                        </a>
                        <a href="<?= site_url('Members/delete/'.$members->member_id) ?>" 
                           class="btn-action btn-delete" 
                           title="Delete" 
                           onclick="return confirm('Are you sure you want to delete this member?')">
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
              <h5>No Members Found</h5>
              <p>Get started by adding your first library member to the system</p>
              <a href="<?= site_url('Members/add') ?>" class="btn-add-first">
                <i class="fas fa-plus-circle"></i> Add Your First Member
              </a>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>

  </div>
</div>