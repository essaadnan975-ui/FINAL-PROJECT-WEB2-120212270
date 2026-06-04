  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="<?= BASE_URL ?>dashboard" class="brand-link">
      <i class="fas fa-hospital-symbol ml-3 mr-2"></i>
      <span class="brand-text font-weight-light"><b>Clinic</b>Desk</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          
          <li class="nav-item">
            <a href="<?= BASE_URL ?>dashboard" class="nav-link">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </a>
          </li>

          <?php if (Auth::user()['role'] === 'admin'): ?>
          <li class="nav-header">ADMINISTRATION</li>
          <li class="nav-item">
            <a href="<?= BASE_URL ?>user" class="nav-link">
              <i class="nav-icon fas fa-users"></i>
              <p>Users</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?= BASE_URL ?>specialization" class="nav-link">
              <i class="nav-icon fas fa-stethoscope"></i>
              <p>Specializations</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?= BASE_URL ?>appointment" class="nav-link">
              <i class="nav-icon fas fa-calendar-check"></i>
              <p>All Appointments</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?= BASE_URL ?>report" class="nav-link">
              <i class="nav-icon fas fa-chart-pie"></i>
              <p>Reports</p>
            </a>
          </li>
          <?php endif; ?>

          <?php if (Auth::user()['role'] === 'doctor'): ?>
          <li class="nav-header">DOCTOR MENU</li>
          <li class="nav-item">
            <a href="<?= BASE_URL ?>appointment/schedule" class="nav-link">
              <i class="nav-icon fas fa-calendar-alt"></i>
              <p>My Schedule</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?= BASE_URL ?>prescription" class="nav-link">
              <i class="nav-icon fas fa-file-prescription"></i>
              <p>Prescriptions</p>
            </a>
          </li>
          <?php endif; ?>

          <?php if (Auth::user()['role'] === 'patient'): ?>
          <li class="nav-header">PATIENT MENU</li>
          <li class="nav-item">
            <a href="<?= BASE_URL ?>appointment/book" class="nav-link">
              <i class="nav-icon fas fa-calendar-plus"></i>
              <p>Book Appointment</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?= BASE_URL ?>appointment/my" class="nav-link">
              <i class="nav-icon fas fa-calendar-check"></i>
              <p>My Appointments</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?= BASE_URL ?>prescription/my" class="nav-link">
              <i class="nav-icon fas fa-pills"></i>
              <p>My Prescriptions</p>
            </a>
          </li>
          <?php endif; ?>

        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>
