<?php
defined('BASEPATH') OR exit('No direct script access allowed'); 

class Transaction extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('Transaction_model');
        $this->load->model('Product_model');
        $this->load->helper('url');
        $this->load->library('form_validation');
    }


    public function add()
    {
        if ($this->input->post()) {
            $this->form_validation->set_rules('i_product', 'Kode Produk', 'required|trim');
            $this->form_validation->set_rules('n_qty', 'Qty', 'required|numeric|greater_than[0]');
            $this->form_validation->set_rules('n_diskon', 'Diskon', 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]');

            $i_product = trim($this->input->post('i_product'));
            $n_qty     = (float) $this->input->post('n_qty');
            $n_diskon  = $this->input->post('n_diskon') !== '' ? (float) $this->input->post('n_diskon') : 0;

            $product = $this->Product_model->get_by_kode($i_product);

            if (!$this->form_validation->run()) {
                $data['error']    = strip_tags(validation_errors());
                $data['product']  = $product;
                $data['products'] = $this->Product_model->get_all();
                $data['form']     = array('i_product' => $i_product, 'n_qty' => $n_qty, 'n_diskon' => $n_diskon);
                $this->load->view('transaction_form', $data);
                return;
            }

            if (!$product) {
                $data['error']    = 'Kode Produk "' . htmlspecialchars($i_product) . '" tidak ditemukan.';
                $data['product']  = null;
                $data['products'] = $this->Product_model->get_all();
                $data['form']     = array('i_product' => $i_product, 'n_qty' => $n_qty, 'n_diskon' => $n_diskon);
                $this->load->view('transaction_form', $data);
                return;
            }

            if ($n_qty > (float) $product['n_stock']) {
                $data['error']    = 'Qty (' . $n_qty . ') melebihi stock yang tersedia (' . $product['n_stock'] . ').';
                $data['product']  = $product;
                $data['products'] = $this->Product_model->get_all();
                $data['form']     = array('i_product' => $i_product, 'n_qty' => $n_qty, 'n_diskon' => $n_diskon);
                $this->load->view('transaction_form', $data);
                return;
            }

            $v_price    = (float) $product['v_price'];
            $v_subtotal = $v_price * $n_qty;
            $v_diskon   = $v_subtotal * $n_diskon / 100;
            $v_total    = $v_subtotal - $v_diskon;

            $trx = array(
                'i_product' => $product['i_product'],
                'e_product' => $product['e_product'],
                'v_price'   => $v_price,
                'n_qty'     => $n_qty,
                'n_diskon'  => $n_diskon,
                'v_subtotal'=> $v_subtotal,
                'v_diskon'  => $v_diskon,
                'v_total'   => $v_total,
            );

            $this->Transaction_model->insert($trx);
            redirect('product');
        } else {
            $data['error']    = '';
            $data['product']  = null;
            $data['products'] = $this->Product_model->get_all();
            $data['form']     = array('i_product' => '', 'n_qty' => '', 'n_diskon' => '');
            $this->load->view('transaction_form', $data);
        }
    }

    public function delete($id)
    {
        $this->Transaction_model->delete($id);
        redirect('product');
    }
}
