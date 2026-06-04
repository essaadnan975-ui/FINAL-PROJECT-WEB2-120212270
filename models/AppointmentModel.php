<?php
// clinicdesk/models/AppointmentModel.php

class AppointmentModel extends Model {
    
    public function createAppointment($patient_id, $doctor_id, $appt_date, $appt_time, $reason) {
        $stmt = $this->db->prepare("INSERT INTO appointments (patient_id, doctor_id, appt_date, appt_time, reason, status) VALUES (?, ?, ?, ?, ?, 'pending')");
        $stmt->bind_param("iisss", $patient_id, $doctor_id, $appt_date, $appt_time, $reason);
        try {
            return $stmt->execute();
        } catch (\mysqli_sql_exception $e) {
            // Probably duplicate entry constraint violated
            return false;
        }
    }

    public function updateStatus($id, $status, $doctor_notes = null) {
        if ($doctor_notes !== null) {
            $stmt = $this->db->prepare("UPDATE appointments SET status = ?, doctor_notes = ? WHERE id = ?");
            $stmt->bind_param("ssi", $status, $doctor_notes, $id);
        } else {
            $stmt = $this->db->prepare("UPDATE appointments SET status = ? WHERE id = ?");
            $stmt->bind_param("si", $status, $id);
        }
        return $stmt->execute();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT a.*, p.name as patient_name, p.email as patient_email, d.user_id as doctor_user_id, u.name as doctor_name 
                                    FROM appointments a 
                                    JOIN users p ON a.patient_id = p.id 
                                    JOIN doctors d ON a.doctor_id = d.id 
                                    JOIN users u ON d.user_id = u.id
                                    WHERE a.id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function getAppointments($offset, $limit, $filters = []) {
        $sql = "SELECT a.*, p.name as patient_name, u.name as doctor_name, s.name as specialization_name 
                FROM appointments a 
                JOIN users p ON a.patient_id = p.id 
                JOIN doctors d ON a.doctor_id = d.id 
                JOIN users u ON d.user_id = u.id
                JOIN specializations s ON d.specialization_id = s.id 
                WHERE 1=1";
        
        $params = [];
        $types = "";

        if (isset($filters['doctor_id']) && $filters['doctor_id']) {
            $sql .= " AND a.doctor_id = ?";
            $params[] = $filters['doctor_id'];
            $types .= "i";
        }

        if (isset($filters['patient_id']) && $filters['patient_id']) {
            $sql .= " AND a.patient_id = ?";
            $params[] = $filters['patient_id'];
            $types .= "i";
        }

        if (isset($filters['status']) && $filters['status']) {
            $sql .= " AND a.status = ?";
            $params[] = $filters['status'];
            $types .= "s";
        }
        
        if (isset($filters['date_from']) && $filters['date_from']) {
            $sql .= " AND a.appt_date >= ?";
            $params[] = $filters['date_from'];
            $types .= "s";
        }
        
        if (isset($filters['date_to']) && $filters['date_to']) {
            $sql .= " AND a.appt_date <= ?";
            $params[] = $filters['date_to'];
            $types .= "s";
        }
        
        if (isset($filters['today']) && $filters['today']) {
            $sql .= " AND a.appt_date = CURDATE()";
        }

        $sql .= " ORDER BY a.appt_date DESC, a.appt_time DESC LIMIT ?, ?";
        $params[] = $offset;
        $params[] = $limit;
        $types .= "ii";

        $stmt = $this->db->prepare($sql);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        
        $appointments = [];
        while ($row = $result->fetch_assoc()) {
            $appointments[] = $row;
        }
        return $appointments;
    }

    public function getTotalAppointments($filters = []) {
        $sql = "SELECT COUNT(*) as total FROM appointments a WHERE 1=1";
        $params = [];
        $types = "";

        if (isset($filters['doctor_id']) && $filters['doctor_id']) {
            $sql .= " AND a.doctor_id = ?";
            $params[] = $filters['doctor_id'];
            $types .= "i";
        }

        if (isset($filters['patient_id']) && $filters['patient_id']) {
            $sql .= " AND a.patient_id = ?";
            $params[] = $filters['patient_id'];
            $types .= "i";
        }

        if (isset($filters['status']) && $filters['status']) {
            $sql .= " AND a.status = ?";
            $params[] = $filters['status'];
            $types .= "s";
        }
        
        if (isset($filters['date_from']) && $filters['date_from']) {
            $sql .= " AND a.appt_date >= ?";
            $params[] = $filters['date_from'];
            $types .= "s";
        }
        
        if (isset($filters['date_to']) && $filters['date_to']) {
            $sql .= " AND a.appt_date <= ?";
            $params[] = $filters['date_to'];
            $types .= "s";
        }
        
        if (isset($filters['today']) && $filters['today']) {
            $sql .= " AND a.appt_date = CURDATE()";
        }

        $stmt = $this->db->prepare($sql);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['total'];
    }

    public function countAppointmentsByStatus($doctor_id = null) {
        $sql = "SELECT status, COUNT(*) as count FROM appointments";
        $params = [];
        $types = "";

        if ($doctor_id) {
            $sql .= " WHERE doctor_id = ?";
            $params[] = $doctor_id;
            $types .= "i";
        }

        $sql .= " GROUP BY status";

        $stmt = $this->db->prepare($sql);
        if ($doctor_id) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        
        $counts = ['pending' => 0, 'confirmed' => 0, 'completed' => 0, 'cancelled' => 0];
        while ($row = $result->fetch_assoc()) {
            $counts[$row['status']] = $row['count'];
        }
        return $counts;
    }
}
