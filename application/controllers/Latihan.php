<?php
class Latihan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        //Memuat model Latihan_model sesuai instruksi buku (Bab 2)
        $this->load->model('latihan_model');
    }

    public function index()
    {
        $this->load->view('latihan/viewlatihan');
    }

    public function kedua()
    {
        echo 'Fungsi kedua';
    }
}
