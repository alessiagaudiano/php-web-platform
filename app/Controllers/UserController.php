<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class UserController extends BaseController
{
    protected $userModel;

//    public function __construct()
//    {
//        $this->userModel = new UserModel();
//    }

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('security'); // Helper für Hashing
        $this->load->model('User_model'); // Model für Benutzeroperationen
    }

    public function register()
    {
        // Formular-Daten holen
        $username = $this->input->post('username');
        $email = $this->input->post('email');
        $password = $this->input->post('password');
        $role = 'user';  // Standardrolle, dies kann später geändert werden

        // Benutzer-Daten vorbereiten
        $data = [
            'username' => $username,
            'email'    => $email,
            'password' => $password,  // Shield kümmert sich um das Hashing
            'role'     => $role,
        ];

        // Benutzer in die Datenbank einfügen, Shield übernimmt das Hashing
        if ($this->User_model->insert($data)) {
            // Erfolgreiche Registrierung, Benutzer weiterleiten
            redirect('login');
        } else {
            // Fehlerbehandlung
            echo 'Fehler beim Erstellen des Benutzers.';
        }
    }




    /**
     * Zeige alle Nutzer (nur für Admin)
     */
    public function index()
    {
        $users = $this->userModel->getUsersWithRecipeCounts();
        return view('admin/users/index', ['users' => $users]);
    }

    /**
     * Befördere Nutzer zum Admin
     */
    public function promote($id)
    {
        if ($this->userModel->promoteToAdmin((int) $id)) {
            return redirect()->back()->with('message', 'User promoted to admin.');
        }
        return redirect()->back()->with('error', 'Promotion failed.');
    }




}
