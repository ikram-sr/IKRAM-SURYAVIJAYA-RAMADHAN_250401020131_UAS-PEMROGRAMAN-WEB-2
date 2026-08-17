<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Books extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Book_model');
    }

    public function index()
    {
        $keyword = trim((string) $this->input->get('q', TRUE));
        $per_page = 6;
        $page = max(1, (int) $this->input->get('page', TRUE));
        $offset = ($page - 1) * $per_page;
        $total = $this->Book_model->count_filtered($keyword, FALSE);

        $config = array(
            'base_url' => site_url('admin/books'),
            'total_rows' => $total,
            'per_page' => $per_page,
            'page_query_string' => TRUE,
            'query_string_segment' => 'page',
            'use_page_numbers' => TRUE,
            'reuse_query_string' => TRUE,
            'num_links' => 2,
            'full_tag_open' => '<nav class="pagination" aria-label="Navigasi halaman">',
            'full_tag_close' => '</nav>',
            'first_link' => 'Awal', 'last_link' => 'Akhir',
            'prev_link' => '&larr;', 'next_link' => '&rarr;',
            'cur_tag_open' => '<span class="page-link active">', 'cur_tag_close' => '</span>',
            'num_tag_open' => '<span class="page-item">', 'num_tag_close' => '</span>',
            'prev_tag_open' => '<span class="page-item">', 'prev_tag_close' => '</span>',
            'next_tag_open' => '<span class="page-item">', 'next_tag_close' => '</span>',
            'first_tag_open' => '<span class="page-item">', 'first_tag_close' => '</span>',
            'last_tag_open' => '<span class="page-item">', 'last_tag_close' => '</span>',
            'attributes' => array('class' => 'page-link')
        );
        $this->pagination->initialize($config);

        $this->admin_view('admin/books/index', array(
            'page_title' => 'Koleksi Buku',
            'active_menu' => 'books',
            'keyword' => $keyword,
            'books' => $this->Book_model->get_filtered($keyword, $per_page, $offset, FALSE),
            'total' => $total,
            'pagination' => $this->pagination->create_links()
        ));
    }

    public function create()
    {
        $this->_rules();
        if ($this->form_validation->run() === TRUE) {
            $this->Book_model->insert($this->_payload());
            $this->session->set_flashdata('success', 'Buku berhasil ditambahkan ke koleksi.');
            redirect('admin/books');
        }
        $this->admin_view('admin/books/form', array(
            'page_title' => 'Tambah Buku',
            'active_menu' => 'books',
            'book' => NULL,
            'form_action' => site_url('admin/books/create')
        ));
    }

    public function edit($id)
    {
        $book = $this->Book_model->find((int) $id);
        if (!$book) show_404();
        $this->_rules($book->id);
        if ($this->form_validation->run() === TRUE) {
            $this->Book_model->update($book->id, $this->_payload());
            $this->session->set_flashdata('success', 'Perubahan buku berhasil disimpan.');
            redirect('admin/books');
        }
        $this->admin_view('admin/books/form', array(
            'page_title' => 'Edit Buku',
            'active_menu' => 'books',
            'book' => $book,
            'form_action' => site_url('admin/books/edit/' . $book->id)
        ));
    }

    public function delete($id)
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_error('Metode tidak diizinkan.', 405);
        }
        $book = $this->Book_model->find((int) $id);
        if (!$book) show_404();
        $this->Book_model->delete($book->id);
        $this->session->set_flashdata('success', 'Buku “' . $book->title . '” telah dihapus.');
        redirect('admin/books');
    }

    public function isbn_available($isbn, $id = NULL)
    {
        $isbn = trim((string) $isbn);
        if ($isbn === '') return TRUE;
        if ($this->Book_model->isbn_exists($isbn, $id ? (int) $id : NULL)) {
            $this->form_validation->set_message('isbn_available', 'ISBN tersebut sudah digunakan oleh buku lain.');
            return FALSE;
        }
        return TRUE;
    }

    private function _rules($id = NULL)
    {
        $year = (int) date('Y');
        $isbn_rule = 'trim|max_length[20]|callback_isbn_available' . ($id ? '[' . (int)$id . ']' : '');
        $this->form_validation->set_rules('title', 'Judul', 'required|trim|min_length[3]|max_length[180]');
        $this->form_validation->set_rules('author', 'Penulis', 'required|trim|min_length[2]|max_length[120]');
        $this->form_validation->set_rules('isbn', 'ISBN', $isbn_rule);
        $this->form_validation->set_rules('category', 'Kategori', 'required|trim|max_length[80]');
        $this->form_validation->set_rules('publisher', 'Penerbit', 'trim|max_length[120]');
        $this->form_validation->set_rules('published_year', 'Tahun terbit', 'required|integer|greater_than_equal_to[1000]|less_than_equal_to['.$year.']');
        $this->form_validation->set_rules('format', 'Format', 'required|in_list[PDF,EPUB,MOBI]');
        $this->form_validation->set_rules('pages', 'Jumlah halaman', 'required|integer|greater_than[0]|less_than[10000]');
        $this->form_validation->set_rules('status', 'Status', 'required|in_list[available,borrowed,archived]');
        $this->form_validation->set_rules('cover_theme', 'Tema sampul', 'required|in_list[forest,rust,navy,plum,slate,sand]');
        $this->form_validation->set_rules('synopsis', 'Sinopsis', 'trim|max_length[1200]');
        $this->form_validation->set_error_delimiters('<span class="field-error">', '</span>');
    }

    private function _payload()
    {
        $isbn = trim((string) $this->input->post('isbn', TRUE));
        return array(
            'title' => trim((string) $this->input->post('title', TRUE)),
            'author' => trim((string) $this->input->post('author', TRUE)),
            'isbn' => $isbn === '' ? NULL : $isbn,
            'category' => trim((string) $this->input->post('category', TRUE)),
            'publisher' => trim((string) $this->input->post('publisher', TRUE)),
            'published_year' => (int) $this->input->post('published_year', TRUE),
            'format' => $this->input->post('format', TRUE),
            'pages' => (int) $this->input->post('pages', TRUE),
            'status' => $this->input->post('status', TRUE),
            'cover_theme' => $this->input->post('cover_theme', TRUE),
            'synopsis' => trim((string) $this->input->post('synopsis', TRUE))
        );
    }
}
