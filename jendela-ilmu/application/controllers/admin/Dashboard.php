<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Book_model');
    }

    public function index()
    {
        $data = array(
            'page_title'     => 'Ringkasan Perpustakaan',
            'active_menu'    => 'dashboard',
            'book_count'     => $this->Book_model->count_all(),
            'available_count'=> $this->Book_model->count_by_status('available'),
            'archive_count'  => $this->Book_model->count_by_status('archived'),
            'category_count' => $this->Book_model->count_categories(),
            'latest_books'   => $this->Book_model->latest(5),
            'categories'     => $this->Book_model->top_categories(5)
        );
        $this->admin_view('admin/dashboard', $data);
    }
}
