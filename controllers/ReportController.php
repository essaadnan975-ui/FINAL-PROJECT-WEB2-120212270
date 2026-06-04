<?php
// clinicdesk/controllers/ReportController.php

class ReportController extends BaseController {
    public function __construct() {
        Auth::requireRole('admin');
    }

    public function index() {
        $doctorModel = new DoctorModel();
        
        $data = [
            'title' => 'Reports',
            'doctors' => $doctorModel->getAllActiveDoctors(),
            'reports' => []
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['filter'])) {
            $appointmentModel = new AppointmentModel();
            
            $filters = [
                'doctor_id' => $_GET['doctor_id'] ?? null,
                'status' => $_GET['status'] ?? null,
                'date_from' => $_GET['start_date'] ?? null,
                'date_to' => $_GET['end_date'] ?? null,
            ];
            
            // Get all without limits for reports
            // Using a huge limit just to get all records, typically you wouldn't paginate a full report or use export directly
            $data['reports'] = $appointmentModel->getAppointments(0, 10000, $filters);
        }

        $this->view('admin/reports/index', $data);
    }
    
    public function exportCsv() {
        if (!isset($_GET['filter'])) {
            Helpers::redirect('report');
        }

        $appointmentModel = new AppointmentModel();
            
        $filters = [
            'doctor_id' => $_GET['doctor_id'] ?? null,
            'status' => $_GET['status'] ?? null,
            'date_from' => $_GET['start_date'] ?? null,
            'date_to' => $_GET['end_date'] ?? null,
        ];
        
        $reports = $appointmentModel->getAppointments(0, 10000, $filters);

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="appointments_report_' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, ['Patient Name', 'Doctor Name', 'Specialization', 'Date', 'Time', 'Status', 'Reason']);

        foreach ($reports as $row) {
            fputcsv($output, [
                $row['patient_name'],
                $row['doctor_name'],
                $row['specialization_name'],
                $row['appt_date'],
                $row['appt_time'],
                ucfirst($row['status']),
                $row['reason']
            ]);
        }
        fclose($output);
        exit;
    }
}
