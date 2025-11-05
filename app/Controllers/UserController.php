<?php

namespace App\Controllers;
use App\Models\User;
use CodeIgniter\RESTful\ResourceController;

class UserController extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new User();
    }

    // GET /api/users -> semua data
    public function index()
    {
        $users = $this->model->findAll();
        return $this->response->setJSON($users);
    }

    // GET /api/users/(:num) -> data by ID
    public function show($id = null)
    {
        $user = $this->model->find($id);
        if($user) {
            return $this->response->setJSON($user);
        }
        return $this->response->setStatusCode(404)->setJSON(['message'=>'User not found']);
    }

    // POST /api/users -> create user
    public function create()
    {
        $data = $this->request->getJSON(true); // ambil JSON
        if($this->model->insert($data)) {
            return $this->response->setStatusCode(201)->setJSON(['message'=>'User created','data'=>$data]);
        }
        return $this->response->setStatusCode(400)->setJSON(['message'=>'Failed to create user']);
    }

    // PUT /api/users/(:num) -> update user
    public function update($id = null)
    {
        $data = $this->request->getJSON(true);
        if($this->model->find($id)) {
            $this->model->update($id, $data);
            return $this->response->setJSON(['message'=>'User updated','data'=>$data]);
        }
        return $this->response->setStatusCode(404)->setJSON(['message'=>'User not found']);
    }

    // DELETE /api/users/(:num) -> delete user
    public function delete($id = null)
    {
        if($this->model->find($id)) {
            $this->model->delete($id);
            return $this->response->setJSON(['message'=>'User deleted']);
        }
        return $this->response->setStatusCode(404)->setJSON(['message'=>'User not found']);
    }
}
