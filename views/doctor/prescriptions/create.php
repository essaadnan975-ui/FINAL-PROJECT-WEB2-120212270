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
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>dashboard">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>appointment/schedule">Schedule</a></li>
            <li class="breadcrumb-item active">Prescription</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      
      <?php Helpers::displayFlash(); ?>

      <div class="card card-primary">
        <div class="card-header">
          <h3 class="card-title">Add Prescription for <?= Helpers::e($appointment['patient_name']) ?></h3>
        </div>
        <form action="<?= BASE_URL ?>prescription/store" method="post" enctype="multipart/form-data">
          <?= CSRF::getTokenField(); ?>
          <input type="hidden" name="appointment_id" value="<?= $appointment['id'] ?>">
          <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Date:</strong> <?= $appointment['appt_date'] ?></p>
                    <p><strong>Reason for Visit:</strong> <?= Helpers::e($appointment['reason']) ?></p>
                </div>
            </div>

            <div class="form-group">
              <label>Diagnosis</label>
              <textarea name="diagnosis" class="form-control" rows="2" required></textarea>
            </div>
            
            <div class="form-group">
              <label>Medications</label>
              <textarea name="medications" class="form-control" rows="4" required placeholder="1. Medicine A - 1x/day..."></textarea>
            </div>
            
            <div class="form-group">
              <label>Doctor Notes</label>
              <textarea name="notes" class="form-control" rows="3"></textarea>
            </div>

            <div class="form-group">
                <label>Upload PDF (Optional)</label>
                <div class="input-group">
                  <div class="custom-file">
                    <input type="file" class="custom-file-input" name="pdf_file" accept="application/pdf">
                    <label class="custom-file-label">Choose file</label>
                  </div>
                </div>
                <small class="text-muted">Max size: 3MB. Only PDF format allowed.</small>
            </div>

          </div>
          <div class="card-footer">
            <button type="submit" class="btn btn-primary">Save Prescription</button>
          </div>
        </form>
      </div>

    </div>
  </section>
</div>

<!-- bs-custom-file-input -->
<script src="<?= BASE_URL ?>public/assets/plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>
<script>
$(function () {
  bsCustomFileInput.init();
});
</script>

<?php require_once '../views/partials/footer.php'; ?>
