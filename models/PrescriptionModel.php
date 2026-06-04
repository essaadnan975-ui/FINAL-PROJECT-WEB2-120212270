<?php
// clinicdesk/models/PrescriptionModel.php

class PrescriptionModel extends Model {
    public function create($appointment_id, $diagnosis, $medications, $notes, $file_path = null) {
        $stmt = $this->db->prepare("INSERT INTO prescriptions (appointment_id, diagnosis, medications, notes, file_path) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $appointment_id, $diagnosis, $medications, $notes, $file_path);
        try {
            return $stmt->execute();
        } catch (\mysqli_sql_exception $e) {
            return false;
        }
    }

    public function getByAppointmentId($appointment_id) {
        $stmt = $this->db->prepare("SELECT * FROM prescriptions WHERE appointment_id = ?");
        $stmt->bind_param("i", $appointment_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT p.*, a.patient_id, a.doctor_id FROM prescriptions p JOIN appointments a ON p.appointment_id = a.id WHERE p.id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    public function countByPatient($patient_id) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM prescriptions p JOIN appointments a ON p.appointment_id = a.id WHERE a.patient_id = ?");
        $stmt->bind_param("i", $patient_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['total'];
    }
}
