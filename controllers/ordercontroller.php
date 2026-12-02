<?php
 
class OrderController extends Controller {
    private $orderModel;
    private $customerModel;
    private $staffModel;
    private $orderDetailsModel;
 
    public function __construct() {
        $this->orderModel = $this->model("ordermodel");
        $this->customerModel = $this->model("customermodel");
        $this->staffModel = $this->model("staffmodel");
        $this->orderDetailsModel = $this->model("orderdetailsmodel");
    }
 
    public function index() {
        $this->view("orders", [
            "orders" => $this->orderModel->readAll(),
            "customers" => $this->customerModel->readAll(),
            "staffs" => $this->staffModel->readAll()
        ]);
    }

    public function invoice($id = null) {
        if ($id === null || $id === '') {
            http_response_code(400);
            exit('Order number is required.');
        }

        $order = $this->orderModel->readById($id);
        if (!$order) {
            http_response_code(404);
            exit('Order not found.');
        }

        $this->view("invoice", [
            "order" => $order,
            "details" => $this->orderDetailsModel->readByOrder($id)
        ]);
    }
 
    public function save() {
        $data = $_POST;
        $orderNum = $this->orderModel->create($data);
 
        $this->index();
    }
 
    public function edit($id) {
        $order = $this->orderModel->readById($id);
 
        if (!$order) {
            exit;
        }
 
        $this->view("orders", [
            "aorder" => $order,
            "orders" => $this->orderModel->readAll(),
            "customers" => $this->customerModel->readAll(),
            "staffs" => $this->staffModel->readAll()
        ]);
    }
 
    public function update() {
        $data = $_POST;
        $this->orderModel->update($data);
 
        $this->index();
    }
 
    public function delete($id) {
        $order = $this->orderModel->readById($id);
 
        if (!$order) {
            exit;
        }
 
        $this->orderModel->delete($id);
        $this->index();
    }
}
 
?>
