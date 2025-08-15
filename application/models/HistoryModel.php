<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class HistoryModel extends CI_Model
{
    private $_history = 'tbl_history';

    // public $id_customer;
    // public $company_name;
     public $date;
     public $product;
     public $brand;
     public $catalogue;
     public $receive_sample;
     public $sample_typ;
     public $send_sample;
     public $sample_typ1;
	 public $keterangan;
     public $visit_date;
     public $progress;
     public $po_number;
     public $po_date;
     public $qty;
     public $amount;
     public $currency;
     public $remarks;
     public $status = 1;
 
     public function rules()
     {
        return [
         //   ['field' => 'company_name', 'label' => 'Company Name', 'rules' => 'required'],
            ['field' => 'date', 'label' => 'Date', 'rules' => 'required'],
            ['field' => 'product', 'label' => 'Product', 'rules' => 'required'],
            ['field' => 'brand', 'label' => 'Brand', 'rules' => 'required'],
            ['field' => 'catalogue', 'label' => 'Catalogue', 'rules' => 'required'],
            ['field' => 'receive_sample', 'label' => 'Receive Sample', 'rules' => 'required'],
            ['field' => 'sample_typ', 'label' => 'Sample Typ', 'rules' => 'required'],
            ['field' => 'send_sample', 'label' => 'Send Sample', 'rules' => 'required'],
            ['field' => 'sample_typ1', 'label' => 'Sample Typ', 'rules' => 'required'],
			['field' => 'keterangan', 'label' => 'Keterangan', 'rules' => 'required'],
            ['field' => 'visit_date', 'label' => 'Visit Date', 'rules' => 'required'],
            ['field' => 'progress', 'label' => 'Status', 'rules' => 'required'],
            ['field' => 'po_number', 'label' => 'PO Number', 'rules' => 'required'],
            ['field' => 'po_date', 'label' => 'PO Date', 'rules' => 'required'],
            ['field' => 'qty', 'label' => 'Qty', 'rules' => 'required'],
            ['field' => 'amount', 'label' => 'Amount', 'rules' => 'required'],
            ['field' => 'currency', 'label' => 'Currency', 'rules' => 'required'],
            ['field' => 'remarks', 'label' => 'Remarks', 'rules' => 'required'],
            
        ];
    }

    /*------------------------------CREATE-----------------------------*/
    public function save()
    {
        $post = $this->input->post();
      //  $this->id_history = uniqid();
        $this->id_customer = $post['id_customer'];
      // $this->company_name = $post['company_name'];
        $this->date = $post['date'];
        $this->product = $post['product'];
        $this->brand = $post['brand'];
        $this->catalogue = $post['catalogue'];
        $this->receive_sample = $post['receive_sample'];
        $this->sample_typ = $post['sample_typ'];
        $this->send_sample = $post['send_sample'];
        $this->sample_typ1 = $post['sample_typ1'];
		$this->keterangan = $post['keterangan'];
        $this->visit_date = $post['visit_date'];
        $this->progress = $post['progress'];
        $this->po_number = $post['po_number'];
        $this->po_date = $post['po_date'];
        $this->qty = $post['qty'];
        $this->amount = $post['amount'];
        $this->currency = $post['currency'];
        $this->remarks = $post['remarks'];
        
     //   $this->db->insert('tbl_history', $this);
        $this->db->insert($this->_history, $this);

      //  $id_history = $this->db->insert_id();

     //   $user = [
     //       'id_customer' => $id_customer,
     //       'id_user' => uniqid()
     //   ];

     //   $this->db->insert('tbl_user', $user);

       
    }
    /*-----------------------------------------------------------------*/
    
    function create($history)
    {
        $result = array();
        foreach ($_POST['id_customer'] as $key => $val) {
            $result[] = array(
                
            );
        }
        $this->db->insert_batch('tbl_history', $result);
    }
    
    
    function getHistoryData()
    {
        $this->db->select('tbl_customer.company_name, tbl_history.*');
        $this->db->from('tbl_history');
        $this->db->join('tbl_customer', 'tbl_customer.id_customer = tbl_history.id_customer');
        $this->db->order_by('id_history', 'ASC');

        $query = $this->db->get();

        return $query->result();
    }

    function getCustomer()
    {
        return $this->db->get('tbl_customer')->result();
       // $this->db->select('tbl_customer.id_customer, tbl_customer.company_name');
      //  $this->db->from('tbl_customer');

      //  $query = $this->db->get();
      //  return $query->result();
    }
    /*-------------------------------READ------------------------------*/
    public function getAll()
    {
        // return $this->db->get($this->_customer)->result();
     //  $this->db->select('*');
    //   $this->db->from('tbl_history');
    //   $this->db->order_by('id_customer', 'ASC');
    
    $this->db->select('tbl_customer.company_name, tbl_history.*');
    $this->db->from('tbl_history');
    $this->db->join('tbl_customer', 'tbl_customer.id_customer = tbl_history.id_customer');
    $this->db->order_by('id_customer', 'ASC');
      
      $quert = $this->db->get();
        return $quert->result();
    }

    // public function getById($id_customer)
    // {
    //     return $this->db->get($this->_customer, ['id_customer' => $id_customer])->row();
    // }
   // function getCustomer()
 //   {
//        $this->db->select('tbl_customer.company_name, tbl_history.*');
//        $this->db->from('tbl_customer');
//        $this->db->joint('tbl_history', 'tbl_customer.id_customer = tbl_history.id_customer', 'LEFT');
//        $this->db->oredr_by('id_customer', 'ASC');

 //       $query = $this->db->get();
 //       return $query->result();
 //   }

    public function getById($id_customer)
    {
        return $this->db->get_where($this->_customer, ["id_customer" => $id_customer])->row();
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
        $this->company_name = $post['comapny_name'];
        $this->company_number = $post['company_number'];
        $this->pic = $post['pic'];
        $this->pic_number = $post['pic_number'];
        $this->email = $post['email'];
        $this->office_address = $post['office_address'];
        $this->factory_address = $post['factory_address'];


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
