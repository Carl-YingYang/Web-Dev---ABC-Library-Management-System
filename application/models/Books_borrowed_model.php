<?php

class Books_borrowed_model extends CI_Model
{
    public function __construct()
    {
        parent:: __construct();
        $this->table ='books_borrowed';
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
    public function update($id,$data)
    {
        $this->db->where('loan_id',$id);  
        $this->db->update($this->table,$data);
        return true;
    }

    /**
     * Get single borrowed book record by ID
     * @param int $id - The record ID to look up
     * @return object - Returns single borrowed book record object
     */
    public function sees($id)
    {
        $where = array(
            'is_deleted' => 0,
            'loan_id' => $id  
        );
        $query = $this->db->get_where($this->table, $where);
        return $query->row();
    }
    public function soft_delete($id) {
    $data = [
        'is_deleted' => 1,
    ];
    $this->db->where('loan_id', $id);
    $this->db->update('books_borrowed', $data);
}
}