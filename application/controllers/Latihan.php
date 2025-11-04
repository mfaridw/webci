<?php
class Latihan extends CI_Controller
{
    public function index()
    {
        $this->load->view('latihan/viewlatihan');
    }

    public function kedua()
    {
        echo 'Fungsi kedua';
    }
}
