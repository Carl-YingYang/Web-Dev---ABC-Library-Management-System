<?php
/**
 * Staff Model
 * 
 * This model handles all database operations for staff members including:
 * - Adding new staff
 * - Retrieving staff information
 * - Updating staff details
 * - Soft deletion of staff records
 */
    class Staff_model extends CI_Model
    {
        /**
         * Constructor - Sets up the model with the table name
         */
        public function __construct()
        {
            parent:: __construct();
            // Define the database table name
            $this->table = 'staff';
        }

        /**
         * Add new staff member to database
         * @param array $data - Contains staff information (staff_id, first_name, last_name, etc.)
         * @return boolean - Returns true after successful insertion
         */
        public function add($data)
        {
            // Insert new record into staff table
            $this->db->insert($this->table, $data);
            return true;
        }

        /**
         * Get all active staff members
         * @return array - Returns array of staff objects
         */
        public function see()
        {
            // Only get staff that aren't deleted (is_deleted = 0)
            $where = array(
                'is_deleted' => 0
            );
            // Get all matching records from database
            $query = $this->db->get_where($this->table, $where);
            // Return array of results
            return $query->result();
        }

        /**
         * Get single staff member by ID
         * @param string $id - The staff_id to look up
         * @return object - Returns single staff member object
         */
        public function sees($id)
        {
            // Get active staff member with matching ID
            $where = array(
                'is_deleted' => 0,
                'staff_id' => $id
            );
            // Get the record from database
            $query = $this->db->get_where($this->table, $where);
            // Return single row as object
            return $query->row();
        }

        /**
         * Update staff member information 
         * @param string $id - The staff_id to update
         * @param array $data - New staff information to update
         * @return boolean - Returns true after successful update
         */
        public function update($id, $data)
        {
            // Set which record to update
            $this->db->where('staff_id', $id);
            // Update the record with new data
            $this->db->update($this->table, $data);
            return true;
        }
        public function soft_delete($id) {
    $data = [
        'is_deleted' => 1,        
        'deleted_by' => 'system' // or kung sino yung naka-login
    ];

    $this->db->where('staff_id', $id);
    $this->db->update('staff', $data);
}
    }