<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\User as UserModel;

class Users extends ResourceController
{
    protected $modelName = 'App\Models\User';
    protected $format    = 'json';
    private $db;

    public function __construct()
    {
        $this->db = db_connect();
    }

    /**
     * Web view: Tampilkan semua user
     */
    public function index()
    {
        $users = $this->db->table('users')->get()->getResult();
        $data['users'] = $users;
        return view('read_users', $data);
    }

    /**
     * Web view: Detail user (kosong karena web view pakai edit)
     */
    public function show($id = null)
    {
    }

    /**
     * Web view: Form tambah user
     */
    public function new()
    {
        return view('new_user');
    }

    /**
     * Web form: Simpan user baru
     */
    public function create()
    {
        $data = [
            'name' => $this->request->getPost('name'),
            'age'  => $this->request->getPost('age')
        ];

        $result = $this->db->table('users')->insert($data);
        $status = ($result) ? 'Catatan telah ditambahkan' : 'Record has not been inserted :(';

        return redirect()->to(base_url('users'))->with('status', $status);
    }

    /**
     * Web view: Form edit user
     */
    public function edit($id = null)
    {
        $user = $this->db->table('users')->getWhere(['id' => $id], 1)->getRow();
        $data['user'] = $user;
        return view('update_form', $data);
    }

    /**
     * Web form: Update user
     */
    public function update($id = null)
    {
        $user = new UserModel();

        $data = [
            'name' => $this->request->getPost('name'),
            'age'  => $this->request->getPost('age')
        ];

        $result = $user->update($id, $data);
        $status = ($result) ? 'Catatan telah diperbarui' : 'Records has not been updated :(';

        return redirect()->to(base_url('users'))->with('status', $status);
    }

    /**
     * Web form: Hapus user
     */
    public function delete($id = null)
    {
        $result = $this->db->table('users')->where('id', $id)->delete();
        $status = ($this->db->affectedRows()) ? 'Catatan telah dihapus' : 'Records has not been deleted :(';

        return redirect()->to(base_url('users'))->with('status', $status);
    }

    // ==========================================
    // API JSON tambahan (tidak mengganti web)
    // ==========================================

    /**
     * API JSON: Ambil semua user
     */
    public function apiIndex()
    {
        $users = $this->model->findAll();
        return $this->respond($users);
    }

    /**
     * API JSON: Ambil detail user berdasarkan ID
     */
    public function apiShow($id = null)
    {
        $user = $this->model->find($id);
        if (!$user) return $this->failNotFound('User tidak ditemukan');
        return $this->respond($user);
    }
    
    /**
     * API JSON: Tambah user
     */
    public function apiCreate()
    {
        $data = $this->request->getPost();
        $this->model->insert($data);
        return $this->respond(['status' => 'User berhasil ditambahkan']);
    }

    /**
     * API JSON: Update user
     */
    public function apiUpdate($id = null)
    {
        $data = $this->request->getPost();
        $this->model->update($id, $data);
        return $this->respond(['status' => 'User berhasil diperbarui']);
    }

    /**
     * API JSON: Hapus user
     */
    public function apiDelete($id = null)
    {
        $this->model->delete($id);
        return $this->respond(['status' => 'User berhasil dihapus']);
    }
}
    