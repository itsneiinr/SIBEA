<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;
use App\Models\BeasiswaModel;
use App\Models\LaporanModel; 

use CodeIgniter\Controller;

class AuthMahasiswa extends BaseController
{
    protected $mahasiswaModel;

    public function __construct()
    {
        $this->mahasiswaModel = new MahasiswaModel();
        helper(['url','form','text']);
    }

    public function login()
    {
        return view('mahasiswa/login_mahasiswa');
    }

    public function register()
    {
        $nama = $this->request->getPost('nama_mahasiswa');
        $nim = $this->request->getPost('nim');
        $password = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        $prodi = $this->request->getPost('prodi');
        $tahun_masuk = $this->request->getPost('tahun_masuk');

        $data = [
            'nama_mahasiswa' => $nama,
            'nim' => $nim,
            'password' => $password,
            'prodi' => $prodi,
            'tahun_masuk' => $tahun_masuk
        ];

        $this->mahasiswaModel->insert($data);

        return redirect()->to('/login-mahasiswa')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    public function prosesLogin()
    {
        $session = session();
        $nim = $this->request->getPost('nim');
        $password = $this->request->getPost('password');

        $mahasiswa = $this->mahasiswaModel->where('nim', $nim)->first();

        if ($mahasiswa && password_verify($password, $mahasiswa['password'])) {
            $session->set([
                'nama' => $mahasiswa['nama_mahasiswa'],
                'nim' => $mahasiswa['nim'],
                'prodi' => $mahasiswa['prodi'],
                'tahun_masuk' => $mahasiswa['tahun_masuk'],
                'logged_in' => true
            ]);

            return redirect()->to('/dashboard_mahasiswa');
        }

        return redirect()->to('/login-mahasiswa')->with('error', 'NIM atau password salah!');
    }

    public function dashboardMahasiswa()
{
    if (!session()->get('logged_in')) {
        return redirect()->to('/login-mahasiswa');
    }

    // Ambil semua beasiswa dari database
    $model = new BeasiswaModel();
    $data['beasiswa'] = $model->findAll();

    return view('mahasiswa/dashboard_mahasiswa', $data);
}


    public function detailBeasiswa($id)
{
    $beasiswaModel = new \App\Models\BeasiswaModel();
    $data = $beasiswaModel->find($id);

    if (!$data) {
        throw new \CodeIgniter\Exceptions\PageNotFoundException("Beasiswa tidak ditemukan");
    }

    return view('beasiswa/detail_beasiswa', ['beasiswa' => $data]);
}


    public function profile()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login-mahasiswa');
        }
        return view('mahasiswa/profile');
    }

    public function daftarBeasiswa()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login-mahasiswa');
        }

        $beasiswaModel = new BeasiswaModel();
        $data['beasiswa'] = $beasiswaModel->findAll();
        $data['title'] = "Daftar Beasiswa";

        return view('mahasiswa/daftar_beasiswa', $data);
    }

    public function dataPendaftar()
{
    return view('mahasiswa/data_pendaftar');
}


public function simpan()
{
    $db = \Config\Database::connect();
    $builder = $db->table('pendaftar');

    $builder->insert([
        'nama'       => $this->request->getPost('nama'),
        'nim'        => $this->request->getPost('nim'),
        'prodi'      => $this->request->getPost('prodi'),
        'beasiswa'   => $this->request->getPost('beasiswa'),
        'created_at' => date('Y-m-d H:i:s')
    ]);

    return redirect()->to('/dashboard_mahasiswa')
                     ->with('success', 'Pendaftaran berhasil dikirim!');
}


    // laporan: tampilkan form
    public function laporan()
{
    if (!session()->get('logged_in')) {
        return redirect()->to('/login-mahasiswa');
    }

    $nim = session()->get('nim');

    // Ambil beasiswa dari tabel pendaftar
    $db = \Config\Database::connect();
    $builder = $db->table('pendaftar')
                  ->where('nim', $nim)
                  ->orderBy('id', 'DESC')
                  ->get()
                  ->getRow();

    return view('mahasiswa/laporan', [
        'pendaftar' => $builder
    ]);
}


    // laporan: simpan data
    public function simpanLaporan()
{
    $laporanModel = new \App\Models\LaporanModel();

    // Ambil status
    $status = $this->request->getPost('status');

    // Simpan data laporan
    $data = [
        'nama_mahasiswa' => $this->request->getPost('nama_mahasiswa'),
        'nim' => $this->request->getPost('nim'),
        'prodi' => $this->request->getPost('prodi'),
        'nama_beasiswa' => $this->request->getPost('nama_beasiswa'),
        'penyelenggara' => $this->request->getPost('penyelenggara'),
        'periode' => $this->request->getPost('periode'),
        'status' => $status,
    ];

    // Simpan foto
    $foto = $this->request->getFile('foto');
    if ($foto && $foto->isValid() && !$foto->hasMoved()) {
        $namaFoto = $foto->getRandomName();
        $foto->move('uploads/foto_laporan/', $namaFoto);
        $data['foto'] = $namaFoto;
    }

    $laporanModel->save($data);

    // ==== LOGIKA BARU: CEK STATUS ====
    if ($status == "Tidak Lolos") {
        session()->setFlashdata('gagal', 'Data berhasil disimpan!');
        return redirect()->to('/dashboard_mahasiswa');
    }

    // Jika LOLOS → ke halaman unduh bukti
    session()->setFlashdata('success', 'Data berhasil dikirim!');
    return redirect()->to('/unduh_bukti');
}


public function unduhBukti()
{
    $laporanModel = new \App\Models\LaporanModel();
    $nim = session()->get('nim');

    // ambil data laporan mahasiswa
    $laporan = $laporanModel->where('nim', $nim)->first();

    return view('mahasiswa/unduh_bukti', [
        'surat' => $laporan,   // pakai variabel 'surat' agar tidak perlu ubah HTML
    ]);
}


public function downloadSurat($id)
{
    $laporanModel = new \App\Models\LaporanModel();
    $row = $laporanModel->find($id);

    if (!$row || $row['surat_generated'] != 1) {
        return redirect()->back()->with('error', 'Surat belum tersedia.');
    }

    $pdfFile = WRITEPATH . 'generated/' . $row['surat_file'];

    if (!file_exists($pdfFile)) {
        return redirect()->back()->with('error', 'File surat tidak ditemukan.');
    }

    return $this->response->download($pdfFile, null)
                         ->setFileName($row['surat_file']);
}

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login-mahasiswa');
    }
}
