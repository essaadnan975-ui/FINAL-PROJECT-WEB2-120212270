<?php
// clinicdesk/controllers/AppointmentController.php

class AppointmentController extends BaseController {
    private $appointmentModel;
    private $doctorModel;

    public function __construct() {
        Auth::requireLogin();
        $this->appointmentModel = new AppointmentModel();
        $this->doctorModel = new DoctorModel();
    }

    public function index() {
        // Admin or all view
        Auth::requireRole('admin');
        
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 20;
        
        $filters = [];
        if (isset($_GET['today'])) {
            $filters['today'] = true;
        }

        $total = $this->appointmentModel->getTotalAppointments($filters);
        $paginator = new Paginator($total, $limit, $page);
        
        $appointments = $this->appointmentModel->getAppointments($paginator->getOffset(), $limit, $filters);

        $data = [
            'title' => 'All Appointments',
            'appointments' => $appointments,
            'links' => $paginator->createLinks(7)
        ];

        $this->view('admin/appointments/index', $data);
    }

    public function book() {
        Auth::requireRole('patient');
        
        $data = [
            'title' => 'Book Appointment',
            'doctors' => $this->doctorModel->getAllActiveDoctors()
        ];
        
        $this->view('patient/appointments/book', $data);
    }

    public function store() {
        Auth::requireRole('patient');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validateToken($_POST['csrf_token'])) {
                Helpers::setFlash('danger', 'Invalid CSRF token.');
                Helpers::redirect('appointment/book');
            }

            $doctor_id = $_POST['doctor_id'];
            $appt_date = $_POST['appt_date'];
            $appt_time = $_POST['appt_time'];
            $reason = filter_input(INPUT_POST, 'reason', FILTER_SANITIZE_STRING);

            if ($appt_date < date('Y-m-d')) {
                Helpers::setFlash('danger', 'Cannot book an appointment in the past.');
                Helpers::redirect('appointment/book');
            }
            
            // Note: Should validate if doctor is available on this day of week, but keeping it simple as requested

            $patient_id = Auth::user()['id'];

            if ($this->appointmentModel->createAppointment($patient_id, $doctor_id, $appt_date, $appt_time, $reason)) {
                Helpers::setFlash('success', 'Appointment booked successfully!');
                Helpers::redirect('appointment/my');
            } else {
                Helpers::setFlash('danger', 'Failed to book appointment. This time slot might already be taken.');
                Helpers::redirect('appointment/book');
            }
        }
    }

    public function my() {
        Auth::requireRole('patient');
        
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 10;
        $filters = ['patient_id' => Auth::user()['id']];

        $total = $this->appointmentModel->getTotalAppointments($filters);
        $paginator = new Paginator($total, $limit, $page);
        
        $appointments = $this->appointmentModel->getAppointments($paginator->getOffset(), $limit, $filters);

        $data = [
            'title' => 'My Appointments',
            'appointments' => $appointments,
            'links' => $paginator->createLinks(7)
        ];

        $this->view('patient/appointments/index', $data);
    }

    public function schedule() {
        Auth::requireRole('doctor');
        
        $doctor = $this->doctorModel->getByUserId(Auth::user()['id']);
        
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 15;
        $filters = ['doctor_id' => $doctor['id']];
        
        if (isset($_GET['status'])) {
            $filters['status'] = $_GET['status'];
        }

        $total = $this->appointmentModel->getTotalAppointments($filters);
        $paginator = new Paginator($total, $limit, $page);
        
        $appointments = $this->appointmentModel->getAppointments($paginator->getOffset(), $limit, $filters);

        $data = [
            'title' => 'My Schedule',
            'appointments' => $appointments,
            'links' => $paginator->createLinks(7),
            'currentStatus' => $_GET['status'] ?? null
        ];

        $this->view('doctor/appointments/index', $data);
    }

    public function updateStatus($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validateToken($_POST['csrf_token'])) {
                Helpers::setFlash('danger', 'Invalid CSRF token.');
                Helpers::redirect('dashboard');
            }
            
            $status = $_POST['status'];
            $appt = $this->appointmentModel->getById($id);
            
            if (!$appt) {
                Helpers::setFlash('danger', 'Appointment not found.');
                Helpers::redirect('dashboard');
            }
            
            $userRole = Auth::user()['role'];
            
            // Permissions check
            if ($userRole === 'patient') {
                if ($appt['patient_id'] != Auth::user()['id'] || $status !== 'cancelled' || $appt['status'] !== 'pending') {
                    Helpers::setFlash('danger', 'Unauthorized action.');
                    Helpers::redirect('appointment/my');
                }
                $this->appointmentModel->updateStatus($id, 'cancelled');
                Helpers::setFlash('success', 'Appointment cancelled.');
                Helpers::redirect('appointment/my');
            } 
            
            if ($userRole === 'doctor') {
                $doctor = $this->doctorModel->getByUserId(Auth::user()['id']);
                if ($appt['doctor_id'] != $doctor['id']) {
                    Helpers::setFlash('danger', 'Unauthorized action.');
                    Helpers::redirect('appointment/schedule');
                }
                $notes = filter_input(INPUT_POST, 'doctor_notes', FILTER_SANITIZE_STRING) ?: null;
                $this->appointmentModel->updateStatus($id, $status, $notes);
                Helpers::setFlash('success', 'Appointment status updated to ' . $status . '.');
                Helpers::redirect('appointment/schedule');
            }
            
            if ($userRole === 'admin') {
                $this->appointmentModel->updateStatus($id, $status);
                Helpers::setFlash('success', 'Appointment status updated.');
                Helpers::redirect('appointment');
            }
        }
    }
}
