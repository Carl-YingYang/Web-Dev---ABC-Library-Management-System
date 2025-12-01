<?php

class Details extends CI_controller
{
    public function __construct()
    {
        parent :: __construct();
        if(!$this->session->userdata('usr_info'))
            redirect('Login');

        $this->load->model('Details_model');
    }
    public function index()
    {
        $data['Details'] = $this->Details_model->see();

        $data['title'] = 'Details List | ABC Library';
        // Load the index view and pass staff data to it
        $this->load->view('templates/header', $data);
        $this->load->view('templates/nav');
        $this->load->view('details/index',$data);
        $this->load->view('templates/footer');
    }
    public function add()
    {
        $this->form_validation->set_rules('title', 'Title', 'trim|required');
        $this->form_validation->set_rules('author', 'Author', 'trim|required');
        $this->form_validation->set_rules('publisher', 'Publisher', 'trim|required');
        $this->form_validation->set_rules('category', 'Category', 'trim|required');
        $this->form_validation->set_rules('total_copies', 'Available Copies', 'trim|required');
        $this->form_validation->set_rules('available_copies', 'Total Copies', 'trim|required');
        $this->form_validation->set_rules('created_by', 'Created By', 'trim|required');
        $this->form_validation->set_rules('date_created', 'Date Created', 'trim|required');
       
        if($this->form_validation->run()){

            $data = array(
                'title'   =>$this->input->post('title'),
                'author'     =>$this->input->post('author'),
                'publisher'    =>$this->input->post('publisher'),
                'category'          =>$this->input->post('category'),
                'total_copies'         =>$this->input->post('total_copies'),
                'available_copies'         =>$this->input->post('available_copies'),
                'created_by'           =>$this->input->post('created_by'),
                'date_created'           =>$this->input->post('date_created')  
            );
        $result = $this->Details_model->add($data);
        redirect('Details');
        }
        $this->load->view('templates/header');
        $this->load->view('templates/nav');
        $this->load->view('details/add');
        $this->load->view('templates/footer');
    }
        public function update($id)
        {
            $this->form_validation->set_rules('title', 'Title', 'trim|required');
            $this->form_validation->set_rules('author', 'Author', 'trim|required');
            $this->form_validation->set_rules('publisher', 'Publisher', 'trim|required');
            $this->form_validation->set_rules('category', 'Category', 'trim|required');
            $this->form_validation->set_rules('total_copies', 'Available Copies', 'trim|required');
            $this->form_validation->set_rules('available_copies', 'Total Copies', 'trim|required');
            
            
            if($this->form_validation->run()){
                $data = array(
                    'title'   =>$this->input->post('title'),
                    'author'     =>$this->input->post('author'),
                    'publisher'    =>$this->input->post('publisher'),
                    'category'          =>$this->input->post('category'),
                    'total_copies'         =>$this->input->post('total_copies'),
                    'available_copies'         =>$this->input->post('available_copies') ,
                      
                );
            $result = $this->Details_model->update($id, $data);
            redirect('Details');
            }
            $data['details'] = $this->Details_model->sees($id);
            $this->load->view('templates/header');
            $this->load->view('templates/nav');
            $this->load->view('details/update',$data);
            $this->load->view('templates/footer');
        }
    public function delete($id) 
    {
        $this->Details_model->soft_delete($id);
        redirect('details/index');
    }

    public function view($book_id = null)
{
    // Check if staff ID is provided
    if (!$book_id) {
        redirect('details');
        return;
    }
    
    // Use your existing sees() method to get staff details
    $data['detail'] = $this->Details_model->sees($book_id);
    
    if (!$data['detail']) {
        show_404();
        return;
    }
    
    // Load the view

    $this->load->view('templates/header');
    $this->load->view('templates/nav');
    $this->load->view('details/details_view', $data);
    $this->load->view('templates/footer');
}
}