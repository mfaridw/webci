<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Tampilan extends CI_Controller {
    public function __construct() {
        parent::__construct();
        // load model
        // load helper
        // load library
        // $this->load->library(array('session'));
    }

    public function index() {
        $datas = array(
            'title' => 'mfaridw',
            'description' => 'Situs pribadi milik mfaridw',
            'keyword' => 'crud',
            'namaweb' => 'mfaridw',
            'hakcipta' => '2025 mfaridw',
            'telp' => '021-000000',
        );

        $data = array(
            'head' => array(

                'title' => 'mfaridw',
                'description' => 'Situs pribadi milik mfaridw',
                'keyword' => 'CRUD',
                'namaweb' => 'mfaridw'
            ),
            'footer' => array(
                'hakcipta' => '2025 mfaridw',
                'telp' => '021-000000'
            ),
            'brt' => array(
                'id' => 1,
                'title' => 'Judul Berita',
                'image_path' => 'gambar.jpg',
                'timestamp' => '09-09-2018',
                'fullname' => 'Mochammad Farid Wajdi',
                'tek' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Officia possimus ipsum error doloribus odit ratione, beatae porro ducimus sit? Quasi in a tempore repellat repellendus maxime ipsum, esse veritatis non?',
                'category' => 'programming'
            ),
            'art' => array(
                'id' => 1,
                'title' => 'Judul Berita',
                'image_path' => 'gambar.jpg',
                'timestamp' => '09-09-2018',
                'fullname' => 'Mochammad Farid Wajdi',
                'tek' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Officia possimus ipsum error doloribus odit ratione, beatae porro ducimus sit? Quasi in a tempore repellat repellendus maxime ipsum, esse veritatis non?',
                'category' => 'programming'
            ),
            'agn' => array(
                'mulai' => '08-09-2018',
                'id' => 1,
                'title' => 'Judul Berita',
                // 'image_path' => 'gambar.jpg',
                'timestamp' => '09-09-2018',
                'fullname' => 'Mochammad Farid Wajdi',
                'tek' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Officia possimus ipsum error doloribus odit ratione, beatae porro ducimus sit? Quasi in a tempore repellat repellendus maxime ipsum, esse veritatis non?',
                // 'category' => 'programming'
                'selesai' => '09-09-2018',
                'lokasi' => 'Indonesia'
            ),
            'dnd' => array(
                'ext' => '.jpg',
                'type' => '.jepeg',
                'id' => 1,
                'title' => 'Judul Download',
                // 'image_path' => 'gambar.jpg',
                'timestamp' => '09-09-2018',
                'fullname' => 'Mochammad Farid Wajdi',
                'tek' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Officia possimus ipsum error doloribus odit ratione, beatae porro ducimus sit? Quasi in a tempore repellat repellendus maxime ipsum, esse veritatis non?',
                'category' => 'programming'
            ),
            'news_slider' => array(
                'id' => 1,
                'title' => 'Judul Berita',
                'image_path' => 'gambar.jpg',
                'timestamp' => '09-09-2018',
                'fullname' => 'Mochammad Farid Wajdi',
                'tek' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Officia possimus ipsum error doloribus odit ratione, beatae porro ducimus sit? Quasi in a tempore repellat repellendus maxime ipsum, esse veritatis non?',
                'category' => 'programming'
            )
        );

        // $data['title'] = '';
        // $data['keyword'] = '';
        // $data['description'] = '';

        $this->load->helper('html');
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('tampilan/index', $data);
        $this->load->view('templates/footer', $data);
    }

    public function ubh($id) {
        $this->load->library(array('form_validation'));

        $this->validation->set_rules('namaweb', 'Nama web', 'required|max_length[50]');
        $this->validation->set_rules('hakcipta', 'Hak cipta', 'required|max_length[50]');
        $this->validation->set_rules('telp', 'Nomor telepon', 'required|max_length[30]');
        $this->validation->set_rules('term', 'Term', 'required');
        $this->validation->set_rules('privasi', 'Privasi', 'required');


        $namaweb = $this->input->post['namaweb'];
        $hakcipta = $this->input->post['hakcipta'];
        $telp = $this->input->post['telp'];
        $term = $this->input->post['term'];
        $privasi = $this->input->post['privasi'];

        $run_validation = $this->validation->run();

        if ( ! $run_validation) { 
            return $this->load->view('tampilan/ubah');
        } else {
            return $this->load->view('tampilan/berhasil');
        }

        // user request tampilan/ubah/id
        // program menampilkan form
        // user memasukkan dan mengirim input
        // program memvalidasi input
        // jika input tervalidasi:
        //      program mengarahkan ke halaman lainnya
        // jika input tidak tervalidasi:
        //      program mengembalikan ke halaman form beserta input yang baru saja dimaskukan

        
    }

}