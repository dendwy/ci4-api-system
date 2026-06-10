<?php

namespace App\Controllers\Api\V1;

use App\Controllers\Api\BaseApiController;
use App\Models\UserModel;

class UsersController extends BaseApiController
{
    protected $modelName = UserModel::class;
    protected $format    = 'json';

    public function index()
    {
        $users = $this->model->findAll();
        foreach ($users as &$user) {
            unset($user['password']);
        }
        return $this->sendResponse($users, 'Users retrieved successfully');
    }

    public function show($id = null)
    {
        $user = $this->model->find($id);

        if (!$user) {
            return $this->sendError('User not found', null, 404);
        }

        unset($user['password']);
        return $this->sendResponse($user, 'User retrieved successfully');
    }

    public function create()
    {
        $data = $this->request->getJSON(true) ?? $this->request->getPost();

        if ($this->model->insert($data)) {
            $user = $this->model->find($this->model->getInsertID());
            unset($user['password']);
            return $this->sendResponse($user, 'User created successfully', 201);
        }

        return $this->sendError('Validation Failed', $this->model->errors(), 400);
    }

    public function update($id = null)
    {
        $user = $this->model->find($id);

        if (!$user) {
            return $this->sendError('User not found', null, 404);
        }

        $data = $this->request->getJSON(true) ?? $this->request->getRawInput();

        if (empty($data['password'])) {
            unset($data['password']);
        }

        if ($this->model->update($id, $data)) {
            $updatedUser = $this->model->find($id);
            unset($updatedUser['password']);
            return $this->sendResponse($updatedUser, 'User updated successfully');
        }

        return $this->sendError('Validation Failed', $this->model->errors(), 400);
    }

    public function delete($id = null)
    {
        $user = $this->model->find($id);

        if (!$user) {
            return $this->sendError('User not found', null, 404);
        }

        if ($this->model->delete($id)) {
            return $this->sendResponse(new \stdClass(), 'User deleted successfully');
        }

        return $this->sendError('Failed to delete user', null, 500);
    }
}
