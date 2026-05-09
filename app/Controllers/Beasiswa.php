<?php namespace App\Controllers;

use App\Models\BeasiswaModel;

class Beasiswa extends BaseController
{
    protected $beasiswaModel;

    public function __construct()
    {
        $this->beasiswaModel = new BeasiswaModel();
    }

    public function index()
    {
        $data['beasiswa'] = $this->beasiswaModel->findAll();
        return view('admin/kelola_beasiswa', $data);
    }

    public function tambah()
    {
        $data['title'] = "Tambah Beasiswa";
        $data['beasiswa'] = null; 
        return view('admin/tambah_beasiswa', $data);
    }

    public function simpan()
    {
        $data = [
            'nama_beasiswa'      => $this->request->getPost('nama_beasiswa'),
            'deskripsi'          => $this->request->getPost('deskripsi'),
            'penyelenggara'      => $this->request->getPost('penyelenggara'),
            'deadline'           => $this->request->getPost('deadline'),
            'video_profile'      => $this->request->getPost('video_profile'),
            'link_pendaftaran'   => $this->request->getPost('link_pendaftaran'),
        ];

        $this->beasiswaModel->insert($data);

        return redirect()->to('/admin/beasiswa')->with('success', 'Beasiswa berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data['title'] = "Edit Beasiswa";
        $data['beasiswa'] = $this->beasiswaModel->find($id);

        return view('admin/edit_beasiswa', $data);
    }

    public function update($id)
    {
        $data = [
            'nama_beasiswa'      => $this->request->getPost('nama_beasiswa'),
            'deskripsi'          => $this->request->getPost('deskripsi'),
            'penyelenggara'      => $this->request->getPost('penyelenggara'),
            'deadline'           => $this->request->getPost('deadline'),
            'video_profile'      => $this->request->getPost('video_profile'),
            'link_pendaftaran'   => $this->request->getPost('link_pendaftaran'),
        ];

        $this->beasiswaModel->update($id, $data);

        return redirect()->to('/admin/beasiswa')->with('success', 'Beasiswa berhasil diperbarui.');
    }

    public function hapus($id)
    {
        $this->beasiswaModel->delete($id);

        return redirect()->to('/admin/beasiswa')
            ->with('success', 'Beasiswa berhasil dihapus.');
    }
}
