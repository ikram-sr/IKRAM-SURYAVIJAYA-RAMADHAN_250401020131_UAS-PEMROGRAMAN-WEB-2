<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
    }

    public function login()
    {
        if ($this->session->userdata('is_logged_in')) {
            redirect('admin');
        }

        $this->form_validation->set_rules('username', 'Username', 'required|trim|max_length[50]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]|max_length[72]');
        $this->form_validation->set_error_delimiters('<span class="field-error">', '</span>');

        if ($this->form_validation->run() === TRUE) {
            $username = $this->input->post('username', TRUE);
            $password = (string) $this->input->post('password');
            $user = $this->User_model->find_by_username($username);

            if ($user && password_verify($password, $user->password_hash)) {
                $this->session->sess_regenerate(TRUE);
                $this->session->set_userdata(array(
                    'user_id'      => (int) $user->id,
                    'username'     => $user->username,
                    'full_name'    => $user->full_name,
                    'is_logged_in' => TRUE
                ));
                $this->session->set_flashdata('success', 'Selamat datang kembali, ' . $user->full_name . '.');

                $next = $this->input->get('next', TRUE);
                if ($next && strpos($next, base_url()) === 0) {
                    redirect($next);
                }
                redirect('admin');
            }
            $data['login_error'] = 'Username atau password tidak sesuai.';
        }

        $data['page_title'] = 'Masuk ke Ruang Admin';
        $this->view('auth/login', isset($data) ? $data : array());
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('login');
    }
}
