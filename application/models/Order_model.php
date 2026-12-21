<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Order_model extends CI_Model {

    public function get_all_orders() {
        $this->db->select('orders.id, clinics.name AS clinic_name, medications.name AS medication_name, medications.sku, medications.compound_type, medications.beyond_use_date, orders.quantity, orders.status, orders.created_at');
        $this->db->from('orders');
        $this->db->join('clinics', 'clinics.id = orders.clinic_id');
        $this->db->join('medications', 'medications.id = orders.medication_id');
        $this->db->order_by('orders.id', 'ASC');
        return $this->db->get()->result_array();
    }
}
