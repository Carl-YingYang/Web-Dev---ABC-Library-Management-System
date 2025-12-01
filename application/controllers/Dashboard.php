<?php

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if(!$this->session->userdata('usr_info'))
        redirect('Login');
    }
    
    public function index()
    {
        
        $this->load->view('templates/header');
        $this->load->view('templates/nav');
        $this->load->view('dashboard/index');
        $this->load->view('templates/footer');
    }
}