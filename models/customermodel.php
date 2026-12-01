<?php

class CustomerModel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function readAll() {
        $stmt = $this->db->query("SELECT * FROM tbl_customers_a223525 ORDER BY fld_customer_num ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function readById($id) {
        $stmt = $this->db->prepare("SELECT * FROM tbl_customers_a223525 WHERE fld_customer_num = :customer_num");
        $stmt->execute([':customer_num' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $sql = "INSERT INTO tbl_customers_a223525
                (fld_customer_num, fld_customer_name, fld_customer_gender, fld_customer_phone, fld_customer_register_date)
                VALUES (:customer_num, :customer_name, :customer_gender, :customer_phone, :register_date)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':customer_num' => $data['customer_num'],
            ':customer_name' => $data['customer_name'],
            ':customer_gender' => $data['customer_gender'],
            ':customer_phone' => $data['customer_phone'],
            ':register_date' => $data['register_date'],
        ]);
    }

    public function update($data) {
        $sql = "UPDATE tbl_customers_a223525 SET fld_customer_num = :customer_num,
                fld_customer_name = :customer_name, fld_customer_gender = :customer_gender,
                fld_customer_phone = :customer_phone, fld_customer_register_date = :register_date
                WHERE fld_customer_num = :original_customer_num";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':customer_num' => $data['customer_num'],
            ':customer_name' => $data['customer_name'],
            ':customer_gender' => $data['customer_gender'],
            ':customer_phone' => $data['customer_phone'],
            ':register_date' => $data['register_date'],
            ':original_customer_num' => $data['original_customer_num'],
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM tbl_customers_a223525 WHERE fld_customer_num = :customer_num");
        return $stmt->execute([':customer_num' => $id]);
    }
}
