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
      <div class="row">
        <div class="col-lg-3 col-6">
          <div class="small-box bg-info">
            <div class="inner">
              <h3><?= $appointmentsToday ?></h3>
              <p>Appointments Today</p>
            </div>
            <div class="icon">
              <i class="fas fa-calendar-day"></i>
            </div>
            <a href="<?= BASE_URL ?>appointment/schedule?today=1" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <div class="col-lg-3 col-6">
          <div class="small-box bg-warning">
            <div class="inner">
              <h3><?= $appointmentCounts['pending'] ?? 0 ?></h3>
              <p>Pending</p>
            </div>
            <div class="icon">
              <i class="fas fa-clock"></i>
            </div>
            <a href="<?= BASE_URL ?>appointment/schedule?status=pending" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <div class="col-lg-3 col-6">
          <div class="small-box bg-primary">
            <div class="inner">
              <h3><?= $appointmentCounts['confirmed'] ?? 0 ?></h3>
              <p>Confirmed</p>
            </div>
            <div class="icon">
              <i class="fas fa-calendar-check"></i>
            </div>
            <a href="<?= BASE_URL ?>appointment/schedule?status=confirmed" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <div class="col-lg-3 col-6">
          <div class="small-box bg-success">
            <div class="inner">
              <h3><?= $appointmentCounts['completed'] ?? 0 ?></h3>
              <p>Completed</p>
            </div>
            <div class="icon">
              <i class="fas fa-check-double"></i>
            </div>
            <a href="<?= BASE_URL ?>appointment/schedule?status=completed" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
      </div>

      <div class="row">
          <div class="col-md-12">
            <div class="card card-primary card-outline">
                <div class="card-header border-transparent">
                  <h3 class="card-title">Upcoming Confirmed Appointments</h3>
                </div>
                <div class="card-body p-0">
                  <div class="table-responsive">
                    <table class="table m-0">
                      <thead>
                      <tr>
                        <th>Date / Time</th>
                        <th>Patient</th>
                        <th>Reason</th>
                        <th>Action</th>
                      </tr>
                      </thead>
                      <tbody>
                      <?php if (empty($upcomingAppointments)): ?>
                          <tr><td colspan="4" class="text-center">No upcoming appointments.</td></tr>
                      <?php else: ?>
                          <?php foreach($upcomingAppointments as $appt): ?>
                          <tr>
                            <td><?= $appt['appt_date'] ?> <?= $appt['appt_time'] ?></td>
                            <td><?= Helpers::e($appt['patient_name']) ?></td>
                            <td><?= Helpers::e($appt['reason']) ?></td>
                            <td>
                              <a href="<?= BASE_URL ?>appointment/schedule" class="btn btn-sm btn-info">View Schedule</a>
                            </td>
                          </tr>
                          <?php endforeach; ?>
                      <?php endif; ?>
                      </tbody>
                    </table>
                  </div>
                </div>
            </div>
          </div>
      </div>

    </div>
  </section>
</div>

<?php require_once '../views/partials/footer.php'; ?>
