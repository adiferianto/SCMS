<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class UserModel extends CI_Model
{

    public function rules()
    {
        return [
            ['field' => 'username', 'label' => 'Username', 'rules' => 'required'],
            ['field' => 'password', 'label' => 'Password', 'rules' => 'required'],

        ];
    }
    /*------------------------------CREATE-----------------------------*/

    /*-----------------------------------------------------------------*/

    /*-------------------------------READ------------------------------*/
    public function get($username)
    {
        $this->db->where('username', $username); //Untuk menambahkan Where Clause : username ='$username'
        $result = $this->db->get('tbl_user')->row(); // Untuk mengeksekusi dan mengambil data hasil query

        return $result;
    }

    public function getAll()
    {
        $this->db->select('tbl_customer.company_name, tbl_user.*');
        $this->db->from('tbl_customer');
        $this->db->join('tbl_user', 'tbl_customer.id_customer = tbl_user.id_customer', 'LEFT');
        $this->db->order_by('id_customer', 'ASC');

        $query = $this->db->get();

        return $query->result();
    }

    public function getById($id_user)
    {
        // return $this->db->get_where('tbl_user', ['id_user' => $id_user])->row();
        $this->db->select('tbl_customer.company_name, tbl_user.*');
        $this->db->from('tbl_customer');
        $this->db->where('id_user', $id_user);
        $this->db->join('tbl_customer', 'tbl_user.id_customer = tbl_customer.id_customer', 'LEFT');

        $result = $this->db->get()->row(); // Untuk mengeksekusi dan mengambil data hasil query

        return $result;
    }
    /*-----------------------------------------------------------------*/

    /*------------------------------UPDATE-----------------------------*/
    public function update()
    {
        $post = $this->input->post();
        $this->id_user = $post['id_user'];
        $this->id_customer = $post['id_customer'];
        $this->username = $post['username'];
        $this->password = $post['password'];
        $this->administrator = $post['administrator'];
        $this->data_customer = $post['data_customer'];
       

        return $this->db->update('tbl_user', $this, array('id_user' => $post['id_user']));
    }
    /*-----------------------------------------------------------------*/

    /*------------------------------DELETE-----------------------------*/

    /*-----------------------------------------------------------------*/
}
