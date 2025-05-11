<?php namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\Shield\Models\UserModel as ShieldUserModel;
use App\Entities\User;


class UserModel extends ShieldUserModel
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'username',
        'email',
        'password',
        'role',
        'active',
        'created_at',
        'updated_at',
        'deleted_at'
    ];
    protected $useTimestamps = true;
    protected $useSoftDeletes = true;
    protected $returnType = 'array';

    protected $validationRules = [
        'username' => 'required|min_length[3]|max_length[30]|is_unique[users.username,id,{id}]',
        'email'    => 'required|valid_email|is_unique[users.email,id,{id}]',
        'password' => 'required|min_length[8]',
        'role'     => 'required|in_list[user,admin]'
    ];

//    protected $beforeInsert = ['hashPassword'];
//    protected $beforeUpdate = ['hashPassword'];

    public function __construct()
    {
        parent::__construct();
    }

    // Methode zum Hashen des Passworts
    protected function hashPassword(array $data)
    {
        // Hashen des Passworts vor dem Einfügen
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_BCRYPT);
        }
        return $data;
    }

    public function create_user($data)
    {
        // Daten in die Tabelle 'user' einfügen
        $this->db->insert('user', $data);
    }

    /**
     * Get user by username with role
     */
    public function getUserWithRole(string $username)
    {
        return $this->select('users.*, auth_identities.secret as password')
            ->join('auth_identities', 'auth_identities.user_id = users.id')
            ->where('username', $username)
            ->first();
    }

    /**
     * Get all users with their roles (for admin)
     */
    public function getAllUsersWithRoles()
    {
        return $this->select('id, username, email, role, active, created_at')
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }

    /**
     * Promote user to admin
     */
    public function promoteToAdmin(int $userId): bool
    {
        return $this->update($userId, ['role' => 'admin']);
    }

    /**
     * Demote admin to regular user
     */
    public function demoteToUser(int $userId): bool
    {
        return $this->update($userId, ['role' => 'user']);
    }

    /**
     * Check if a user has specific role
     */
    public function hasRole(int $userId, string $role): bool
    {
        $user = $this->find($userId);
        return $user && $user['role'] === $role;
    }

    /**
     * Get all admins
     */
    public function getAdmins()
    {
        return $this->where('role', 'admin')->findAll();
    }

    /**
     * Automatically hash passwords before insert/update
     */
//    protected function hashPassword(array $data)
//    {
//        if (!isset($data['data']['password'])) {
//            return $data;
//        }
//
//        $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
//        return $data;
//    }

    /**
     * Count recipes by user
     */
    public function countRecipes(int $userId): int
    {
        $db = \Config\Database::connect();
        return $db->table('recipes')
            ->where('user_id', $userId)
            ->countAllResults();
    }

    /**
     * Get users with their recipe counts (for admin dashboard)
     */
    public function getUsersWithRecipeCounts()
    {
        return $this->select('users.*, COUNT(recipes.id) as recipe_count')
            ->join('recipes', 'recipes.user_id = users.id', 'left')
            ->groupBy('users.id')
            ->orderBy('users.created_at', 'DESC')
            ->findAll();
    }
}