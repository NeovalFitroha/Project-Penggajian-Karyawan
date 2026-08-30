<?php

namespace App\Controllers;

use App\Models\AbsensiModel;
use App\Models\JabatanModel;
use App\Models\KaryawanModel;
use App\Models\LogAktivitasModel;

class KaryawanController extends BaseController
{
    protected KaryawanModel $model;

    public function __construct()
    {
        $this->model = new KaryawanModel();
    }

    public function index()
    {
        return view('karyawan/index', ['data' => $this->model->getWithJabatan()]);
    }

    public function create()
    {
        $jabatanModel = new JabatanModel();

        return view('karyawan/form', [
            'karyawan'       => null,
            'jabatan'        => $jabatanModel->findAll(),
            'kodeBerikutnya' => $this->model->generateKodeKaryawan(),
        ]);
    }

    public function store()
    {
        $data = $this->request->getPost([
            'nama', 'jenis_kelamin', 'no_hp', 'alamat',
            'tanggal_masuk', 'status', 'id_jabatan', 'nama_bank', 'nomor_rekening',
        ]);
        $data['kode_karyawan'] = $this->model->generateKodeKaryawan();

        if (! $this->model->save($data)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        (new AbsensiModel())->generateDummySejakMasuk($this->model->getInsertID(), $data['tanggal_masuk']);

        (new LogAktivitasModel())->catat('Tambah', 'Karyawan', "Menambahkan karyawan {$data['nama']} ({$data['kode_karyawan']}).");

        return redirect()->to('/karyawan')->with('success', 'Karyawan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $jabatanModel = new JabatanModel();
        $karyawan     = $this->model->find($id);

        if (! $karyawan) {
            return redirect()->to('/karyawan')->with('error', 'Data tidak ditemukan.');
        }

        return view('karyawan/form', [
            'karyawan' => $karyawan,
            'jabatan'  => $jabatanModel->findAll(),
        ]);
    }

    public function update($id)
    {
        $karyawan = $this->model->find($id);
        if (! $karyawan) {
            return redirect()->to('/karyawan')->with('error', 'Data tidak ditemukan.');
        }

        $data = $this->request->getPost([
            'nama', 'jenis_kelamin', 'no_hp', 'alamat',
            'tanggal_masuk', 'status', 'id_jabatan', 'nama_bank', 'nomor_rekening',
        ]);
        $data['id_karyawan']   = $id;
        $data['kode_karyawan'] = $karyawan['kode_karyawan'];

        if (! $this->model->save($data)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        (new LogAktivitasModel())->catat('Ubah', 'Karyawan', "Mengubah data karyawan {$data['nama']} ({$data['kode_karyawan']}).");

        return redirect()->to('/karyawan')->with('success', 'Data karyawan berhasil diperbarui.');
    }

    public function delete($id)
    {
        $karyawan = $this->model->find($id);
        if (! $karyawan) {
            return redirect()->to('/karyawan')->with('error', 'Data tidak ditemukan.');
        }

        $this->model->delete($id);

        (new LogAktivitasModel())->catat('Hapus', 'Karyawan', "Menghapus karyawan {$karyawan['nama']} ({$karyawan['kode_karyawan']}).");

        return redirect()->to('/karyawan')->with('success', 'Karyawan berhasil dihapus.');
    }
}
