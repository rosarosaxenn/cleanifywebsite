<?php

namespace App\Controllers;

use App\Models\ModelLayanan;

class ControllerLayanan extends BaseController
{
    public function index()
    {
        $modelLayanan = new ModelLayanan();
        $data = [
            'layanan' => $modelLayanan->findAll()
        ];
        return view('admin/dt_layanan', $data);
    }
    public function customer()
    {
        $layananModel = new ModelLayanan();
        $data['service'] = $layananModel
            ->orderBy('id_layanan', 'ASC')
            ->findAll();
        return view('user/f_layanan',$data);
    }

    public function simpandata()
    {
        $layananModel = new ModelLayanan();

        // Validasi input
        $rules = [
            'id_layanan' => 'required|is_unique[tbl_layanan.id_layanan]|max_length[5]',
            'nama_layanan' => 'required|min_length[5]|max_length[100]',
            'harga' => 'required|numeric',
            'durasi_jam' => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal! Periksa kembali input Anda.');
        }

        // Proses upload foto
        $foto = $this->request->getFile('foto');
        $namaFoto = '';

        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            // Buat nama file unik
            $namaFoto = $foto->getRandomName();

            // Pindahkan file ke folder uploads/layanan/
            $foto->move('uploads/layanan/', $namaFoto);

            // Cek apakah berhasil pindah
            if (!$foto->hasMoved()) {
                return redirect()->back()->with('error', 'Gagal upload foto!')->withInput();
            }
        } else if ($foto && !$foto->isValid()) {
            // Ada error saat upload
            $error = $foto->getErrorString();
            return redirect()->back()->with('error', 'Upload foto gagal: ' . $error)->withInput();
        }

        // Simpan ke database
        $data = [
            'id_layanan' => $this->request->getPost('id_layanan'),
            'nama_layanan' => $this->request->getPost('nama_layanan'),
            'harga' => $this->request->getPost('harga'),
            'durasi_jam' => $this->request->getPost('durasi_jam'),
            'foto' => $namaFoto
        ];

        if ($layananModel->insert($data)) {
            return redirect()->to('/daftar-layanan')->with('pesan', 'Layanan berhasil ditambahkan!');
        } else {
            return redirect()->back()->with('error', 'Gagal menyimpan data!')->withInput();
        }
    }

    public function updatedata()
    {
        $layananModel = new ModelLayanan();
        $id = $this->request->getPost('id_layanan');

        // Validasi
        $rules = [
            'nama_layanan' => 'required',
            'harga' => 'required',
            'durasi_jam' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'Nama Layanan, Harga, dan Durasi wajib diisi!');
        }

        // Ambil data lama
        $layananLama = $layananModel->find($id);

        if (!$layananLama) {
            return redirect()->back()->with('error', 'Data layanan tidak ditemukan!');
        }

        // Proses upload foto baru (jika ada)
        $foto = $this->request->getFile('foto');
        $namaFoto = $layananLama['foto'] ?? ''; // Gunakan foto lama sebagai default

        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            // Hapus foto lama jika ada
            if (!empty($layananLama['foto']) && file_exists(FCPATH . 'uploads/layanan/' . $layananLama['foto'])) {
                unlink(FCPATH . 'uploads/layanan/' . $layananLama['foto']);
            }

            // Upload foto baru
            $namaFoto = $foto->getRandomName();
            $foto->move('uploads/layanan/', $namaFoto);
        }

        // Update data
        $data = [
            'nama_layanan' => $this->request->getPost('nama_layanan'),
            'harga' => $this->request->getPost('harga'),
            'durasi_jam' => $this->request->getPost('durasi_jam'),
            'foto' => $namaFoto
        ];

        if ($layananModel->update($id, $data)) {
            return redirect()->to('/daftar-layanan')->with('pesan', 'Layanan berhasil diupdate!');
        } else {
            return redirect()->back()->with('error', 'Gagal update data!');
        }
    }

    public function hapusdata()
    {
        $modelLayanan = new ModelLayanan();
        $modelLayanan->delete($this->request->getVar('id_layanan'));
        session()->setFlashdata('pesan', 'Data berhasil dihapus!');
        return redirect()->to(base_url('daftar-layanan'));
    }
}
