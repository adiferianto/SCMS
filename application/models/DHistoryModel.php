<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class DHistoryModel extends CI_Model
{
    private $_dhistory = 'daily_history';

    // public $id_customer;
    // public $company_name;
     public $date;
     public $remarks =1;
 
     public function rules()
     {
        return [
         //   ['field' => 'company_name', 'label' => 'Company Name', 'rules' => 'required'],
            ['field' => 'date', 'label' => 'Date', 'rules' => 'required'],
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
        $this->remarks = $post['remarks'];
        
     //   $this->db->insert('daily_history', $this);
        $this->db->insert($this->_dhistory, $this);

      //  $id_history = $this->db->insert_id();

     //   $user = [
     //       'id_customer' => $id_customer,
     //       'id_user' => uniqid()
     //   ];

     //   $this->db->insert('tbl_user', $user);

       
    }
    /*-----------------------------------------------------------------*/
    
    function create($dhistory)
    {
        $result = array();
        foreach ($_POST['id_customer'] as $key => $val) {
            $result[] = array(
                
            );
        }
        $this->db->insert_batch('daily_history', $result);
    }
    
    
    function getDHistoryData()
    {
        $this->db->select('tbl_customer.company_name, daily_history.*');
        $this->db->from('daily_history');
        $this->db->join('tbl_customer', 'tbl_customer.id_customer = daily_history.id_customer');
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
    
    $this->db->select('tbl_customer.company_name, daily_history.*');
    $this->db->from('daily_history');
    $this->db->join('tbl_customer', 'tbl_customer.id_customer = daily_history.id_customer');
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
        $this->company_name = $post['company_name'];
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
