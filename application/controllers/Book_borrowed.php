<?php

class Book_borrowed extends CI_Controller
{
    public function __construct()
    {
        parent :: __construct();
        if(!$this->session->userdata('usr_info'))
            redirect('Login');
        $this->load->model('Books_borrowed_model');
    }
    public function index()
    {
        $data['bookborrowed'] = $this->Books_borrowed_model->see();
        

     // Load the full page using templates
    $this->load->view('templates/header', $data);
    $this->load->view('templates/nav');
    $this->load->view('bookborrowed/index',$data);;
    $this->load->view('templates/footer');
    }

    public function add()
    {
        $this->form_validation->set_rules('book_id', 'Book ID', 'trim|required');
        $this->form_validation->set_rules('member_id', 'Members ID', 'trim|required');
        $this->form_validation->set_rules('staff_id', 'Staff ID', 'trim|required');
        $this->form_validation->set_rules('borrow_date', 'Borrow Date', 'trim|required');
        $this->form_validation->set_rules('status', 'Status of Books', 'trim|required');

       
        if($this->form_validation->run()){
            $data = array(
                'book_id'         =>$this->input->post('book_id'),
                'member_id'       =>$this->input->post('member_id'),
                'staff_id'        =>$this->input->post('staff_id'),
                'borrow_date'     =>$this->input->post('borrow_date'),
                'status'          =>$this->input->post('status')

            );
            $result = $this->Books_borrowed_model->add($data);
            redirect('Book_borrowed');
        }
        

        $this->load->view('templates/header');
        $this->load->view('templates/nav');
        $this->load->view('bookborrowed/add');
        $this->load->view('templates/footer');
    }

    public function update($id = NULL)
    {
        if($id === NULL) {
            redirect('Book_borrowed');
        }

        $this->form_validation->set_rules('book_id', 'Book ID', 'trim|required');
        $this->form_validation->set_rules('member_id', 'Members ID', 'trim|required');
        $this->form_validation->set_rules('staff_id', 'Staff ID', 'trim|required');
        $this->form_validation->set_rules('borrow_date', 'Borrow Date', 'trim|required');
        $this->form_validation->set_rules('status', 'Status of Books', 'trim|required');
        
            
        if($this->form_validation->run()){
            $data = array(
                    'book_id'         =>$this->input->post('book_id'),
                    'member_id'          =>$this->input->post('member_id'),
                    'staff_id'              =>$this->input->post('staff_id'),
                    'borrow_date'       =>$this->input->post('borrow_date'),
                    'status'            =>$this->input->post('status')
                );
            $result = $this->Books_borrowed_model->update($id, $data);
            redirect('Book_borrowed');
        }
            $data['bookborrowed'] = $this->Books_borrowed_model->sees($id);

            

        $this->load->view('templates/header');
        $this->load->view('templates/nav');
        $this->load->view('bookborrowed/update',$data);
        $this->load->view('templates/footer');
    }
    public function delete($id) 
    {
        $this->Books_borrowed_model->soft_delete($id);
        redirect('Book_borrowed');
    }

    public function view($loan_id = null)
    {
        // Check if staff ID is provided
        if (!$loan_id) {
            redirect('bookborrowed');
            return;
        }
        
        // Use your existing sees() method to get staff bookborroweds
        $data['bookborrowed'] = $this->Books_borrowed_model->sees($loan_id);
        
        // If no bookborroweds found, show 404
        
        if (!$data['bookborrowed']) {
            show_404();
            return;
        }
        
        // Load the view

        $this->load->view('templates/header');
        $this->load->view('templates/nav');
        $this->load->view('bookborrowed/bookborrowed_view', $data);
        $this->load->view('templates/footer');
    }

}