<?php
// clinicdesk/models/SpecializationModel.php

class SpecializationModel extends Model {
    public function getAll() {
        $stmt = $this->db->prepare("SELECT * FROM specializations ORDER BY name ASC");
        $stmt->execute();
        $result = $stmt->get_result();
        $specializations = [];
        while ($row = $result->fetch_assoc()) {
            $specializations[] = $row;
        }
        return $specializations;
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM specializations WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function create($name) {
        $stmt = $this->db->prepare("INSERT INTO specializations (name) VALUES (?)");
        $stmt->bind_param("s", $name);
        return $stmt->execute();
    }

    public function update($id, $name) {
        $stmt = $this->db->prepare("UPDATE specializations SET name = ? WHERE id = ?");
        $stmt->bind_param("si", $name, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM specializations WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
