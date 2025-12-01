<div class="page-wrapper py-5">
  <div class="container">
    
    <!-- Page Header -->
    <div class="page-header mb-5">
      <div class="row align-items-center g-3">
        <div class="col-lg-8 col-md-7">
          <h1 class="page-title mb-2">
            <i class="fas fa-user-tie"></i> Staff Management
          </h1>
          <p class="page-description mb-0">
            Manage all staff members and their information
          </p>
        </div>
        <div class="col-lg-4 col-md-5 text-md-end text-center">
          <a href="<?= site_url('Staff/add') ?>" class="btn-add-new">
            <i class="fas fa-plus-circle"></i> Add New Staff
          </a>
        </div>
      </div>
    </div>

    <!-- Staff List Card -->
    <div class="content-card mb-5">
      <div class="card-header-custom">
        <h4 class="card-title-custom mb-0">
          <i class="fas fa-list"></i> Staff List
        </h4>
        <span class="badge-count"><?= count($Staff) ?> Total</span>
      </div>
      
      <div class="card-body-custom">
        <?php if (!empty($Staff)): ?>
          <div class="table-responsive">
            <table class="table table-striped table-hover align-middle" id="myTable">
              <thead>
                <tr>
                  <th scope="col"><i class="fas fa-user"></i> First Name</th>
                  <th scope="col"><i class="fas fa-user"></i> Last Name</th>
                  <th scope="col"><i class="fas fa-briefcase"></i> Position</th>
                  <th scope="col" class="text-center"><i class="fas fa-cog"></i> Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($Staff as $staff): ?>
                  <tr class="staff-row">
                    <td><?= htmlspecialchars($staff->first_name) ?></td>
                    <td><?= htmlspecialchars($staff->last_name) ?></td>
                    <td><span class="badge-position"><?= htmlspecialchars($staff->position) ?></span></td>
                    <td class="text-center">
                      <div class="action-buttons">
                        <a href="<?= site_url('Staff/view/'.$staff->staff_id) ?>" 
                           class="btn-action btn-view" 
                           title="View Details">
                          <i class="fas fa-eye"></i>
                        </a>
                        <a href="<?= site_url('Staff/update/'.$staff->staff_id) ?>" 
                           class="btn-action btn-edit" 
                           title="Edit">
                          <i class="fas fa-edit"></i>
                        </a>
                        <a href="<?= site_url('Staff/delete/'.$staff->staff_id) ?>" 
                           class="btn-action btn-delete" 
                           title="Delete" 
                           onclick="return confirm('Are you sure you want to delete this staff member?')">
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
              <h5>No Staff Members Found</h5>
              <p>Get started by adding your first staff member to the system</p>
              <a href="<?= site_url('Staff/add') ?>" class="btn-add-first">
                <i class="fas fa-plus-circle"></i> Add Your First Staff Member
              </a>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>

  </div>
</div>