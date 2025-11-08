<?php
class Unggah extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper(array('form'));
    }
    public function index() {
        $this->load->view('/upload/form', array('error' => ''));
    }

    public function do_upload() {
        $dir = $this->input->post('dir');
        $config = array(
            'upload_path' => './file/images/' . $dir . '/thumb/',
            'allowed_types' => 'jpg',
            'file_name' => 'gambar',
        );
        
        $this->load->library('upload', $config);

        if(! $this->upload->do_upload('upload_gambar')) {
            $error = array('error' => $this->upload->display_errors());
            $this->load->view('/upload/form', $error);
        } else {
            $data = array('upload_data' => $this->upload->data());
            echo 'Upload berhasil';
        }
    }
}