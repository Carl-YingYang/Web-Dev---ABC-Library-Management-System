<?php
/**
 * Staff Controller
 * 
 * This controller handles all staff-related operations including:
 * - Viewing all staff members
 * - Adding new staff
 * - Updating staff information
 * - Managing staff data
 */
class Members extends CI_controller
{
     /**
     * Constructor - Loads required models when controller is created
     */
    public function __construct()
    {
        parent :: __construct();
        if(!$this->session->userdata('usr_info'))
            redirect('Login');
        // Load the Staff model to interact with staff database table
        $this->load->model('Members_model');
    }
    /**
     * Index method - Shows the list of all active staff members
     * URL: /staff/index
     */
    public function index()
    {
        // Get all staff members from database using see() method
        $data['Member'] = $this->Members_model->see();

        $data['title'] = 'Member List | ABC Library';
        // Load the index view and pass staff data to it
        $this->load->view('templates/header', $data);
        $this->load->view('templates/nav');
        $this->load->view('members/index',$data);
        $this->load->view('templates/footer');
    }
    /**
     * Add method - Handles addition of new staff members
     * URL: /staff/add
     */
public function add()
{
    // Set validation rules for each field
    // $this->form_validation->set_rules('member_id', 'Member ID', 'trim|required');
    $this->form_validation->set_rules('first_name', 'First Name', 'trim|required');
    $this->form_validation->set_rules('last_name', 'Last Name', 'trim|required');
    $this->form_validation->set_rules('email', 'Email', 'trim|required');
    $this->form_validation->set_rules('phone_number', 'Phone No.', 'trim|required');
    $this->form_validation->set_rules('address', 'Address', 'trim|required');
    $this->form_validation->set_rules('created_by', 'Created By', 'trim|required');
    $this->form_validation->set_rules('date_created', 'Date Created', 'trim|required');
    
    // Check if form validation passes
    if($this->form_validation->run()){

        $data = array(
            // 'member_id'         =>$this->input->post('member_id'), // ADD THIS LINE
            'first_name'        =>$this->input->post('first_name'),
            'last_name'         =>$this->input->post('last_name'),
            'email'             =>$this->input->post('email'),
            'phone_number'      =>$this->input->post('phone_number'),
            'address'           =>$this->input->post('address'),
            'created_by'        =>$this->input->post('created_by'),
            'date_created'      =>$this->input->post('date_created'),
        );
    $result = $this->Members_model->add($data);
    redirect('Members');
    }
    $this->load->view('templates/header');
    $this->load->view('templates/nav');
    $this->load->view('members/add');
    $this->load->view('templates/footer');
}
     public function update($id)
    {
        // Set validation rules for all fields in the update form
        $this->form_validation->set_rules('first_name', 'First Name', 'trim|required');
        $this->form_validation->set_rules('last_name', 'Last Name', 'trim|required');
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
        $this->form_validation->set_rules('phone_number', 'Phone No.', 'trim|required');
        $this->form_validation->set_rules('address', 'Address', 'trim|required');
        // Check if form validation passes
        if($this->form_validation->run()){
            // Create data array from form inputs
            $data = array(
                'first_name'        =>$this->input->post('first_name'),
                'last_name'         =>$this->input->post('last_name'),
                'email'             =>$this->input->post('email'),
                'phone_number'      =>$this->input->post('phone_number'),
                'address'           =>$this->input->post('address')
            );
            // Update members data in database
            $result = $this->Members_model->update($id, $data);
            // Redirect to staff list page after successful update
            redirect('Members');
        }
        // Get current members data to display in form
        $data['members'] = $this->Members_model->sees($id);
        // Load the update view with current members data

        $this->load->view('templates/header');
        $this->load->view('templates/nav');
        $this->load->view('members/update',$data);
        $this->load->view('templates/footer');
    }

    public function delete($id) 
    {
        $this->Members_model->soft_delete($id);
        redirect('members/index');
    }

    public function view($member_id = null)
{
    // Check if staff ID is provided
    if (!$member_id) {
        redirect('members');
        return;
    }
    
    // Use your existing sees() method to get staff details
    $data['member'] = $this->Members_model->sees($member_id);
    
    if (!$data['member']) {
        show_404();
        return;
    }
    
    // Load the view

    $this->load->view('templates/header');
    $this->load->view('templates/nav');
    $this->load->view('members/members_view', $data);
    $this->load->view('templates/footer');
}
}