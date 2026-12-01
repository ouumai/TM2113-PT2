<?php

class CustomerController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("customermodel");
    }

    public function index() {
        $this->view("customers", ["customers" => $this->model->readAll()]);
    }

    public function save() {
        $this->model->create($_POST);
        $this->index();
    }

    public function edit($id) {
        $customer = $this->model->readById($id);
        if (!$customer) {
            http_response_code(404);
            echo "Customer not found";
            return;
        }
        $this->view("customers", ["customer" => $customer, "customers" => $this->model->readAll()]);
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
