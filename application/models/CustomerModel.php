<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class CustomerModel extends CI_Model
{
    private $_customer = 'tbl_customer';

   // public $id_customer;
    public $company_name;
    public $company_number;
    public $pic;
    public $pic_number;
    public $email;
    public $office_address;
    public $factory_address;
	public $kawasan;
	public $remarks;
    public $status = 1;

    public function rules()
    {
        return [
            ['field' => 'company_name', 'label' => 'Company Name', 'rules' => 'required'],
            ['field' => 'company_number', 'label' => 'Company Number', 'rules' => 'required|numeric'],
            ['field' => 'pic', 'label' => 'PIC', 'rules' => 'required'],
            ['field' => 'pic_number', 'label' => 'PIC Number', 'rules' => 'required'],
            ['field' => 'email', 'label' => 'Email', 'rules' => 'valid_emails'],
            ['field' => 'office_address', 'label' => 'Office Address', 'rules' => 'required'],
            ['field' => 'factory_address', 'label' => 'Factory Address', 'rules' => 'required'],
			['field' => 'kawasan', 'label' => 'Kawasan', 'rules' => 'required'],
			['field' => 'remarks', 'label' => 'Remarks', 'rules' => 'required'],
            
        ];
    }

    /*------------------------------CREATE-----------------------------*/
    public function save()
    {
        $post = $this->input->post();
        // $this->id_customer = uniqid();
        $this->company_name = $post['company_name'];
        $this->company_number = $post['company_number'];
        $this->pic = $post['pic'];
        $this->pic_number = $post['pic_number'];
        $this->email = $post['email'];
        $this->office_address = $post['office_address'];
        $this->factory_address = $post['factory_address'];
		$this->kawasan = $post['kawasan'];
		$this->remarks = $post['remarks'];
        

        $this->db->insert($this->_customer, $this);

        $id_customer = $this->db->insert_id();

        $user = [
            'id_customer' => $id_customer,
            'id_user' => uniqid()
        ];

        $this->db->insert('tbl_user', $user);

      //  $history = [
      //      'id_customer' => $id_customer,
     //    'id_history' => uniqid()
      //  ];

     //   $this->db->insert('tbl_history', $history);
    }
    /*-----------------------------------------------------------------*/

    /*-------------------------------READ------------------------------*/
    public function getAll()
    {
        // return $this->db->get($this->_customer)->result();
        $this->db->select('*');
        $this->db->from('tbl_customer');
        $this->db->order_by('id_customer', 'ASC');

        $quert = $this->db->get();
        return $quert->result();
    }

    // public function getById($id_customer)
    // {
    //     return $this->db->get($this->_customer, ['id_customer' => $id_customer])->row();
    // }

    public function getById($id_customer)
    {
        return $this->db->get_where($this->_customer, ["id_customer" => $id_customer])->row();
    }
  /*-----------------------------------------------------------------*/
  function getHistoryData()
  {
      $this->db->select('*');
      $this->db->from('tbl_customer');
      $this->db->join('tbl_history', 'tbl_customer.id_customer = tbl_history.id_customer', 'LEFT');
   

      $query = $this->db->get();

      return $query->result();
  }

  function getCustomer()
  {
      $this->db->select('*');
      $this->db->from('tbl_customer');

      $query = $this->db->get();
      return $query->result();
  }
  function getData()
  {
    
      $this->db->select('tbl_customer.company_name, tbl_history.*');
      $this->db->from('tbl_customer');
      $this->db->join('tbl_history', 'tbl_customer.id_customer = tbl_history.id_customer', 'LEFT');
      $this->db->order_by('id_customer');


      $query = $this->db->get();
      return $query->result();
  }

  function getDateb()
  {
    
      $this->db->select('*');
      $this->db->from('tbl_history');
      $this->db->where('id_customer', $id_customer);


      $query = $this->db->get();
      return $query->result();
  }

    // GET BY SESSION
    public function getById_Session($id_customer)
    {
        $id_customer = $this->session->userdata('id_customer');
        $this->db->select('*');
        $this->db->from('tbl_customer');
        $this->db->where('id_customer', $id_customer);

        $query = $this->db->get();
        return $query->result();
    }
   
    /*------------------------------UPDATE-----------------------------*/
    public function update()
    {
        $post = $this->input->post();
        $this->id_customer = $post['id_customer'];
        $this->company_name = $post['company_name'];
        $this->company_number = $post['company_number'];
        $this->pic = $post['pic'];
        $this->pic_number = $post['pic_number'];
        $this->email = $post['email'];
        $this->office_address = $post['office_address'];
        $this->factory_address = $post['factory_address'];
		$this->kawasan = $post['kawasan'];
		$this->remarks = $post['remarks'];


        return $this->db->update($this->_customer, $this, array('id_customer' => $post['id_customer']));
    }
    /*-----------------------------------------------------------------*/

    /*------------------------------DELETE-----------------------------*/
    public function delete($id_customer)
    {
        return $this->db->delete($this->_customer, array('id_customer' => $id_customer));
        
    }


    /*-----------------------------------------------------------------*/
}
