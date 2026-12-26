<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Ledgersubhead_model extends MY_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function get($id = null, $only_active = false)
    {
        $this->db->select('ledger_sub_heads.*, ledger_heads.head_name')
            ->from('ledger_sub_heads')
            ->join('ledger_heads', 'ledger_heads.id = ledger_sub_heads.ledger_head_id', 'left');

        if ($only_active) {
            $this->db->where('ledger_sub_heads.is_active', 'yes');
        }

        if ($id !== null) {
            $this->db->where('ledger_sub_heads.id', (int) $id);
            return $this->db->get()->row_array();
        }

        $this->db->order_by('ledger_heads.head_name', 'ASC');
        $this->db->order_by('ledger_sub_heads.sub_head_name', 'ASC');
        return $this->db->get()->result_array();
    }

    public function getByHead($ledger_head_id, $only_active = true)
    {
        $this->db->select('id, ledger_head_id, sub_head_name')
            ->from('ledger_sub_heads')
            ->where('ledger_head_id', (int) $ledger_head_id);

        if ($only_active) {
            $this->db->where('is_active', 'yes');
        }

        $this->db->order_by('sub_head_name', 'ASC');
        return $this->db->get()->result_array();
    }

    public function add($data)
    {
        if (isset($data['id'])) {
            $this->db->where('id', (int) $data['id']);
            $this->db->update('ledger_sub_heads', $data);
            return $data['id'];
        }
        $this->db->insert('ledger_sub_heads', $data);
        return $this->db->insert_id();
    }

    public function remove($id)
    {
        $this->db->where('id', (int) $id);
        $this->db->delete('ledger_sub_heads');
    }
}
