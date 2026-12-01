<?php

class StaffModel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function readAll() {
        $stmt = $this->db->query("SELECT * FROM tbl_staffs_a223525 ORDER BY fld_staff_num ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function readById($id) {
        $stmt = $this->db->prepare("SELECT * FROM tbl_staffs_a223525 WHERE fld_staff_num = :staff_num");
        $stmt->execute([':staff_num' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $sql = "INSERT INTO tbl_staffs_a223525
                (fld_staff_num, fld_staff_name, fld_staff_phone, fld_staff_email)
                VALUES (:staff_num, :staff_name, :staff_phone, :staff_email)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':staff_num' => $data['staff_num'],
            ':staff_name' => $data['staff_name'],
            ':staff_phone' => $data['staff_phone'],
            ':staff_email' => $data['staff_email'],
        ]);
    }

    public function update($data) {
        $sql = "UPDATE tbl_staffs_a223525 SET fld_staff_num = :staff_num,
                fld_staff_name = :staff_name, fld_staff_phone = :staff_phone,
                fld_staff_email = :staff_email WHERE fld_staff_num = :original_staff_num";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':staff_num' => $data['staff_num'],
            ':staff_name' => $data['staff_name'],
            ':staff_phone' => $data['staff_phone'],
            ':staff_email' => $data['staff_email'],
            ':original_staff_num' => $data['original_staff_num'],
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM tbl_staffs_a223525 WHERE fld_staff_num = :staff_num");
        return $stmt->execute([':staff_num' => $id]);
    }
}
