<?php

class User extends CI_controller
{
    public function __construct()
    {
        parent :: __construct();
        $this->load->model('User_model');
    }
public function index()
{
    $data['Users'] = $this->User_model->see();
    $data['title'] = 'Users List | ABC Library';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/nav');
    $this->load->view('user/index', $data);
    $this->load->view('templates/footer');
}
    public function add()
    {
        $this->form_validation->set_rules('users_id', 'User Number', 'trim|required');
        $this->form_validation->set_rules('pword', 'User Password', 'trim|required');
        if($this->form_validation->run()){
            $data = array(
                'users_id'       =>$this->input->post('users_id'),   
                'pword'          =>$this->input->post('pword')
            );
            $result = $this->User_model->add($data);
            redirect('Login');
        }
    $this->load->view('user/add');

    }
}
