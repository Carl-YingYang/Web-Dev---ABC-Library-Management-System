<?php

    class Members_model extends CI_Model
    {
        public function __construct()
        {
            parent:: __construct();
            $this->table ='members';
        }
        // $data is variable na gagamitin  
        public function add($data)
        {
            $this->db->insert($this->table,$data);
            return true;
        }
        public function see()
        {
            $where = array(
                'is_deleted' => 0
            );
            $query = $this->db->get_where($this->table,$where);
            return $query->result();
            
        }
        public function sees($id)
        {
            // Get active staff member with matching ID
            $where = array(
                'is_deleted' => 0,
                'member_id' => $id
            );
            // Get the record from database
            $query = $this->db->get_where($this->table, $where);
            // Return single row as object
            return $query->row();
        }

        /**
         * Update  member information
         * @param string $id - The member_id to update
         * @param array $data - New member information to update
         * @return boolean - Returns true after successful update
         */
        public function update($id, $data)
        {
            // Set which record to update
            $this->db->where('member_id', $id);
            // Update the record with new data
            $this->db->update($this->table, $data);
            return true;
        }
        ## softdelete function
        public function soft_delete($id) {
    $data = [
        'is_deleted' => 1,

    ];
    $this->db->where('member_id', $id);
    $this->db->update('members', $data);
}

    }