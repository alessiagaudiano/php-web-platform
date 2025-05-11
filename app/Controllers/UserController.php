<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class UserController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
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
