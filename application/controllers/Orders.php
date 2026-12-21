<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Orders extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->model('Order_model');
    }

    public function index() {
        $data['orders'] = $this->Order_model->get_all_orders();
        $this->load->view('orders_view', $data);
    }

    public function api() {
        $orders = $this->Order_model->get_all_orders();
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($orders));
    }
}
