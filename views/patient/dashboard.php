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
        <div class="col-lg-4 col-6">
          <div class="small-box bg-info">
            <div class="inner">
              <h3><?= $activeAppointments ?></h3>
              <p>Active Appointments</p>
            </div>
            <div class="icon">
              <i class="fas fa-calendar-check"></i>
            </div>
            <a href="<?= BASE_URL ?>appointment/my" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <div class="col-lg-4 col-6">
          <div class="small-box bg-success">
            <div class="inner">
              <h3><?= $completedAppointments ?></h3>
              <p>Completed Appointments</p>
            </div>
            <div class="icon">
              <i class="fas fa-check-circle"></i>
            </div>
            <a href="<?= BASE_URL ?>appointment/my" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <div class="col-lg-4 col-12">
          <div class="small-box bg-warning">
            <div class="inner">
              <h3><?= $totalPrescriptions ?></h3>
              <p>Total Prescriptions</p>
            </div>
            <div class="icon">
              <i class="fas fa-pills"></i>
            </div>
            <a href="<?= BASE_URL ?>prescription/my" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
      </div>

      <div class="row">
          <div class="col-md-12">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h5 class="m-0">Next Appointment</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($nextAppointment)): ?>
                        <p class="card-text">You have no upcoming confirmed appointments.</p>
                        <a href="<?= BASE_URL ?>appointment/book" class="btn btn-primary">Book Now</a>
                    <?php else: ?>
                        <h6 class="card-title">Dr. <?= Helpers::e($nextAppointment[0]['doctor_name']) ?> (<?= Helpers::e($nextAppointment[0]['specialization_name']) ?>)</h6>
                        <p class="card-text">
                            Date: <?= $nextAppointment[0]['appt_date'] ?><br>
                            Time: <?= $nextAppointment[0]['appt_time'] ?>
                        </p>
                        <a href="<?= BASE_URL ?>appointment/my" class="btn btn-primary">View Details</a>
                    <?php endif; ?>
                </div>
            </div>
          </div>
      </div>

    </div>
  </section>
</div>

<?php require_once '../views/partials/footer.php'; ?>
