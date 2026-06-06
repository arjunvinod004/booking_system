<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Booking extends CI_Controller {



    public function __construct() {
        parent::__construct();
        // Load the Task Model
        $this->load->model('Booking_model');
    }

    public function index() {
        $data['rooms'] = $this->Booking_model->get_room();
        $this->load->view('booking_view',$data);
    }

    // booking form add data 
    public function add_user_room(){
    $data['rooms'] = $this->Booking_model->get_room();
        //echo "hello"; exit;
    $this->load->library('form_validation');
    $this->form_validation->set_rules('name', 'Name', 'required');
   $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
    $this->form_validation->set_rules('address', 'Address', 'required');
    $this->form_validation->set_rules( 'phone_no', 
    'Phone Number', 
    'required|regex_match[/^[0-9]{10}$/]',
    array('regex_match' => 'The {field} field must be exactly 10 digits long.'));
    $this->form_validation->set_rules('room', 'Room', 'required');


    if ($this->form_validation->run() == FALSE)
    {
        $this->load->view('booking_view',$data);
    }
    else
    {


        $data = [
            'name'       => $this->input->post('name'),
            'email'      => $this->input->post('email'),
            'address' => $this->input->post('address'),
            'phone_no'    => $this->input->post('phone_no'),
            'room_type'    => $this->input->post('room'),
            'price'    => $this->input->post('price'),
            'booking_date'       => date('Y-m-d'),
           
        ];


        $this->Booking_model->add_user_room($data);
        $this->session->set_flashdata('success', 'Booking created successfully');
        redirect('/');
    }
}

// list all users by admin
public function list_users(){
    $data['users'] = $this->Booking_model->get_users();
    $this->load->view('list_users', $data);
}

// rest api to get all bookings of specific user

public function get_bookings_by_user($id){
$bookings = $this->Booking_model->get_bookings_by_user($id);
 echo json_encode([
    'status'=>true,
    'data' => $bookings
 ]);
}


    


}