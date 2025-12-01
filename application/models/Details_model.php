<?php

    class Details_model extends CI_Model
    {
        public function __construct()
        {
            parent:: __construct();
            $this->table ='book_details';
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
            $where = array(
                'is_deleted' => 0,
                'book_id' => $id
            );
            $query = $this->db->get_where($this->table,$where);
            return $query->row();
        }
        public function update($id,$data)
        {
            
            $this->db->where('book_id',$id);
            $this->db->update($this->table,$data);
            return true;
        }
        public function soft_delete($id) {
    $data = [
        'is_deleted' => 1,
    ];
    $this->db->where('book_id', $id);
    $this->db->update('book_details', $data);
}
    }