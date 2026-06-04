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
          <h3 class="card-title">All Appointments List</h3>
        </div>
        <div class="card-body">
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>ID</th>
                <th>Patient</th>
                <th>Doctor</th>
                <th>Specialization</th>
                <th>Date & Time</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
                <?php if (empty($appointments)): ?>
                    <tr><td colspan="7" class="text-center">No appointments found.</td></tr>
                <?php else: ?>
                  <?php foreach ($appointments as $appt): ?>
                  <tr>
                    <td>#<?= $appt['id'] ?></td>
                    <td><?= Helpers::e($appt['patient_name']) ?></td>
                    <td>Dr. <?= Helpers::e($appt['doctor_name']) ?></td>
                    <td><?= Helpers::e($appt['specialization_name']) ?></td>
                    <td><?= $appt['appt_date'] ?> <?= $appt['appt_time'] ?></td>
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
                        <!-- Admin can theoretically update statuses here if needed -->
                        <?php if ($appt['status'] == 'pending'): ?>
                            <form action="<?= BASE_URL ?>appointment/updateStatus/<?= $appt['id'] ?>" method="post" style="display:inline;">
                                <?= CSRF::getTokenField(); ?>
                                <input type="hidden" name="status" value="cancelled">
                                <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Cancel appointment?')">Cancel</button>
                            </form>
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
