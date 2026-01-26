<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ortu_model extends CI_Model{
    private $_table = "ortu";

    public function get_all(){
        $query = $this->db->get($this->_table);
        return $query->result_array();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where($this->_table, ['id_ortu' => $id])->row_array();
    }

    public function tambah($data)
    {
        $this->db->insert($this->_table, $data);
        return ($this->db->affected_rows() != 1) ? false : true;
    }

    public function update($id, $data)
    {
        $this->db->where('id_ortu', $id);
        return $this->db->update($this->_table, $data);
    }

    public function hapus($id)
    {
        $this->db->where('id_ortu', $id);
        return $this->db->delete($this->_table);
    }
}
