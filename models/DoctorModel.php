<?php
// clinicdesk/models/DoctorModel.php

class DoctorModel extends Model {
    public function getByUserId($user_id) {
        $stmt = $this->db->prepare("SELECT d.*, u.name, u.email, u.phone, u.avatar, s.name as specialization_name 
                                    FROM doctors d 
                                    JOIN users u ON d.user_id = u.id 
                                    JOIN specializations s ON d.specialization_id = s.id 
                                    WHERE d.user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT d.*, u.name, u.email, u.phone, u.avatar, s.name as specialization_name, u.is_active 
                                    FROM doctors d 
                                    JOIN users u ON d.user_id = u.id 
                                    JOIN specializations s ON d.specialization_id = s.id 
                                    WHERE d.id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function createDoctor($user_id, $specialization_id, $bio, $consultation_fee, $available_days) {
        $stmt = $this->db->prepare("INSERT INTO doctors (user_id, specialization_id, bio, consultation_fee, available_days) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iisds", $user_id, $specialization_id, $bio, $consultation_fee, $available_days);
        return $stmt->execute();
    }

    public function updateDoctor($id, $specialization_id, $bio, $consultation_fee, $available_days) {
        $stmt = $this->db->prepare("UPDATE doctors SET specialization_id = ?, bio = ?, consultation_fee = ?, available_days = ? WHERE id = ?");
        $stmt->bind_param("isdsi", $specialization_id, $bio, $consultation_fee, $available_days, $id);
        return $stmt->execute();
    }

    public function getAllActiveDoctors() {
        $stmt = $this->db->prepare("SELECT d.*, u.name, u.avatar, s.name as specialization_name 
                                    FROM doctors d 
                                    JOIN users u ON d.user_id = u.id 
                                    JOIN specializations s ON d.specialization_id = s.id 
                                    WHERE u.is_active = 1");
        $stmt->execute();
        $result = $stmt->get_result();
        $doctors = [];
        while ($row = $result->fetch_assoc()) {
            $doctors[] = $row;
        }
        return $doctors;
    }
}
