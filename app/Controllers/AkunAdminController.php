<?php

namespace App\Controllers;

use App\Models\LogAktivitasModel;
use App\Models\ResetPasswordRequestModel;
use App\Models\UserModel;

class AkunAdminController extends BaseController
{
    protected UserModel $model;

    public function __construct()
    {
        $this->model = new UserModel();
    }

    public function index()
    {
        $data = $this->model->getAdmins();

        return view('akun_admin/index', [
            'data'                   => $data,
            'resetPasswordRequests'  => (new ResetPasswordRequestModel())->getPendingWithUser(),
        ]);
    }

    public function create()
    {
        return view('akun_admin/form', [
            'akun' => null,
        ]);
    }

    public function store()
    {
        $data = [
            'username'   => $this->request->getPost('username'),
            'password'   => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'       => 'Admin',
            'created_at' => date('Y-m-d H:i:s'),
        ];

        if (! $this->model->save($data)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        (new LogAktivitasModel())->catat('Tambah', 'Akun Admin', "Membuat akun admin {$data['username']}.");

        return redirect()->to('/akun-admin')->with('success', 'Akun admin berhasil dibuat.');
    }

    public function edit($id)
    {
        $akun = $this->model->find($id);
        if (! $akun || $akun['role'] !== 'Admin') {
            return redirect()->to('/akun-admin')->with('error', 'Data tidak ditemukan.');
        }

        return view('akun_admin/form', ['akun' => $akun]);
    }

    public function update($id)
    {
        $data = [
            'id_user'  => $id,
            'username' => $this->request->getPost('username'),
        ];

        $password = $this->request->getPost('password');
        if (! empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        if (! $this->model->save($data)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        (new LogAktivitasModel())->catat('Ubah', 'Akun Admin', "Mengubah akun admin {$data['username']}.");

        return redirect()->to('/akun-admin')->with('success', 'Akun admin berhasil diperbarui.');
    }

    public function delete($id)
    {
        $akun = $this->model->find($id);
        if (! $akun || $akun['role'] !== 'Admin') {
            return redirect()->to('/akun-admin')->with('error', 'Data tidak ditemukan.');
        }

        $this->model->delete($id);

        (new LogAktivitasModel())->catat('Hapus', 'Akun Admin', "Menghapus akun admin {$akun['username']}.");

        return redirect()->to('/akun-admin')->with('success', 'Akun admin berhasil dihapus.');
    }

    public function konfirmasiResetPassword($idRequest)
    {
        $requestModel   = new ResetPasswordRequestModel();
        $resetRequest   = $requestModel->find($idRequest);

        if (! $resetRequest || $resetRequest['status'] !== 'Pending') {
            return redirect()->to('/akun-admin')->with('error', 'Permintaan reset password tidak ditemukan atau sudah diproses.');
        }

        $akun = $this->model->find($resetRequest['id_user']);
        if (! $akun || $akun['role'] !== 'Admin') {
            return redirect()->to('/akun-admin')->with('error', 'Akun admin terkait tidak ditemukan.');
        }

        return view('akun_admin/reset_password', [
            'resetRequest' => $resetRequest,
            'akun'         => $akun,
        ]);
    }

    public function simpanResetPassword($idRequest)
    {
        $requestModel = new ResetPasswordRequestModel();
        $resetRequest = $requestModel->find($idRequest);

        if (! $resetRequest || $resetRequest['status'] !== 'Pending') {
            return redirect()->to('/akun-admin')->with('error', 'Permintaan reset password tidak ditemukan atau sudah diproses.');
        }

        $akun = $this->model->find($resetRequest['id_user']);
        if (! $akun || $akun['role'] !== 'Admin') {
            return redirect()->to('/akun-admin')->with('error', 'Akun admin terkait tidak ditemukan.');
        }

        $passwordBaru = (string) $this->request->getPost('password');
        if (strlen($passwordBaru) < 6) {
            return redirect()->back()->withInput()->with('error', 'Password baru minimal 6 karakter.');
        }

        $this->model->save([
            'id_user'  => $akun['id_user'],
            'username' => $akun['username'],
            'password' => password_hash($passwordBaru, PASSWORD_DEFAULT),
        ]);

        $requestModel->update($idRequest, [
            'status'        => 'Selesai',
            'diproses_oleh' => session()->get('username'),
            'processed_at'  => date('Y-m-d H:i:s'),
        ]);

        (new LogAktivitasModel())->catat(
            'Konfirmasi Lupa Password',
            'Akun Admin',
            "Mengatur ulang password akun admin {$akun['username']}."
        );

        return redirect()->to('/akun-admin')->with('success', "Password baru untuk {$akun['username']} berhasil disimpan. Sampaikan password ini ke yang bersangkutan secara langsung.");
    }

    public function tolakResetPassword($idRequest)
    {
        $requestModel = new ResetPasswordRequestModel();
        $resetRequest = $requestModel->find($idRequest);

        if (! $resetRequest || $resetRequest['status'] !== 'Pending') {
            return redirect()->to('/akun-admin')->with('error', 'Permintaan reset password tidak ditemukan atau sudah diproses.');
        }

        $akun = $this->model->find($resetRequest['id_user']);

        $requestModel->update($idRequest, [
            'status'        => 'Ditolak',
            'diproses_oleh' => session()->get('username'),
            'processed_at'  => date('Y-m-d H:i:s'),
        ]);

        (new LogAktivitasModel())->catat(
            'Tolak Lupa Password',
            'Akun Admin',
            'Menolak permintaan reset password akun admin ' . ($akun['username'] ?? '(tidak diketahui)') . '.'
        );

        return redirect()->to('/akun-admin')->with('success', 'Permintaan reset password ditolak.');
    }
}