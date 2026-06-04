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
          <h3 class="card-title">My Schedule</h3>
        </div>
        <div class="card-body">
          <div class="mb-3">
             Filter: 
             <a href="<?= BASE_URL ?>appointment/schedule" class="btn btn-sm <?= !$currentStatus ? 'btn-info' : 'btn-default' ?>">All</a>
             <a href="<?= BASE_URL ?>appointment/schedule?status=pending" class="btn btn-sm <?= $currentStatus == 'pending' ? 'btn-warning' : 'btn-default' ?>">Pending</a>
             <a href="<?= BASE_URL ?>appointment/schedule?status=confirmed" class="btn btn-sm <?= $currentStatus == 'confirmed' ? 'btn-primary' : 'btn-default' ?>">Confirmed</a>
             <a href="<?= BASE_URL ?>appointment/schedule?status=completed" class="btn btn-sm <?= $currentStatus == 'completed' ? 'btn-success' : 'btn-default' ?>">Completed</a>
          </div>

          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>Patient</th>
                <th>Date & Time</th>
                <th>Reason</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
                <?php if (empty($appointments)): ?>
                    <tr><td colspan="5" class="text-center">No appointments found.</td></tr>
                <?php else: ?>
                  <?php foreach ($appointments as $appt): ?>
                  <tr>
                    <td><?= Helpers::e($appt['patient_name']) ?></td>
                    <td><?= $appt['appt_date'] ?> <?= $appt['appt_time'] ?></td>
                    <td><?= Helpers::e($appt['reason']) ?></td>
                    <td>
                        <?php 
                            $badge = 'warning';
                            if ($appt['status'] == 'confirmed') $badge = 'primary';
                            if ($appt['status'] == 'completed') $badge = 'success';
                            if ($appt['status'] == 'cancelled') $badge = 'danger';
                        ?>
                        <span class="badge badge-<?= $badge ?>"><?= ucfirst($appt['status']) ?></span>
                    </td>
                    <td>
                        <?php if ($appt['status'] == 'pending'): ?>
                            <form action="<?= BASE_URL ?>appointment/updateStatus/<?= $appt['id'] ?>" method="post" style="display:inline;">
                                <?= CSRF::getTokenField(); ?>
                                <input type="hidden" name="status" value="confirmed">
                                <button type="submit" class="btn btn-primary btn-xs">Confirm</button>
                            </form>
                            <form action="<?= BASE_URL ?>appointment/updateStatus/<?= $appt['id'] ?>" method="post" style="display:inline;">
                                <?= CSRF::getTokenField(); ?>
                                <input type="hidden" name="status" value="cancelled">
                                <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Cancel appointment?')">Cancel</button>
                            </form>
                        <?php endif; ?>
                        
                        <?php if ($appt['status'] == 'confirmed'): ?>
                            <form action="<?= BASE_URL ?>appointment/updateStatus/<?= $appt['id'] ?>" method="post" style="display:inline;">
                                <?= CSRF::getTokenField(); ?>
                                <input type="hidden" name="status" value="completed">
                                <button type="submit" class="btn btn-success btn-xs" onclick="return confirm('Mark as completed?')">Mark Completed</button>
                            </form>
                        <?php endif; ?>

                        <?php if ($appt['status'] == 'completed'): ?>
                            <?php 
                                $pm = new PrescriptionModel();
                                $hasRx = $pm->getByAppointmentId($appt['id']);
                            ?>
                            <?php if (!$hasRx): ?>
                                <a href="<?= BASE_URL ?>prescription/create/<?= $appt['id'] ?>" class="btn btn-info btn-xs"><i class="fas fa-file-medical"></i> Add Rx</a>
                            <?php else: ?>
                                <span class="badge badge-secondary">Rx Added</span>
                            <?php endif; ?>
                        <?php endif; ?>
                    </td>
                  </tr>
                  <?php endforeach; ?>
              <?php endif; ?>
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
