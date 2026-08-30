<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id_user';
    protected $allowedFields    = [
        'username', 'password', 'role', 'id_karyawan', 'created_at',
    ];
    protected $returnType       = 'array';
    protected $useTimestamps    = false;

    protected $validationRules = [
        'id_user'     => 'permit_empty|integer',
        'username'    => 'required|max_length[50]|is_unique[users.username,id_user,{id_user}]',
        'role'        => 'permit_empty|in_list[Owner,Admin,Karyawan]',
        'id_karyawan' => 'permit_empty|is_not_unique[karyawan.id_karyawan]',
    ];

    public function findByUsername(string $username)
    {
        return $this->where('username', $username)->first();
    }

    // Dipakai khusus untuk halaman Kelola Akun Admin — gak ada join karyawan lagi
    public function getAdmins()
    {
        return $this->where('role', 'Admin')
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }

    public function getKaryawanAccountsWithKaryawan()
    {
        return $this->select('users.*, karyawan.nama as nama_karyawan, karyawan.kode_karyawan')
            ->join('karyawan', 'karyawan.id_karyawan = users.id_karyawan', 'left')
            ->where('users.role', 'Karyawan')
            ->findAll();
    }

    /**
     * id_karyawan yang sudah punya akun Karyawan,
     * dipakai supaya satu karyawan nggak bisa dibuatkan akun Karyawan dobel.
     * (Admin sekarang berdiri sendiri, gak lagi terhubung ke id_karyawan,
     * jadi gak perlu dicek di sini.)
     */
    public function getKaryawanIdsWithAccount(): array
    {
        return array_map('intval', array_column(
            $this->select('id_karyawan')
                ->where('id_karyawan IS NOT NULL')
                ->where('role', 'Karyawan')
                ->findAll(),
            'id_karyawan'
        ));
    }
}