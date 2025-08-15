<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Activity_model extends CI_Model 
{
	
	//private $_user = 'tbl_user';

    //public $id_user;
    //public $id_customer;
    //public $username;
    //public $status = 1;

    //public function rules()
    //{
        //return [
            //['field' => 'id_user', 'label' => 'User ID', 'rules' => 'required'],
            //['field' => 'id_customer', 'label' => 'Customer ID', 'rules' => 'required'],
            //['field' => 'username', 'label' => 'Name User', 'rules' => 'required'],
            
       // ];
   // }
	
    public function log_activity($id_user, $activity) {
        $data = [
            'id_user' => $id_user,
            'activity' => $activity,
        ];
        return $this->db->insert('user_activity', $data);
    }

    public function get_recent_activity($limit = 10) {
        return $this->db
            ->select('ua.*, u.username')
            ->from('user_activity ua')
            ->join('username u', 'u.id = ua.id_user')
            ->order_by('ua.created_at', 'DESC')
            ->limit($limit)
            ->get()
            ->result();
    }
}
