<?php
defined('BASEPATH') OR exit('No direct script access allowed');


class Transaction_model extends CI_Model {

    public function get_all()
    {
        $this->db->order_by('id_trx', 'DESC');
        return $this->db->get('trx_product')->result_array();
    }

    public function insert($data)
    {
        return $this->db->insert('trx_product', $data);
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('trx_product', array('id_trx' => $id))->row_array();
    }

    public function delete($id)
    {
        $this->db->where('id_trx', $id);
        return $this->db->delete('trx_product');
    }
}
