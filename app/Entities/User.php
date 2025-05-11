<?php

namespace App\Entities;

use CodeIgniter\Shield\Entities\User as ShieldUser;

class User extends ShieldUser
{
    protected $attributes = [
        'role' => null,
    ];

    public function getRole()
    {
        return $this->attributes['role'];
    }
}
