<?php

namespace App\Controllers;

use App\Models\UserModel;

class UserController extends BaseController
{
    public function login()
    {
        helper(['form']);

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'username' => 'required|valid_email',
                'password' => 'required'
            ];

            if (!$this->validate($rules)) {
                return view('auth/login', [
                    'validation' => $this->validator
                ]);
            }

            $model = new UserModel();
            $username = $this->request->getPost('username');
            $password = $this->request->getPost('password');

            // Find user by username
            $user = $model->where('username', $username)->first();

            if (!$user) {
                // Username not found
                return redirect()->back()->with('error', 'Username not found.');
            }

            if (!password_verify($password, $user['password'])) {
                // Password is incorrect
                return redirect()->back()->with('error', 'Incorrect password.');
            }

            // Successful login
            session()->set('user_id', $user['id']);
            return redirect()->to('/dashboard')->with('success', 'Login successful!');



            // $user = $model->findByUsername(trim($this->request->getPost('username')));

            // if ($user && password_verify($this->request->getPost('password'), $user['password'])) {
            //     session()->set('user_id', $user['id']);
            //     return redirect()->to('/dashboard')->with('success', 'Login successful!');
            // } else {
            //     return redirect()->back()->with('error', 'Invalid username or password.');
            // }
        }

        return view('auth/login');
    }

    public function register()
    {
        if ($this->request->getMethod() === 'POST') {
            $model = new UserModel();
            $data = [
                'username' => trim($this->request->getPost('username')),
                'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            ];
            $model->save($data);
            return redirect()->to('/login')->with('success', 'Registered successfully! You can now login.');
        }

        return view('auth/register');
    }


    public function dashboard()
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/login');
        }

        $model = new UserModel();
        $data['users'] = $model->findAll();

        return view('user/dashboard', $data);
    }

    public function changePassword()
    {
        helper(['form']);

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'old_password' => 'required',
                'new_password' => 'required|min_length[6]',
                'confirm_password' => 'required|matches[new_password]'
            ];

            if (!$this->validate($rules)) {
                return view('user/change_password', [
                    'validation' => $this->validator
                ]);
            }

            $userId = session()->get('user_id');
            if (!$userId) {
                return redirect()->to('/login')->with('error', 'Please log in.');
            }

            $userModel = new UserModel();
            $user = $userModel->find($userId);

            if (!$user || !password_verify($this->request->getPost('old_password'), $user['password'])) {
                return redirect()->back()->with('error', 'Old password is incorrect.');
            }

            // Update password
            $newPassword = password_hash($this->request->getPost('new_password'), PASSWORD_DEFAULT);
            $userModel->update($userId, ['password' => $newPassword]);

            return redirect()->to('/dashboard')->with('success', 'Password changed successfully.');
        }

        return view('user/changePassword');
    }


    public function create()
    {
        helper(['form']);

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'username' => 'required|valid_email|is_unique[users.username]',
                'password' => 'required|min_length[6]',
            ];

            if (!$this->validate($rules)) {
                return view('user/create', [
                    'validation' => $this->validator
                ]);
            }

            $model = new UserModel();
            $data = [
                'username' => $this->request->getPost('username'),
                'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            ];
            $model->save($data);
            return redirect()->to('/dashboard')->with('success', 'User created successfully!');
        }

        return view('user/create');
    }

    public function edit($id)
    {
        helper(['form']);

        $model = new UserModel();
        $data['user'] = $model->find($id);

        if ($this->request->getMethod() === 'POST') {
            $rules = ['username' => 'required|valid_email'];

            if (!$this->validate($rules)) {
                $data['validation'] = $this->validator;
                return view('user/edit', $data);
            }

            $model->update($id, [
                'username' => $this->request->getPost('username')
            ]);

            return redirect()->to('/dashboard')->with('success', 'User updated successfully!');
        }

        return view('user/edit', $data);
    }

    public function delete($id)
    {
        $model = new UserModel();
        $model->delete($id);
        return redirect()->to('/dashboard')->with('success', 'User deleted successfully!');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Logged out successfully.');
    }
}
