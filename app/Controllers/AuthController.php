<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class AuthController extends BaseController
{
    protected $session;

    public function __construct()
    {
        $this->session = session();
    }

    /**
     * Display the login page
     */
    public function login()
    {
        if ($this->session->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }
        return view('login_view');
    }

    /**
     * Process the login form submission
     */
    public function loginProcess()
    {
        $model = new UserModel();
        
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // Find user by email
        $user = $model->where('email', $email)->first();

        if ($user) {
            // Check if the password matches
            if (password_verify($password, $user['password'])) {
                
                $sessionData = [
                    'userId'     => $user['id'],
                    'staff_id'   => $user['staff_id'],
                    'name'       => $user['name'],    
                    'role'       => $user['role'],
                    'faculty'    => $user['faculty'],
                    'isLoggedIn' => TRUE
                ];
                $this->session->set($sessionData);

                // Redirect to the dashboard
                return redirect()->to('/dashboard');
            }
        }

        // If login fails
        return redirect()->to('/login')->with('error', 'Invalid email or password');
    }

    /**
     * Display the register page
     */
    public function register()
    {
        if ($this->session->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }
        return view('register_view');
    }

    /**
     * Process the registration form
     */
    public function registerProcess()
    {
        $model = new UserModel();
        
        $data = [
            'staff_id' => $this->request->getPost('staff_id'),
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'role'     => $this->request->getPost('role')
        ];

        // Simple validation
        if (empty($data['staff_id']) || empty($data['name']) || empty($data['email']) || empty($data['password']) || empty($data['role'])) {
            return redirect()->to('/register')->with('error', 'All fields are required.');
        }

        // Hash the password
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);

        // Save the user
        if ($model->save($data)) {
            return redirect()->to('/login')->with('success', 'Registration successful! Please login.');
        } else {
            return redirect()->to('/register')->with('error', 'Registration failed. Staff ID or Email might already exist.');
        }
    }
}