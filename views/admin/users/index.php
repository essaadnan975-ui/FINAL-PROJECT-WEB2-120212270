<?php require_once '../views/partials/header.php'; ?>
<?php require_once '../views/partials/navbar.php'; ?>
<?php require_once '../views/partials/sidebar.php'; ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0"><?= $title ?></h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>dashboard">Home</a></li>
            <li class="breadcrumb-item active">Users</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      
      <?php Helpers::displayFlash(); ?>

      <div class="card">
        <div class="card-header">
          <h3 class="card-title">User List</h3>
          <div class="card-tools">
            <a href="<?= BASE_URL ?>user/create" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Create User</a>
          </div>
        </div>
        <div class="card-body">
          <div class="mb-3">
             Filter by role: 
             <a href="<?= BASE_URL ?>user" class="btn btn-sm <?= !$currentRole ? 'btn-info' : 'btn-default' ?>">All</a>
             <a href="<?= BASE_URL ?>user?role=admin" class="btn btn-sm <?= $currentRole == 'admin' ? 'btn-info' : 'btn-default' ?>">Admin</a>
             <a href="<?= BASE_URL ?>user?role=doctor" class="btn btn-sm <?= $currentRole == 'doctor' ? 'btn-info' : 'btn-default' ?>">Doctor</a>
             <a href="<?= BASE_URL ?>user?role=patient" class="btn btn-sm <?= $currentRole == 'patient' ? 'btn-info' : 'btn-default' ?>">Patient</a>
          </div>
          
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Phone</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($users as $user): ?>
              <tr>
                <td><?= Helpers::e($user['name']) ?></td>
                <td><?= Helpers::e($user['email']) ?></td>
                <td><span class="badge badge-<?= $user['role'] == 'admin' ? 'danger' : ($user['role'] == 'doctor' ? 'primary' : 'success') ?>"><?= ucfirst($user['role']) ?></span></td>
                <td><?= Helpers::e($user['phone']) ?></td>
                <td>
                  <?php if ($user['is_active']): ?>
                    <span class="badge badge-success">Active</span>
                  <?php else: ?>
                    <span class="badge badge-danger">Inactive</span>
                  <?php endif; ?>
                </td>
                <td>
                  <a href="<?= BASE_URL ?>user/toggleActive/<?= $user['id'] ?>" class="btn btn-xs <?= $user['is_active'] ? 'btn-warning' : 'btn-success' ?>" title="<?= $user['is_active'] ? 'Deactivate' : 'Activate' ?>">
                    <i class="fas <?= $user['is_active'] ? 'fa-ban' : 'fa-check' ?>"></i>
                  </a>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <div class="card-footer clearfix">
            <?= $links ?>
        </div>
      </div>

    </div>
  </section>
</div>

<?php require_once '../views/partials/footer.php'; ?>
