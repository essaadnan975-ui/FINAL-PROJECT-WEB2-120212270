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
      </div>
    </div>
  </div>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      
      <div class="card card-default">
        <div class="card-header">
          <h3 class="card-title">Filter Reports</h3>
        </div>
        <form action="<?= BASE_URL ?>report" method="get">
            <input type="hidden" name="filter" value="1">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Start Date</label>
                            <input type="date" name="start_date" class="form-control" value="<?= $_GET['start_date'] ?? '' ?>">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>End Date</label>
                            <input type="date" name="end_date" class="form-control" value="<?= $_GET['end_date'] ?? '' ?>">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Doctor</label>
                            <select name="doctor_id" class="form-control">
                                <option value="">All Doctors</option>
                                <?php foreach($doctors as $doc): ?>
                                    <option value="<?= $doc['id'] ?>" <?= (isset($_GET['doctor_id']) && $_GET['doctor_id'] == $doc['id']) ? 'selected' : '' ?>><?= Helpers::e($doc['name']) ?> (<?= Helpers::e($doc['specialization_name']) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="">All Statuses</option>
                                <option value="pending" <?= (isset($_GET['status']) && $_GET['status'] == 'pending') ? 'selected' : '' ?>>Pending</option>
                                <option value="confirmed" <?= (isset($_GET['status']) && $_GET['status'] == 'confirmed') ? 'selected' : '' ?>>Confirmed</option>
                                <option value="completed" <?= (isset($_GET['status']) && $_GET['status'] == 'completed') ? 'selected' : '' ?>>Completed</option>
                                <option value="cancelled" <?= (isset($_GET['status']) && $_GET['status'] == 'cancelled') ? 'selected' : '' ?>>Cancelled</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Generate Report</button>
                <?php if (isset($_GET['filter'])): ?>
                    <?php 
                        $queryString = $_SERVER['QUERY_STRING'];
                    ?>
                    <a href="<?= BASE_URL ?>report/exportCsv?<?= $queryString ?>" class="btn btn-success float-right"><i class="fas fa-file-csv"></i> Export CSV</a>
                <?php endif; ?>
            </div>
        </form>
      </div>

      <?php if (isset($_GET['filter'])): ?>
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Report Results</h3>
        </div>
        <div class="card-body">
          <table class="table table-bordered table-striped datatable">
            <thead>
              <tr>
                <th>Patient Name</th>
                <th>Doctor Name</th>
                <th>Specialization</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
                <th>Reason</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($reports as $row): ?>
              <tr>
                <td><?= Helpers::e($row['patient_name']) ?></td>
                <td><?= Helpers::e($row['doctor_name']) ?></td>
                <td><?= Helpers::e($row['specialization_name']) ?></td>
                <td><?= $row['appt_date'] ?></td>
                <td><?= $row['appt_time'] ?></td>
                <td><?= ucfirst($row['status']) ?></td>
                <td><?= Helpers::e($row['reason']) ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
      <?php endif; ?>

    </div>
  </section>
</div>

<?php require_once '../views/partials/footer.php'; ?>
