<?php

class StaffController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("staffmodel");
    }

    public function index() {
        $this->view("staffs", ["staffs" => $this->model->readAll()]);
    }

    public function save() {
        $this->model->create($_POST);
        $this->index();
    }

    public function edit($id) {
        $staff = $this->model->readById($id);
        if (!$staff) {
            http_response_code(404);
            echo "Staff member not found";
            return;
        }
        $this->view("staffs", ["staff" => $staff, "staffs" => $this->model->readAll()]);
    }

    public function update() {
        $this->model->update($_POST);
        $this->index();
    }

    public function delete($id) {
        $this->model->delete($id);
        $this->index();
    }
}
