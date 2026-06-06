<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Booking_model extends CI_Model {


    public function __construct() {
        parent::__construct();
        $this->load->database();
         
    }
  public function add_user_room($data) {
        $this->db->insert('users', $data);
        return $this->db->insert_id();
    }

    public function get_room(){
        $this->db->select('*');
        $this->db->from('rooms');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_users(){
        $this->db->select('*');
        $this->db->from('users');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_bookings_by_user($id)
    {
          $query = $this->db->get_where('users', ['id' => $id]);
        return $query->row_array();
    }
}
