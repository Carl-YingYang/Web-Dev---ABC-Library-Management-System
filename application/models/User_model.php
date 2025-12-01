<?php
    class User_model extends CI_Model
    {
        public function __construct()
        {
            parent:: __construct();
            $this->table = 'users';
        }
        public function add($data)
        {
            $this->db->insert($this->table, $data);
            return true;
        }
        public function see()
        {
            $this->db->where('is_deleted', 0);
            // FIXED: Select both columns now
            $this->db->select('users_id, pword');
            $query = $this->db->get($this->table);
            
            if ($query->num_rows() > 0) {
                return $query->result();
            }
            return array();
        }
        // public function sees($id)
        // {
        //     $where = array(
        //         'is_deleted' => 0,
        //         'staff_id' => $id
        //     );
        //     $query = $this->db->get_where($this->table, $where);
        //     return $query->row();
        // }
        public function update($id, $data)
        {
            $this->db->where('users_id', $id);
            $this->db->update($this->table, $data);
            return true;
        }
    }