<?php

namespace App\Controllers;
require_once ROOTPATH . 'vendor/autoload.php';
use Dompdf\Options;

use App\Models\AdminModel;
use App\Models\PendaftarModel;
use App\Models\BeasiswaModel;
use PhpOffice\PhpWord\TemplateProcessor;
use PhpOffice\PhpWord\Settings;
use PhpOffice\PhpWord\IOFactory;

Settings::setPdfRendererName(Settings::PDF_RENDERER_DOMPDF);
Settings::setPdfRendererPath(ROOTPATH . 'vendor/dompdf/dompdf');


class AuthAdmin extends BaseController
{
    public function index()
    {
        return view('admin/login_admin');
    }

    public function login()
    {
        $session = session();
        $model = new AdminModel();

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // cek apakah admin ada di database
        $admin = $model->where('username', $username)->first();

        // JIKA ADMIN BELUM ADA → BUAT OTOMATIS
        if (!$admin) {

            $dataBaru = [
                'username' => $username,
                'password' => password_hash($password, PASSWORD_DEFAULT)
            ];

            $model->insert($dataBaru);

            // Setelah dibuat, ambil datanya lagi
            $admin = $model->where('username', $username)->first();
        }

        // Verifikasi password
        if ($admin && password_verify($password, $admin['password'])) {

            // Set session login
            $session->set([
                'admin_username'  => $admin['username'],
                'logged_in_admin' => true
            ]);

            return redirect()->to('/admin/dashboard_admin');
        }

        return redirect()->to('/login_admin')->with('error', 'Username atau password salah!');
    }

public function dashboardAdmin()
{
    if (!session()->get('logged_in_admin')) {
        return redirect()->to('/login_admin');
    }

    $db = \Config\Database::connect();

    // Model
    $beasiswaModel = new BeasiswaModel();
    $pendaftarModel = new \App\Models\PendaftarModel();
    $laporanModel = new \App\Models\LaporanModel();

    // Hitung statistik
    $total_beasiswa = $beasiswaModel->countAll();
    $jumlah_pendaftar = $pendaftarModel->countAll();
    $lolos = $laporanModel->where('status', 'Lolos')->countAllResults();
    $tidak_lolos = $laporanModel->where('status', 'Tidak Lolos')->countAllResults();

    
    //   CHART: PENDAFTAR PER BEASISWA
    $queryBeasiswa = $db->table('pendaftar')
                        ->select('beasiswa, COUNT(id) AS total')
                        ->groupBy('beasiswa')
                        ->get()
                        ->getResultArray();

    $chart_beasiswa_labels = array_column($queryBeasiswa, 'beasiswa');
    $chart_beasiswa_values = array_column($queryBeasiswa, 'total');


    //   CHART: PENDAFTAR PER PRODI
    $queryProdi = $db->table('pendaftar')
                     ->select('prodi, COUNT(id) AS total')
                     ->groupBy('prodi')
                     ->get()
                     ->getResultArray();

    $chart_prodi_labels = array_column($queryProdi, 'prodi');
    $chart_prodi_values = array_column($queryProdi, 'total');


    // Kirim ke view
    $data = [
        'total_beasiswa'        => $total_beasiswa,
        'jumlah_pendaftar'      => $jumlah_pendaftar,
        'lolos'                 => $lolos,
        'tidak_lolos'           => $tidak_lolos,
        'chart_beasiswa_labels' => $chart_beasiswa_labels,
        'chart_beasiswa_values' => $chart_beasiswa_values,
        'chart_prodi_labels'    => $chart_prodi_labels,
        'chart_prodi_values'    => $chart_prodi_values,
    ];

    return view('admin/dashboard_admin', $data);
}


