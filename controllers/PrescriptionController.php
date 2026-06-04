<?php
// clinicdesk/controllers/PrescriptionController.php

class PrescriptionController extends BaseController {
    private $prescriptionModel;
    private $appointmentModel;
    private $doctorModel;

    public function __construct() {
        Auth::requireLogin();
        $this->prescriptionModel = new PrescriptionModel();
        $this->appointmentModel = new AppointmentModel();
        $this->doctorModel = new DoctorModel();
    }

    public function create($appointment_id) {
        Auth::requireRole('doctor');
        
        $appt = $this->appointmentModel->getById($appointment_id);
        $doctor = $this->doctorModel->getByUserId(Auth::user()['id']);
        
        if (!$appt || $appt['doctor_id'] != $doctor['id']) {
            Helpers::setFlash('danger', 'Unauthorized access.');
            Helpers::redirect('appointment/schedule');
        }
        
        if ($appt['status'] !== 'completed') {
            Helpers::setFlash('danger', 'Can only prescribe for completed appointments.');
            Helpers::redirect('appointment/schedule');
        }
        
        if ($this->prescriptionModel->getByAppointmentId($appointment_id)) {
            Helpers::setFlash('warning', 'Prescription already exists for this appointment.');
            Helpers::redirect('appointment/schedule');
        }

        $data = [
            'title' => 'Create Prescription',
            'appointment' => $appt
        ];
        
        $this->view('doctor/prescriptions/create', $data);
    }

    public function store() {
        Auth::requireRole('doctor');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validateToken($_POST['csrf_token'])) {
                Helpers::setFlash('danger', 'Invalid CSRF token.');
                Helpers::redirect('appointment/schedule');
            }
            
            $appointment_id = $_POST['appointment_id'];
            $diagnosis = filter_input(INPUT_POST, 'diagnosis', FILTER_SANITIZE_STRING);
            $medications = filter_input(INPUT_POST, 'medications', FILTER_SANITIZE_STRING);
            $notes = filter_input(INPUT_POST, 'notes', FILTER_SANITIZE_STRING);
            
            $appt = $this->appointmentModel->getById($appointment_id);
            $doctor = $this->doctorModel->getByUserId(Auth::user()['id']);
            
            if (!$appt || $appt['doctor_id'] != $doctor['id']) {
                Helpers::setFlash('danger', 'Unauthorized access.');
                Helpers::redirect('appointment/schedule');
            }
            
            $file_path = null;
            if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] === UPLOAD_ERR_OK) {
                $fileTmp = $_FILES['pdf_file']['tmp_name'];
                $fileName = $_FILES['pdf_file']['name'];
                $fileSize = $_FILES['pdf_file']['size'];
                
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime = finfo_file($finfo, $fileTmp);
                finfo_close($finfo);
                
                if ($mime !== 'application/pdf') {
                    Helpers::setFlash('danger', 'Only PDF files are allowed.');
                    Helpers::redirect('prescription/create/' . $appointment_id);
                }
                
                if ($fileSize > 3 * 1024 * 1024) {
                    Helpers::setFlash('danger', 'File size exceeds 3MB limit.');
                    Helpers::redirect('prescription/create/' . $appointment_id);
                }
                
                $uploadDir = '../public/uploads/prescriptions/';
                $newFileName = uniqid('rx_') . '.pdf';
                $destination = $uploadDir . $newFileName;
                
                if (move_uploaded_file($fileTmp, $destination)) {
                    $file_path = $newFileName;
                }
            }

            if ($this->prescriptionModel->create($appointment_id, $diagnosis, $medications, $notes, $file_path)) {
                Helpers::setFlash('success', 'Prescription created.');
                Helpers::redirect('appointment/schedule');
            } else {
                Helpers::setFlash('danger', 'Failed to create prescription.');
                Helpers::redirect('prescription/create/' . $appointment_id);
            }
        }
    }

    public function my() {
        Auth::requireRole('patient');
        
        $appointmentModel = new AppointmentModel();
        // Since we don't have a direct getPrescriptions method by patient with pagination, 
        // we'll join it. Let's create a custom query here for simplicity, or add it to model.
        // To be fast, let's just use the DB directly here or add a quick method.
        // Let's add it directly to DB connection just for this view.
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT p.*, d.name as doctor_name, a.appt_date FROM prescriptions p 
                              JOIN appointments a ON p.appointment_id = a.id 
                              JOIN doctors doc ON a.doctor_id = doc.id
                              JOIN users d ON doc.user_id = d.id
                              WHERE a.patient_id = ? ORDER BY p.created_at DESC");
        $patient_id = Auth::user()['id'];
        $stmt->bind_param("i", $patient_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $prescriptions = [];
        while ($row = $result->fetch_assoc()) {
            $prescriptions[] = $row;
        }

        $data = [
            'title' => 'My Prescriptions',
            'prescriptions' => $prescriptions
        ];
        
        $this->view('patient/prescriptions/index', $data);
    }

    public function download($id) {
        $prescription = $this->prescriptionModel->getById($id);
        
        if (!$prescription || !$prescription['file_path']) {
            Helpers::setFlash('danger', 'File not found.');
            Helpers::redirect('dashboard');
        }
        
        $user = Auth::user();
        
        // Ownership check
        if ($user['role'] === 'patient' && $prescription['patient_id'] != $user['id']) {
            die('Unauthorized');
        }
        
        if ($user['role'] === 'doctor') {
            $doctor = $this->doctorModel->getByUserId($user['id']);
            if ($prescription['doctor_id'] != $doctor['id']) {
                die('Unauthorized');
            }
        }
        
        $file = '../public/uploads/prescriptions/' . $prescription['file_path'];
        
        if (file_exists($file)) {
            header('Content-Description: File Transfer');
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="'.basename($file).'"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($file));
            readfile($file);
            exit;
        } else {
            die('File does not exist on server.');
        }
    }
}
