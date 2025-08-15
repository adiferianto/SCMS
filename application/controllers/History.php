<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class History extends My_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('HistoryModel');
        $this->load->library('form_validation');
    }

  
    /*------------------------------CREATE-----------------------------*/
    
    public function tambah()
        {
            $data = [
                'title' => 'Add History',
                'customer' => $this->HistoryModel->getCustomer(),
                
            ];
            $history = $this->HistoryModel;
            $validation = $this->form_validation;
            $validation->set_rules($history->rules());
    
            if ($validation->run() == FALSE) {
                $this->render_backend('pages/history/tambah', $data);
            } else {
                $history->save();
               // $this->session->set_flashdata('pesan', 'Data Berhasil Ditambah.');
                redirect('history');
            }

      //  $data['title'] = 'Form History Update';
     //   $history = $this->HistoryModel;
    //    $validation = $this->form_validation;
    //    $validation->set_rules($history->rules());

    //    if ($validation->run() == FALSE) {
          //  $this->render_backend('pages/history/tambah', $data);
     //   } else {
    //        $history->save();
    //      //  $this->session->set_flashdata('pesan', 'update Data Success!');
    //        redirect('history');
      // }'Form History Update'
    }
    /*-----------------------------------------------------------------*/
    public function index()
    {
        $data = [
            'title' => 'Customer History',
            'history' => $this->HistoryModel->getAll()
        ];
         //  $data['title'] = 'Customer History';
        //   $data['history'] = $this->HistoryModel->getHistoryData();
         //  $data['customer'] = $this->HistoryModel->getCustomer();
       //    $data['history'] = $this->HistoryModel->getAll();

        // Melihat Data Berdasarkan Session user_customer
        if ($this->session->userdata('data_customer') == '0') {
            $data['history'] = $this->HistoryModel->getById_Session($this->session->userdata('id_history'));
        }

        $this->render_backend('pages/history/index', $data);
    }
    /*-------------------------------READ------------------------------*/
    public function detail($id_customer)
    {
        $data = [
            'title' => 'Customer Detail ',
            'customer' => $this->CustomerModel->getById($id_customer),
           
        ];

        $this->render_backend('pages/customer/detail_customer', $data);
    }
    /*-----------------------------------------------------------------*/
    /*------------------------------UPDATE-----------------------------*/
    public function ubah($id_customer = null)
    {
        if (!isset($id_customer)) redirect('customer');

        $customer = $this->CustomerModel;
        $validation = $this->form_validation;
        $validation->set_rules($customer->rules());

        if ($validation->run() == FALSE) {
            $data = [
                'title' => 'Form Ubah Data customer',
                'customer' => $customer->getById($id_customer)
            ];
            $this->render_backend('pages/customer/ubah', $data);
        } else {
            $customer->update();
            $this->session->set_flashdata('pesan', 'Data Berhasil Diubah!');
            redirect('customer');
        }
    }
    /*-----------------------------------------------------------------*/

    /*------------------------------DELETE-----------------------------*/
    public function hapus($id_customer = null)
    {
        if (!isset($id_customer)) show_404();

        $this->CustomerModel->_deleteImage($id_customer);
        if ($this->CustomerModel->delete($id_customer)) {
            $this->session->set_flashdata('pesan', 'Data Berhasil Dihapus!');
            redirect('customer');
        }
    }
    /*-----------------------------------------------------------------*/
}