<?php
// clinicdesk/controllers/DashboardController.php

class DashboardController extends BaseController {
    public function index() {
        Auth::requireLogin();
        $user = Auth::user();

        if ($user['role'] === 'admin') {
            $this->adminDashboard();
        } elseif ($user['role'] === 'doctor') {
            $this->doctorDashboard();
        } else {
            $this->patientDashboard();
        }
    }

    private function adminDashboard() {
        $userModel = new UserModel();
        $appointmentModel = new AppointmentModel();

        $data = [
            'title' => 'Admin Dashboard',
            'userCounts' => $userModel->countUsersByRole(),
            'appointmentsToday' => $appointmentModel->getTotalAppointments(['today' => true]),
            'latestAppointments' => $appointmentModel->getAppointments(0, 5)
        ];
        $this->view('admin/dashboard', $data);
    }

    private function doctorDashboard() {
        $doctorModel = new DoctorModel();
        $appointmentModel = new AppointmentModel();
        
        $doctor = $doctorModel->getByUserId(Auth::user()['id']);
        
        $data = [
            'title' => 'Doctor Dashboard',
            'appointmentsToday' => $appointmentModel->getTotalAppointments(['doctor_id' => $doctor['id'], 'today' => true]),
            'appointmentCounts' => $appointmentModel->countAppointmentsByStatus($doctor['id']),
            'upcomingAppointments' => $appointmentModel->getAppointments(0, 5, ['doctor_id' => $doctor['id'], 'status' => 'confirmed'])
        ];
        $this->view('doctor/dashboard', $data);
    }

    private function patientDashboard() {
        $appointmentModel = new AppointmentModel();
        $prescriptionModel = new PrescriptionModel();
        
        $data = [
            'title' => 'Patient Dashboard',
            'activeAppointments' => $appointmentModel->getTotalAppointments(['patient_id' => Auth::user()['id'], 'status' => 'confirmed']),
            'completedAppointments' => $appointmentModel->getTotalAppointments(['patient_id' => Auth::user()['id'], 'status' => 'completed']),
            'totalPrescriptions' => $prescriptionModel->countByPatient(Auth::user()['id']),
            'nextAppointment' => $appointmentModel->getAppointments(0, 1, ['patient_id' => Auth::user()['id'], 'status' => 'confirmed', 'date_from' => date('Y-m-d')])
        ];
        $this->view('patient/dashboard', $data);
    }
}
