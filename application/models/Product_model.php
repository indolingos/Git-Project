<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_model extends CI_Model {

    public function get_all()
    {
        $this->db->select('mst_product.*, mst_category.e_category');
        $this->db->from('mst_product');
        $this->db->join('mst_category', 'mst_category.id_category = mst_product.id_category', 'left');
        $this->db->where('mst_product.f_active', 't');
        $this->db->order_by('mst_product.id_product', 'ASC');
        return $this->db->get()->result_array();
    }

    public function get_all_with_inactive()
    {
        $this->db->select('mst_product.*, mst_category.e_category');
        $this->db->from('mst_product');
        $this->db->join('mst_category', 'mst_category.id_category = mst_product.id_category', 'left');
        $this->db->order_by('mst_product.id_product', 'ASC');
        return $this->db->get()->result_array();
    }

    public function get_categories()
    {
        $this->db->distinct();
        return $this->db->get('mst_category')->result_array();
    }

    public function insert($data)
    {
        return $this->db->insert('mst_product', $data);
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('mst_product', array('id_product' => $id))->row_array();
    }

    public function update($id, $data)
    {
        $this->db->where('id_product', $id);
        return $this->db->update('mst_product', $data);
    }

    public function delete($id)
    {
        $this->db->where('id_product', $id);
        return $this->db->update('mst_product', array('f_active' => 'f'));
    }

    public function is_code_exists($i_product, $exclude_id = null)
    {
        $this->db->where('i_product', $i_product);
        if ($exclude_id !== null) {
            $this->db->where('id_product !=', $exclude_id);
        }
        return $this->db->get('mst_product')->num_rows() > 0;
    }

    public function get_by_kode($i_product)
    {
        $this->db->select('mst_product.*, mst_category.e_category');
        $this->db->from('mst_product');
        $this->db->join('mst_category', 'mst_category.id_category = mst_product.id_category', 'left');
        $this->db->where('mst_product.i_product', $i_product);
        $this->db->where('mst_product.f_active', 't');
        return $this->db->get()->row_array();
    }
}