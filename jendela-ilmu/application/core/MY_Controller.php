<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller
{
    protected $site_name = 'Jendela Ilmu';

    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
    }

    protected function view($view, $data = array())
    {
        $data['site_name'] = $this->site_name;
        $this->load->view($view, $data);
    }
}

class Admin_Controller extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('is_logged_in')) {
            $this->session->set_flashdata('warning', 'Silakan masuk untuk mengakses ruang admin.');
            $next = current_url();
            redirect('login?next=' . rawurlencode($next));
        }
    }

    protected function admin_view($view, $data = array())
    {
        $data['site_name'] = $this->site_name;
        $data['admin_name'] = $this->session->userdata('full_name');
        $this->load->view($view, $data);
    }
}
