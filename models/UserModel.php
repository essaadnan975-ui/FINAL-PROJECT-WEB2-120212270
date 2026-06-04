<?php
// clinicdesk/models/UserModel.php

class UserModel extends Model {
    public function getUserByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function getUserById($id) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function createUser($data) {
        $stmt = $this->db->prepare("INSERT INTO users (name, email, password, role, phone, is_active) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssi", $data['name'], $data['email'], $data['password'], $data['role'], $data['phone'], $data['is_active']);
        return $stmt->execute();
    }

    public function updateUser($id, $data) {
        if (!empty($data['password'])) {
            $stmt = $this->db->prepare("UPDATE users SET name = ?, email = ?, password = ?, role = ?, phone = ?, is_active = ? WHERE id = ?");
            $stmt->bind_param("sssssii", $data['name'], $data['email'], $data['password'], $data['role'], $data['phone'], $data['is_active'], $id);
        } else {
            $stmt = $this->db->prepare("UPDATE users SET name = ?, email = ?, role = ?, phone = ?, is_active = ? WHERE id = ?");
            $stmt->bind_param("ssssii", $data['name'], $data['email'], $data['role'], $data['phone'], $data['is_active'], $id);
        }
        return $stmt->execute();
    }

    public function updateProfile($id, $data) {
        if (!empty($data['password'])) {
            $stmt = $this->db->prepare("UPDATE users SET name = ?, email = ?, password = ?, phone = ? WHERE id = ?");
            $stmt->bind_param("ssssi", $data['name'], $data['email'], $data['password'], $data['phone'], $id);
        } else {
            $stmt = $this->db->prepare("UPDATE users SET name = ?, email = ?, phone = ? WHERE id = ?");
            $stmt->bind_param("sssi", $data['name'], $data['email'], $data['phone'], $id);
        }
        return $stmt->execute();
    }

    public function deleteUser($id) {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getAllUsers($offset, $limit, $role = null) {
        $sql = "SELECT * FROM users";
        $params = [];
        $types = "";

        if ($role) {
            $sql .= " WHERE role = ?";
            $params[] = $role;
            $types .= "s";
        }

        $sql .= " ORDER BY created_at DESC LIMIT ?, ?";
        $params[] = $offset;
        $params[] = $limit;
        $types .= "ii";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        return $users;
    }

    public function getTotalUsers($role = null) {
        $sql = "SELECT COUNT(*) as total FROM users";
        $params = [];
        $types = "";
        
        if ($role) {
            $sql .= " WHERE role = ?";
            $params[] = $role;
            $types .= "s";
        }
        
        $stmt = $this->db->prepare($sql);
        if ($role) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['total'];
    }

    public function countUsersByRole() {
        $stmt = $this->db->prepare("SELECT role, COUNT(*) as count FROM users GROUP BY role");
        $stmt->execute();
        $result = $stmt->get_result();
        $counts = ['admin' => 0, 'doctor' => 0, 'patient' => 0];
        while ($row = $result->fetch_assoc()) {
            $counts[$row['role']] = $row['count'];
        }
        return $counts;
    }
}
