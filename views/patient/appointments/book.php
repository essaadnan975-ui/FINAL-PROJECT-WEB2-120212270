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

      <div class="card card-primary">
        <div class="card-header">
          <h3 class="card-title">Book a New Appointment</h3>
        </div>
        <form action="<?= BASE_URL ?>appointment/store" method="post">
          <?= CSRF::getTokenField(); ?>
          <div class="card-body">
            
            <div class="form-group">
              <label>Select Doctor</label>
              <select name="doctor_id" class="form-control" required>
                  <option value="">-- Choose Doctor --</option>
                  <?php foreach($doctors as $doc): ?>
                      <option value="<?= $doc['id'] ?>">Dr. <?= Helpers::e($doc['name']) ?> (<?= Helpers::e($doc['specialization_name']) ?>) - Fee: $<?= number_format($doc['consultation_fee'], 2) ?></option>
                  <?php endforeach; ?>
              </select>
            </div>
            
            <div class="form-group">
              <label>Date</label>
              <input type="date" name="appt_date" class="form-control" min="<?= date('Y-m-d') ?>" required>
            </div>
            
            <div class="form-group">
              <label>Time Slot</label>
              <select name="appt_time" class="form-control" required>
                  <option value="">-- Choose Time --</option>
                  <option value="09:00:00">09:00 AM</option>
                  <option value="09:30:00">09:30 AM</option>
                  <option value="10:00:00">10:00 AM</option>
                  <option value="10:30:00">10:30 AM</option>
                  <option value="11:00:00">11:00 AM</option>
                  <option value="11:30:00">11:30 AM</option>
                  <option value="13:00:00">01:00 PM</option>
                  <option value="13:30:00">01:30 PM</option>
                  <option value="14:00:00">02:00 PM</option>
                  <option value="14:30:00">02:30 PM</option>
                  <option value="15:00:00">03:00 PM</option>
                  <option value="15:30:00">03:30 PM</option>
                  <option value="16:00:00">04:00 PM</option>
                  <option value="16:30:00">04:30 PM</option>
              </select>
            </div>
            
            <div class="form-group">
              <label>Reason for Visit</label>
              <textarea name="reason" class="form-control" rows="3"></textarea>
            </div>

          </div>
          <div class="card-footer">
            <button type="submit" class="btn btn-primary">Book Appointment</button>
          </div>
        </form>
      </div>

    </div>
  </section>
</div>

<?php require_once '../views/partials/footer.php'; ?>
