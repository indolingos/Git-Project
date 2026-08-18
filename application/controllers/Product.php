<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('Product_model');
        $this->load->helper('url');
        $this->load->library('form_validation');
    }

    private function _validate_product()
    {
        $this->form_validation->set_rules('e_product', 'Nama Produk', 'required|trim');
        $this->form_validation->set_rules('id_category', 'Kategori', 'required');
        $this->form_validation->set_rules('v_price', 'Harga', 'required|numeric|greater_than_equal_to[0]');
        $this->form_validation->set_rules('n_stock', 'Stock', 'required|numeric|greater_than_equal_to[0]');
        return $this->form_validation->run();
    }

    public function index()
    {
        echo "Hello Product";
        $data['products'] = $this->Product_model->get_all();
        $this->load->model('Transaction_model');
        $data['transactions'] = $this->Transaction_model->get_all();
        $this->load->view('product_list', $data);
    }

    public function add()
    {
        if ($this->input->post()) {
            $this->form_validation->set_rules('i_product', 'Kode Produk', 'required|trim');
            $valid = $this->_validate_product();

            $i_product = trim($this->input->post('i_product'));
            $data = array(
                'i_product'   => $i_product,
                'e_product'   => $this->input->post('e_product'),
                'v_price'     => $this->input->post('v_price'),
                'n_stock'     => $this->input->post('n_stock'),
                'id_category' => $this->input->post('id_category'),
                'f_active'    => 't'
            );

            if (!$valid) {
                $data['categories'] = $this->Product_model->get_categories();
                $data['product']    = $data;
                $data['error']      = strip_tags(validation_errors());
                $this->load->view('product_form', $data);
                return;
            }

            if ($this->Product_model->is_code_exists($i_product)) {
                $data['categories'] = $this->Product_model->get_categories();
                $data['product']    = $data; 
                $data['error']      = 'Kode Produk "' . htmlspecialchars($i_product) . '" sudah digunakan. Gunakan kode lain.';
                $this->load->view('product_form', $data);
                return;
            }

            $this->Product_model->insert($data);
            redirect('product');
        } else {
            $data['categories'] = $this->Product_model->get_categories();
            $this->load->view('product_form', $data);
        }
    }

    public function edit($id)
    {
        if ($this->input->post()) {
            $data = array(
                'e_product'   => $this->input->post('e_product'),
                'v_price'     => $this->input->post('v_price'),
                'n_stock'     => $this->input->post('n_stock'),
                'id_category' => $this->input->post('id_category')
            );

            if (!$this->_validate_product()) {
                $data['id_product'] = $id;
                $data['categories'] = $this->Product_model->get_categories();
                $data['product']    = $data;
                $data['error']      = strip_tags(validation_errors());
                $this->load->view('product_form', $data);
                return;
            }

            $this->Product_model->update($id, $data);
            redirect('product');
        } else {
            $data['product']    = $this->Product_model->get_by_id($id);
            $data['categories'] = $this->Product_model->get_categories();
            $this->load->view('product_form', $data);
        }
    }

    public function delete($id)
    {
        $this->Product_model->delete($id);
        redirect('product');
    }

    public function check_kode()
    {
        if (!$this->input->is_ajax_request() && ENVIRONMENT !== 'testing') {
            show_404();
            return;
        }

        $kode = trim($this->input->post('i_product'));
        $exclude_id = $this->input->post('id_product'); 
        $exists = false;
        if ($kode !== '') {
            $exists = $this->Product_model->is_code_exists($kode, $exclude_id ?: null);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array('exists' => $exists)));
    }

  
    public function get_data()
    {
        if (!$this->input->is_ajax_request() && ENVIRONMENT !== 'testing') {
            show_404();
            return;
        }

        $kode = trim($this->input->post('i_product'));
        $product = $kode !== '' ? $this->Product_model->get_by_kode($kode) : null;

        if (!$product) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(array('found' => false)));
            return;
        }

        $stock = (int) $product['n_stock'];
        if ($stock == 0) {
            $status = 'Habis';
        } elseif ($stock <= 20) {
            $status = 'Menipis';
        } elseif ($stock <= 100) {
            $status = 'Cukup';
        } else {
            $status = 'Banyak';
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array(
                'found'     => true,
                'i_product' => $product['i_product'],
                'e_product' => $product['e_product'],
                'e_category'=> $product['e_category'],
                'v_price'   => (float) $product['v_price'],
                'n_stock'   => $stock,
                'status'    => $status,
            )));
    }
}