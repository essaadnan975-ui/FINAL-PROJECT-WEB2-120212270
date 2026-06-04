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
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>user">Users</a></li>
            <li class="breadcrumb-item active">Create</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      
      <?php Helpers::displayFlash(); ?>

      <div class="card card-primary">
        <div class="card-header">
          <h3 class="card-title">New User Form</h3>
        </div>
        <!-- form start -->
        <form action="<?= BASE_URL ?>user/store" method="post">
          <?= CSRF::getTokenField(); ?>
          <div class="card-body">
            
            <div class="form-group">
              <label for="name">Full Name</label>
              <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="form-group">
              <label for="email">Email address</label>
              <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="form-group">
              <label for="password">Password</label>
              <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <div class="form-group">
              <label for="phone">Phone</label>
              <input type="text" class="form-control" id="phone" name="phone">
            </div>
            
            <div class="form-group">
              <label for="role">Role</label>
              <select class="form-control" id="role" name="role" required onchange="toggleDoctorFields(this.value)">
                <option value="patient">Patient</option>
                <option value="doctor">Doctor</option>
                <option value="admin">Admin</option>
              </select>
            </div>

            <div id="doctor_fields" style="display:none; padding:15px; background:#f8f9fa; border:1px solid #ddd; border-radius:5px; margin-bottom:15px;">
                <h5>Doctor Specific Fields</h5>
                <div class="form-group">
                  <label for="specialization_id">Specialization</label>
                  <select class="form-control" id="specialization_id" name="specialization_id">
                    <?php foreach ($specializations as $spec): ?>
                        <option value="<?= $spec['id'] ?>"><?= Helpers::e($spec['name']) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="form-group">
                  <label for="consultation_fee">Consultation Fee ($)</label>
                  <input type="number" step="0.01" class="form-control" id="consultation_fee" name="consultation_fee">
                </div>
                <div class="form-group">
                  <label>Available Days</label>
                  <select multiple class="form-control" name="available_days[]">
                      <option value="Monday">Monday</option>
                      <option value="Tuesday">Tuesday</option>
                      <option value="Wednesday">Wednesday</option>
                      <option value="Thursday">Thursday</option>
                      <option value="Friday">Friday</option>
                      <option value="Saturday">Saturday</option>
                      <option value="Sunday">Sunday</option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="bio">Bio</label>
                  <textarea class="form-control" id="bio" name="bio" rows="3"></textarea>
                </div>
            </div>

            <div class="form-check">
              <input type="checkbox" class="form-check-input" id="is_active" name="is_active" checked>
              <label class="form-check-label" for="is_active">Active Account</label>
            </div>
          </div>
          <!-- /.card-body -->

          <div class="card-footer">
            <button type="submit" class="btn btn-primary">Submit</button>
          </div>
        </form>
      </div>

    </div>
  </section>
</div>

<script>
    function toggleDoctorFields(role) {
        var el = document.getElementById('doctor_fields');
        if (role === 'doctor') {
            el.style.display = 'block';
        } else {
            el.style.display = 'none';
        }
    }
</script>

<?php require_once '../views/partials/footer.php'; ?>