     public function pendaftar()
{
    $model = new \App\Models\PendaftarModel();

    $data = [
        'pendaftar' => $model->findAll()
    ];

    return view('admin/data_pendaftar', $data);
}


public function statusSeleksi()
{
    $db = \Config\Database::connect();
    $builder = $db->table('laporan_beasiswa');

    $data = $builder->get()->getResultArray();

    return view('admin/status_seleksi', ['data' => $data]);
}

public function tambahBeasiswa()
{
    return view('admin/tambah_beasiswa');
}

public function beasiswa()
{
    $model = new BeasiswaModel();
    $data['beasiswa'] = $model->findAll();
    return view('admin/kelola_beasiswa', $data);
}

public function simpanBeasiswa()
{
    $model = new BeasiswaModel();

    $model->insert([
        'nama_beasiswa'   => $this->request->getPost('nama_beasiswa'),
        'deskripsi'       => $this->request->getPost('deskripsi'),
        'deadline'        => $this->request->getPost('deadline'),
        'video_profile'   => $this->request->getPost('video_profile'),
        'link_pendaftaran'=> $this->request->getPost('link_pendaftaran'),
    ]);

    return redirect()->to('/admin/beasiswa')->with('success', 'Beasiswa berhasil ditambahkan!');
}

public function generateSurat()
{
    $db = \Config\Database::connect();

    $data = $db->table('laporan_beasiswa')
               ->where('status', 'Lolos')
               ->get()
               ->getResultArray();

    return view('admin/generate_surat', ['data' => $data]);
}

public function buatSurat($id)
{
    $db = \Config\Database::connect();

    $row = $db->table('laporan_beasiswa')->where('id', $id)->get()->getRowArray();
    if (!$row) {
        return redirect()->back()->with('error', 'Data tidak ditemukan!');
    }


    //HTML SURAT//
    $html = '
   <!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { 
            font-family: DejaVu Sans, sans-serif; 
            margin: 25px; 
            font-size: 11pt; 
        }
        .header-wrapper { 
            width: 100%; 
            text-align: center; 
            margin-bottom: 5px; 
        }
        .header-title { font-size: 14pt; font-weight: bold; }
        .header-subtitle { font-size: 12pt; font-weight: bold; margin-top: 2px; }
        .header-info { font-size: 9pt; margin-top: 3px; }
        hr.tebal { border: 1.5px solid black; margin: 3px 0 0 0; }
        hr.tipis { border: 1px solid black; margin: 2px 0; }
        .judul { text-align: center; font-size: 13pt; font-weight: bold; text-decoration: underline; margin-top: 10px; }
        .nomor { text-align: center; font-size: 11pt; margin-top: 2px; }
        .isi { line-height: 1.4; margin-top: 10px; }
        .indent { margin-left: 25px; }
        .ttd { text-align: right; margin-top: 35px; font-size: 11pt; }
    </style>
</head>
<body>

<div class="header-wrapper">
    <div class="header-title">KEMENTERIAN PENDIDIKAN TINGGI, SAINS, DAN TEKNOLOGI</div>
    <div class="header-subtitle">POLITEKNIK NEGERI CILACAP</div>
    <div class="header-info">
        Jalan Dr. Soetomo No 1 Sidakaya, Cilacap 5312, Jawa Tengah <br>
        Email: sisteminformasibeasiswa@pnc.ac.id | Website: www.pnc.ac.id | Telp: (0282) 533329
    </div>
</div>

<hr class="tebal">
<hr class="tipis">

<div class="judul">SURAT KETERANGAN PENERIMA BEASISWA</div>
<div class="nomor">No. 000/SKT/PNC/<?php echo date("Y"); ?></div>

<div class="isi">

    Yang bertanda tangan di bawah ini:<br><br>

    <div class="indent">
        Nama&nbsp;&nbsp;: Riyadi Purwanto, S.T., M.Eng.<br>
        Jabatan&nbsp;: Direktur<br>
        Instansi&nbsp;: Politeknik Negeri Cilacap<br>
    </div>
    <br>

    Dengan ini menyatakan bahwa mahasiswa:<br><br>

    <div class="indent">
            Nama &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;       : <b>'.$row["nama_mahasiswa"].'</b><br>
            NIM &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  : '.$row["nim"].'<br>
            Prodi &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;      : '.$row["prodi"].'<br>
        </div>
        <br>

        Adalah benar-benar mahasiswa aktif sebagai penerima Beasiswa dengan rincian:<br><br>

        <div class="indent">
            Nama Beasiswa &nbsp;&nbsp;              : '.$row["nama_beasiswa"].'<br>
            Penyelenggara &nbsp;&nbsp;&nbsp;&nbsp;  : '.$row["penyelenggara"].'<br>
            Periode Pemberian                       : '.$row["periode"].'<br>
        </div>

    <br>
    Demikian surat ini dibuat dengan sebenar-benarnya.

</div>

    <div class="ttd">
        Cilacap, '.date("d/m/Y").'<br>
        Direktur Politeknik Negeri Cilacap<br><br><br><br>
        <b>Riyadi Purwanto, S.T., M.Eng.</b><br>
    </div>

</body>
</html>
    ';

    //DOMPDF PERFORMANCE BOOST//
    $options = new \Dompdf\Options();
    $options->set('isRemoteEnabled', true);
    $options->set('isHtml5ParserEnabled', true);
    $options->set('defaultFont', 'DejaVu Sans');

    $dompdf = new \Dompdf\Dompdf($options);

    if (ob_get_length()) ob_end_clean();

    $dompdf->loadHtml($html);
    $dompdf->setPaper("A4", "portrait");
    $dompdf->render();

    //SIMPAN FILE//
    $outputFolder = WRITEPATH . 'generated/';
    if (!is_dir($outputFolder)) mkdir($outputFolder, 0777, true);

    $pdfFile = $outputFolder . 'Surat_' . $row["nim"] . '.pdf';

    file_put_contents($pdfFile, $dompdf->output());

    //UPDATE DATABASE//
    $db->table('laporan_beasiswa')
        ->where('id', $id)
        ->update([
            'surat_generated' => 1,
            'surat_file' => 'Surat_' . $row["nim"] . '.pdf'
        ]);

    return redirect()->to('/admin/generate-surat')->with('success', 'Surat berhasil dibuat!');
}

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login_admin');
    }
}
