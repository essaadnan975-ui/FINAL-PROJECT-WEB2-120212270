<?php require_once '../views/partials/header.php'; ?>
<?php require_once '../views/partials/navbar.php'; ?>
<?php require_once '../views/partials/sidebar.php'; ?>

<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0"><?= $title ?></h1>
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      
      <?php Helpers::displayFlash(); ?>

      <div class="card">
        <div class="card-header">
          <h3 class="card-title">My Prescriptions List</h3>
        </div>
        <div class="card-body">
          <table class="table table-bordered table-striped datatable">
            <thead>
              <tr>
                <th>Date</th>
                <th>Doctor</th>
                <th>Diagnosis</th>
                <th>Medications</th>
                <th>Notes</th>
                <th>Document</th>
              </tr>
            </thead>
            <tbody>
                <?php if (empty($prescriptions)): ?>
                    <tr><td colspan="6" class="text-center">No prescriptions found.</td></tr>
                <?php else: ?>
                  <?php foreach ($prescriptions as $p): ?>
                  <tr>
                    <td><?= date('Y-m-d', strtotime($p['created_at'])) ?></td>
                    <td>Dr. <?= Helpers::e($p['doctor_name']) ?></td>
                    <td><?= nl2br(Helpers::e($p['diagnosis'])) ?></td>
                    <td><?= nl2br(Helpers::e($p['medications'])) ?></td>
                    <td><?= nl2br(Helpers::e($p['notes'])) ?></td>
                    <td>
                        <?php if ($p['file_path']): ?>
                            <a href="<?= BASE_URL ?>prescription/download/<?= $p['id'] ?>" class="btn btn-success btn-xs" target="_blank"><i class="fas fa-download"></i> PDF</a>
                        <?php else: ?>
                            <span class="text-muted">No File</span>
                        <?php endif; ?>
                    </td>
                  </tr>
                  <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </section>
</div>

<?php require_once '../views/partials/footer.php'; ?>
