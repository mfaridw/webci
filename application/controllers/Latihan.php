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

        // Tabel 2.1 Penulisan menggunakan query builder

        // SELECT * FROM `namatabel`;
        $query = $this->db->get('namatabel');

        // SELECT `id`, `judul`, `tanggal` FROM `namatabel`;
        $this->db->select('id, judul, tanggal');
        $query = $this->db->get('namatabel');
        var_dump($query->result_array());

        // SELECT `id`, `judul`, `tanggal` FROM `namatabel`;
        $this->db->select('id, judul, tanggal');
        $this->db->from('namatabel');
        $query = $this->db->get();
        var_dump($query->result_array());

        // SELECT * FROM `namatabel` JOIN user ON `user`.`id` = `namatabel`.`id`
        $this->db->select('*');
        $this->db->from('namatabel');
        $this->db->join('user', 'user.id = namatabel.id');
        $query = $this->db->get();
        var_dump($query->result_array());

        // WHERE `judul` LIKE '%abc%' ESCAPE '!';
        $this->db->like('judul', 'abc');

        // WHERE `judul` LIKE '%abc%' AND `body` LIKE '%abc%' ESCAPE '!';
        $this->db->like('judul', 'abc');
        $this->db->like('body', 'abc');

        // WHERE `judul` LIKE '%abc%' OR `body` LIKE '%abc%' ESCAPE '!';
        $this->db->like('judul', 'abc');
        $this->db->or_like('judul', 'abc');

        // WHERE `judul` NOT LIKE '%abc%' ESCAPE '!';
        $this->db->not_like('judul', 'abc');

        // WHERE `judul` LIKE '%abc%' OR `body` NOT LIKE '%abc%' ESCAPE '!';
        $this->db->like('judul', 'abc');
        $this->db->or_not_like('body', 'abc');

        // GROUP BY `judul`;
        $this->db->group_by('judul');

        // GROUP BY `judul`, tanggal;
        $this->db->group_by(array('judul', 'tanggal'));

        // ORDER BY `judul` DESC;
        $this->db->order_by('judul', 'DESC');

        // ORDER BY `judul` DESC, `nama` ASC;
        $this->db->order_by('judul DESC, nama ASC');

        // ORDER BY RAND();
        $this->db->order_by('judul', 'RANDOM');

        // LIMIT 50;
        $this->db->limit(50);
    }

    public function kedua()
    {
        echo 'Fungsi kedua';
    }

    // Fungsi Insert sesuai contoh 2 Bab 2
    public function tambah()
    {
        $data = array(
            'judul' => 'Berita Pagi',
            'nama' => 'Namamu',
            'tanggal' => '08-08-2018',
        );

        $this->db->insert('namatabel', $data);
    }

    // Fungsi Update sesuai contoh 2 Bab 2
    public function edit($id)
    {
        $judul = 'Berita Petang';
        $nama = 'Namaku';
        $tanggal = date('Y-m-d', strtotime('09-09-2018'));
        $data = array(
            'judul' => $judul,
            'nama' => $nama,
            'tanggal' => $tanggal,
        );

        $this->db->where('id', $id);
        $this->db->update('namatabel', $data);
    }

    // Fungsi Delete sesuai contoh 2 Bab 2
    public function hapus($id)
    {
        $this->db->where('id', $id);
        $this->db->delete('namatabel');
    }

    public function formulir()
    {
        $this->load->helper(array('form', 'url'));
        $this->load->library('form_validation');
        $this->form_validation->set_rules('name', 'Name', 'required');
        $this->form_validation->set_rules('kodepos', 'Kodepos', 'required', array('required' => '%s harus diisi'));
        $this->form_validation->set_rules('email', 'Email', 'required');
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('latihan/formulir');
        } else {
            echo 'Berhasil';
        }
    }
}
