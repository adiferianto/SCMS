<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class DHistory extends My_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('DHistoryModel');
        $this->load->library('form_validation');
    }

  
    /*------------------------------CREATE-----------------------------*/
    
    public function tambah()
        {
            $data = [
                'title' => 'Add DHistory',
                'customer' => $this->DHistoryModel->getCustomer(),
                
            ];
            $dhistory = $this->DHistoryModel;
            $validation = $this->form_validation;
            $validation->set_rules($dhistory->rules());
    
            if ($validation->run() == FALSE) {
                $this->render_backend('pages/dhistory/tambah', $data);
            } else {
                $dhistory->save();
               // $this->session->set_flashdata('pesan', 'Data Berhasil Ditambah.');
                redirect('dhistory');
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
            'title' => 'Daily History',
            'dhistory' => $this->DHistoryModel->getAll()
        ];
         //  $data['title'] = 'Customer History';
        //   $data['history'] = $this->HistoryModel->getHistoryData();
         //  $data['customer'] = $this->HistoryModel->getCustomer();
       //    $data['history'] = $this->HistoryModel->getAll();

        // Melihat Data Berdasarkan Session user_customer
        if ($this->session->userdata('data_customer') == '0') {
            $data['dhistory'] = $this->DHistoryModel->getById_Session($this->session->userdata('id_history'));
        }

        $this->render_backend('pages/dhistory/index', $data);
    }
    /*-------------------------------READ------------------------------*/
    public function detail($id_customer)
    {
        $data = [
            'title' => 'Daily History Detail ',
            'customer' => $this->CustomerModel->getById($id_customer),
           
        ];

        $this->render_backend('pages/dhistory/detail_dhistory', $data);
    }
    /*-----------------------------------------------------------------*/
    /*------------------------------UPDATE-----------------------------*/
    public function ubah($id_customer = null)
    {
        if (!isset($id_customer)) redirect('customer');

        $dhistory = $this->DHistoryModel;
        $validation = $this->form_validation;
        $validation->set_rules($dhistory->rules());

        if ($validation->run() == FALSE) {
            $data = [
                'title' => 'Form Ubah Data Daily History',
                'customer' => $this->DHistoryModel->getCustomer(),
            ];
            $this->render_backend('pages/dhistory/ubah', $data);
        } else {
            $customer->update();
            $this->session->set_flashdata('pesan', 'Data Berhasil Diubah!');
            redirect('dhistory');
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