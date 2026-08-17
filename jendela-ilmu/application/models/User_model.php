<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model
{
    private $table = 'library_users';

    public function find_by_username($username)
    {
        return $this->db->where('username', $username)->get($this->table)->row();
    }
}
