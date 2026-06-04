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
            <li class="breadcrumb-item active">Dashboard</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <!-- Small boxes (Stat box) -->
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
            <a href="<?= BASE_URL ?>appointment?today=1" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <div class="col-lg-3 col-6">
          <div class="small-box bg-success">
            <div class="inner">
              <h3><?= $userCounts['patient'] ?? 0 ?></h3>
              <p>Total Patients</p>
            </div>
            <div class="icon">
              <i class="fas fa-user-injured"></i>
            </div>
            <a href="<?= BASE_URL ?>user?role=patient" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <div class="col-lg-3 col-6">
          <div class="small-box bg-warning">
            <div class="inner">
              <h3><?= $userCounts['doctor'] ?? 0 ?></h3>
              <p>Total Doctors</p>
            </div>
            <div class="icon">
              <i class="fas fa-user-md"></i>
            </div>
            <a href="<?= BASE_URL ?>user?role=doctor" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <div class="col-lg-3 col-6">
          <div class="small-box bg-danger">
            <div class="inner">
              <h3><?= $userCounts['admin'] ?? 0 ?></h3>
              <p>Administrators</p>
            </div>
            <div class="icon">
              <i class="fas fa-user-shield"></i>
            </div>
            <a href="<?= BASE_URL ?>user?role=admin" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
      </div>
      <!-- /.row -->
      
      <div class="row">
        <div class="col-md-12">
            <div class="card">
              <div class="card-header border-transparent">
                <h3 class="card-title">Latest Appointments</h3>
              </div>
              <div class="card-body p-0">
                <div class="table-responsive">
                  <table class="table m-0">
                    <thead>
                    <tr>
                      <th>ID</th>
                      <th>Patient</th>
                      <th>Doctor</th>
                      <th>Status</th>
                      <th>Date / Time</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($latestAppointments)): ?>
                        <tr><td colspan="5" class="text-center">No appointments found.</td></tr>
                    <?php else: ?>
                        <?php foreach($latestAppointments as $appt): ?>
                        <tr>
                          <td><a href="<?= BASE_URL ?>appointment/view/<?= $appt['id'] ?>">#<?= $appt['id'] ?></a></td>
                          <td><?= Helpers::e($appt['patient_name']) ?></td>
                          <td><?= Helpers::e($appt['doctor_name']) ?> (<?= Helpers::e($appt['specialization_name']) ?>)</td>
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
                            <?= $appt['appt_date'] ?> <?= $appt['appt_time'] ?>
                          </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="card-footer clearfix">
                <a href="<?= BASE_URL ?>appointment" class="btn btn-sm btn-secondary float-right">View All Appointments</a>
              </div>
            </div>
        </div>
      </div>
    </div>
  </section>
</div>

<?php require_once '../views/partials/footer.php'; ?>
