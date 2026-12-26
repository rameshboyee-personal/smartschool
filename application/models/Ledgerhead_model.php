<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Ledgerhead_model extends MY_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function get($id = null, $only_active = false)
    {
        $this->db->select('*')->from('ledger_heads');
        if ($only_active) {
            $this->db->where('is_active', 'yes');
        }
        if ($id !== null) {
            $this->db->where('id', $id);
            return $this->db->get()->row_array();
        }
        $this->db->order_by('head_name', 'ASC');
        return $this->db->get()->result_array();
    }

    public function add($data)
    {
        if (isset($data['id'])) {
            $this->db->where('id', $data['id']);
            $this->db->update('ledger_heads', $data);
            return $data['id'];
        }
        $this->db->insert('ledger_heads', $data);
        return $this->db->insert_id();
    }

    public function remove($id)
    {
        $this->db->where('id', $id);
        $this->db->delete('ledger_heads');
    }
}
