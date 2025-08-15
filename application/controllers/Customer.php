<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Customer extends My_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('CustomerModel');
        $this->load->library('form_validation');

		//New Script for recent activity
		$this->load->model('Activity_model');
		$this->Activity_model->log_activity($id_user, 'Menghapus data customer: ' . $company_name);
		//New Add

		// Kirim email
		$this->load->library('email');

		$config = [
				'protocol'  => 'smtp',
				'smtp_host' => 'smtp.exmail.qq.com',
				'smtp_user' => 'admin-it.id@suntak.com',
				'smtp_pass' => 'ItSTI1123',
				'smtp_port' => 587,
				'mailtype'  => 'html',
				'charset'   => 'utf-8',
				'newline'   => "\r\n"
				];
			$this->email->initialize($config);

			$this->email->from('admin-it.id@suntak.com', 'Sistem Aktivitas');
			$this->email->to('admin-it.id@suntak.com');
			$this->email->subject('Aktivitas Penting: Data Dihapus');
			$this->email->message("User <strong>$username</strong> menghapus data customer <strong>$company_name</strong> pada " . date('Y-m-d H:i:s'));

	if (!$this->email->send()) {
    log_message('error', 'Email gagal dikirim: ' . $this->email->print_debugger());
}
//End Kirim Email

    }

    public function index()
    {
        $data['title'] = 'Customer Data';

        // Melihat Semua Data
        if (
            $this->session->userdata('data_customer') == '1' or
            $this->session->userdata('data_customer') == '2'
        ) {
            $data['customer'] = $this->CustomerModel->getAll();
        }

        // Melihat Data Berdasarkan Session user_customer
        if ($this->session->userdata('data_customer') == '0') {
            $data['customer'] = $this->CustomerModel->getById_Session($this->session->userdata('id_customer'));
        }

        $this->render_backend('pages/customer/index', $data);
    }
    /*------------------------------CREATE-----------------------------*/
    public function tambah()
    {
        $data['title'] = 'Form Add Customer';
        $customer = $this->CustomerModel;
        $validation = $this->form_validation;
        $validation->set_rules($customer->rules());

        if ($validation->run() == FALSE) {
            $this->render_backend('pages/customer/tambah', $data);
        } else {
            $customer->save();
         //   $this->session->set_flashdata('pesan', 'Data Behasil Ditambah!');
            redirect('customer');
        }
    }
    public function view_tambah()
    {
        $data['history'] = $this->CustomerModel->getHistoryData(); 

        $this->render_backend('pages/customer/detail_customer', $data);
		
    }
    /*-----------------------------------------------------------------*/

    /*-------------------------------READ------------------------------*/
    public function detail($id_customer)
    {
        $data = [
            'title' => 'Customer Detail ',
        //    'customer' => $this->CustomerModel->getById($id_customer),
        //    'history' => $this->CustomerModel->getHistoryData(),
          //  'customer' => $this->CustomerModel->getCustomer(),
              'history' => $this->CustomerModel->getData(),
           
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
                'title' => 'Form Edit Data',
                'customer' => $customer->getById($id_customer)
            ];
            $this->render_backend('pages/customer/ubah', $data);
        } else {
            $customer->update();
         //  $this->session->set_flashdata('pesan', 'Data Berhasil Diubah!');
            redirect('customer');
        }
    }
    /*-----------------------------------------------------------------*/

    /*------------------------------DELETE-----------------------------*/
    public function hapus($id_customer = null)
    {
        if (!isset($id_customer)) show_404();

    
        if ($this->CustomerModel->delete($id_customer)) {
     //       $this->session->set_flashdata('pesan', 'Data Berhasil Dihapus!');
            redirect('customer');
        }
    }
    /*-----------------------------------------------------------------*/
}