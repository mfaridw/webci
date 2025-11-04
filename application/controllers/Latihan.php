<?php
class Latihan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        //Memuat model Latihan_model sesuai instruksi buku (Bab 2)
        $this->load->model('latihan_model');
    }

    // Fungsi Select sesuai Contoh 2 Bab 2
    public function index()
    {
        $query = $this->db->get('namatabel');
        var_dump($query->result_array());
        $this->load->view('latihan/viewlatihan');
    }

    public function kedua()
    {
        echo 'Fungsi kedua';
    }
}
