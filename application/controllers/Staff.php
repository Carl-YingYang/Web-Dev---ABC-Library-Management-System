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
class Staff extends CI_Controller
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
        $this->load->model('Staff_model');
    }

    /**
     * Index method - Shows the list of all active staff members
     * URL: /staff/index
     */
public function index()
{
    // Load all staff from your model
    $data['Staff'] = $this->Staff_model->see();

    // Page title
    $data['title'] = 'Staff List | ABC Library';

    // Load the full page using templates
    $this->load->view('templates/header', $data);
    $this->load->view('templates/nav');
    $this->load->view('staff/index', $data);
    $this->load->view('templates/footer');
}

    /**
     * Add method - Handles addition of new staff members
     * URL: /staff/add
     */
    public function add()
    {
        // Set validation rules for each field
        // trim: removes whitespace | required: field must not be empty
        // $this->form_validation->set_rules('staff_id', 'Staff ID.', 'trim|required');
        $this->form_validation->set_rules('first_name', 'First Name.', 'trim|required');
        $this->form_validation->set_rules('last_name', 'Last Name.', 'trim|required');
        $this->form_validation->set_rules('position', 'Position', 'trim|required');
        $this->form_validation->set_rules('email', 'Email', 'trim|required');
        $this->form_validation->set_rules('created_by', 'Created By', 'trim|required');
        $this->form_validation->set_rules('date_created', 'date_created', 'trim|required');
       
        // Check if form validation passes
        if($this->form_validation->run()){
            // Create data array from form inputs
            $data = array(
                // 'staff_id'       =>$this->input->post('staff_id'),    // Get staff ID from form
                'first_name'     =>$this->input->post('first_name'),  // Get first name from form
                'last_name'      =>$this->input->post('last_name'),   // Get last name from form
                'position'       =>$this->input->post('position'),     // Get position from form
                'email'          =>$this->input->post('email'),  
                'created_by'          =>$this->input->post('created_by') ,
                'date_created'          =>$this->input->post('date_created')  ,     // Get email from form
            );
            // Add staff data to database
            $result = $this->Staff_model->add($data);
            // Redirect to staff list page after successful addition
            redirect('Staff');
        }

        // If validation fails or first time viewing, load the add form
        $this->load->view('templates/header');
        $this->load->view('templates/nav');
        $this->load->view('staff/add');
        $this->load->view('templates/footer');

    }
    /**
     * Update method - Handles updating existing staff information
     * URL: /staff/update/{id}
     * @param int $id - The ID of the staff member to update
     */
    public function update($id)
    {
        // Set validation rules for all fields in the update form
        $this->form_validation->set_rules('first_name', 'First Name.', 'trim|required');
        $this->form_validation->set_rules('last_name', 'Last Name.', 'trim|required');
        $this->form_validation->set_rules('position', 'Position', 'trim|required');
        $this->form_validation->set_rules('email', 'Email', 'trim|required');
        $this->form_validation->set_rules('updated_by', 'Updated by', 'trim|required');
        $this->form_validation->set_rules('date_updated', 'Date updated', 'trim|required');

        // Check if form validation passes
        if($this->form_validation->run()){
            // Create data array from form inputs
            $data = array(
                'staff_id'       =>$this->input->post('staff_id'),     // Get staff ID from form
                'first_name'     =>$this->input->post('first_name'),   // Get first name from form
                'last_name'      =>$this->input->post('last_name'),    // Get last name from form
                'position'       =>$this->input->post('position'),      // Get position from form
                'email'          =>$this->input->post('email'),         // Get email from form
                'updated_by'     =>$this->input->post('updated_by'),    // Get updater name from form
                'date_updated'   =>$this->input->post('date_updated')   // Get update date from form
            );
            // Update staff data in database
            $result = $this->Staff_model->update($id, $data);
            // Redirect to staff list page after successful update
            redirect('Staff');
        }
        // Get current staff data to display in form
        $data['staffs'] = $this->Staff_model->sees($id);
        // Load the update view with current staff data
        $this->load->view('templates/header');
        $this->load->view('templates/nav');
        $this->load->view('staff/update',$data);
        $this->load->view('templates/footer');

    }
    
    public function delete($id) 
    {
        $this->Staff_model->soft_delete($id);
        redirect('staff/index'); // balik sa staff list page
    }

    
    public function view($staff_id = null)
    {
        // Check if staff ID is provided
        if (!$staff_id) {
            redirect('staff');
            return;
        }
        
        // Use your existing sees() method to get staff details
        $data['staff'] = $this->Staff_model->sees($staff_id);
        
        // Check if staff exists
        if (!$data['staff']) {
            show_404();
            return;
        }
        
        // Load the view
        $this->load->view('templates/header');
        $this->load->view('templates/nav');
        $this->load->view('staff/staff_view', $data);
        $this->load->view('templates/footer');
    }
}