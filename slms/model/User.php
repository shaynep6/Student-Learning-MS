
<?php

class User {

    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    // REGISTER NEW STUDENT
    public function register($name, $email, $password) {

        $check = $this->db->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        $check->execute([$email]);

        if ($check->fetch(PDO::FETCH_ASSOC)) {
            return false;
        }

        $stmt = $this->db->prepare(
            "INSERT INTO users (name, email, password, role)
             VALUES (?, ?, ?, 'student')"
        );

        return $stmt->execute([
            $name,
            $email,
            password_hash($password, PASSWORD_DEFAULT)
        ]);
    }

    // LOGIN
    public function login($email, $password) {

        $stmt = $this->db->prepare(
            "SELECT * FROM users WHERE email = ?"
        );

        $stmt->execute([$email]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (
            $user &&
            password_verify($password, $user['password'])
        ) {
            return $user;
        }

        return false;
    }

    // GET ALL USERS
    public function getAllUsers() {

        $stmt = $this->db->query(
            "SELECT id, name, email, role, created_at
             FROM users
             ORDER BY id DESC"
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // GET USERS BY ROLE
    public function getUsersByRole($role) {

        $stmt = $this->db->prepare(
            "SELECT id, name, email, role
             FROM users
             WHERE LOWER(TRIM(role)) = LOWER(TRIM(?))
             ORDER BY name ASC"
        );

        $stmt->execute([$role]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // GET TOTAL USERS
    public function getTotalUsers() {

        return $this->db->query(
            "SELECT COUNT(*) FROM users"
        )->fetchColumn();
    }

    // UPDATE ROLE
    public function updateRole($id, $role) {

        if (!in_array($role, ['admin', 'teacher', 'student'], true)) {
            return false;
        }

        $stmt = $this->db->prepare(
            "UPDATE users SET role = ? WHERE id = ?"
        );

        return $stmt->execute([$role, $id]);
    }

    // COMPATIBILITY METHOD
    public function updateUserRole($id, $role) {
        return $this->updateRole($id, $role);
    }

    // DELETE USER
    public function deleteUser($id) {

        $stmt = $this->db->prepare(
            "DELETE FROM users WHERE id = ?"
        );

        return $stmt->execute([$id]);
    }

    // GET SINGLE USER
    public function getUser($id) {

        $stmt = $this->db->prepare(
            "SELECT id, name, email, role
             FROM users
             WHERE id = ?"
        );

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
