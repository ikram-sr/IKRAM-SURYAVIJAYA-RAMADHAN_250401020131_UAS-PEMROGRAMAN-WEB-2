<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Catalog extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Book_model');
    }

    public function index()
    {
        $keyword = trim((string) $this->input->get('q', TRUE));
        $per_page = 8;
        $page = max(1, (int) $this->input->get('page', TRUE));
        $offset = ($page - 1) * $per_page;

        $total = $this->Book_model->count_filtered($keyword, TRUE);
        $this->_pagination('catalog', $total, $per_page);

        $data = array(
            'page_title' => 'Katalog Buku Digital',
            'keyword'    => $keyword,
            'books'      => $this->Book_model->get_filtered($keyword, $per_page, $offset, TRUE),
            'total'      => $total,
            'pagination' => $this->pagination->create_links(),
            'categories' => $this->Book_model->top_categories(6)
        );
        $this->view('catalog/index', $data);
    }

    public function detail($id)
    {
        $book = $this->Book_model->find((int) $id);
        if (!$book) show_404();
        $this->view('catalog/detail', array(
            'page_title' => $book->title,
            'book' => $book
        ));
    }

    private function _pagination($segment, $total, $per_page)
    {
        $config = array();
        $config['base_url'] = site_url($segment);
        $config['total_rows'] = $total;
        $config['per_page'] = $per_page;
        $config['page_query_string'] = TRUE;
        $config['query_string_segment'] = 'page';
        $config['use_page_numbers'] = TRUE;
        $config['reuse_query_string'] = TRUE;
        $config['num_links'] = 2;
        $config['full_tag_open'] = '<nav class="pagination" aria-label="Navigasi halaman">';
        $config['full_tag_close'] = '</nav>';
        $config['first_link'] = 'Awal';
        $config['last_link'] = 'Akhir';
        $config['prev_link'] = '&larr;';
        $config['next_link'] = '&rarr;';
        $config['cur_tag_open'] = '<span class="page-link active">';
        $config['cur_tag_close'] = '</span>';
        $config['num_tag_open'] = '<span class="page-item">';
        $config['num_tag_close'] = '</span>';
        $config['prev_tag_open'] = '<span class="page-item">';
        $config['prev_tag_close'] = '</span>';
        $config['next_tag_open'] = '<span class="page-item">';
        $config['next_tag_close'] = '</span>';
        $config['first_tag_open'] = '<span class="page-item">';
        $config['first_tag_close'] = '</span>';
        $config['last_tag_open'] = '<span class="page-item">';
        $config['last_tag_close'] = '</span>';
        $config['attributes'] = array('class' => 'page-link');
        $this->pagination->initialize($config);
    }
}
