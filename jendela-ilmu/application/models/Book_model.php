<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Book_model extends CI_Model
{
    private $table = 'books';

    private function apply_search($keyword)
    {
        if ($keyword !== '') {
            $this->db->group_start()
                ->like('title', $keyword)
                ->or_like('author', $keyword)
                ->or_like('isbn', $keyword)
                ->or_like('category', $keyword)
                ->or_like('publisher', $keyword)
            ->group_end();
        }
    }

    public function get_filtered($keyword, $limit, $offset, $public_only = FALSE)
    {
        $this->db->from($this->table);
        if ($public_only) $this->db->where('status !=', 'archived');
        $this->apply_search($keyword);
        return $this->db->order_by('created_at', 'DESC')
            ->limit((int)$limit, (int)$offset)
            ->get()->result();
    }

    public function count_filtered($keyword, $public_only = FALSE)
    {
        $this->db->from($this->table);
        if ($public_only) $this->db->where('status !=', 'archived');
        $this->apply_search($keyword);
        return (int) $this->db->count_all_results();
    }

    public function find($id)
    {
        return $this->db->where('id', (int)$id)->get($this->table)->row();
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data)
    {
        return $this->db->where('id', (int)$id)->update($this->table, $data);
    }

    public function delete($id)
    {
        return $this->db->where('id', (int)$id)->delete($this->table);
    }

    public function isbn_exists($isbn, $except_id = NULL)
    {
        $this->db->from($this->table)->where('isbn', $isbn);
        if ($except_id !== NULL) $this->db->where('id !=', (int)$except_id);
        return $this->db->count_all_results() > 0;
    }

    public function count_all()
    {
        return (int) $this->db->count_all($this->table);
    }

    public function count_by_status($status)
    {
        return (int) $this->db->where('status', $status)->from($this->table)->count_all_results();
    }

    public function count_categories()
    {
        $row = $this->db->select('COUNT(DISTINCT category) AS total', FALSE)->get($this->table)->row();
        return $row ? (int)$row->total : 0;
    }

    public function latest($limit = 5)
    {
        return $this->db->order_by('created_at', 'DESC')->limit((int)$limit)->get($this->table)->result();
    }

    public function top_categories($limit = 6)
    {
        return $this->db->select('category, COUNT(*) AS total')
            ->from($this->table)
            ->group_by('category')
            ->order_by('total', 'DESC')
            ->order_by('category', 'ASC')
            ->limit((int)$limit)
            ->get()->result();
    }
}
