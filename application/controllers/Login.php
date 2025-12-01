<?php

class Login extends CI_Controller
{
    public function __Construct()
    {
        parent :: __Construct();
        $this->load->model('Login_model');
    }
    public function index()
    {
        $this->load->view('login/index');
    }

    public function login() 
    {
        $this->form_validation->set_rules('users_id', 'User Number', 'trim|required');
        // $this->form_validation->set_rules('pword', 'Password', 'trim|required');

        if($this->form_validation->run()){
            
            $data = array(
                'users_id'   => $this->input->post('users_id'),
                'pword'      => $this->input->post('pword'),
                'is_deleted' => 0
            );
            
            $result = $this->Login_model->login($data);
            
            if($result) {
                $this->session->set_userdata('usr_info', $result);
                redirect('dashboard');
            } else {
                $this->session->set_flashdata('err', 'Invalid username or password');
                redirect('login');
            }
        }
        else
        {
            $this->session->set_flashdata('err', validation_errors());
            redirect('Login');
        }

        // $this->load->view('login/index');
        // $this->load->view('templates/footer');
    }
    public function logout() 
    {
        $this->session->unset_userdata('usr_info');
        $this->session->sess_destroy();
        redirect('Login');
    }
}