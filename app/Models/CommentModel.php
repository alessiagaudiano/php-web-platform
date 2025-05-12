<?php namespace App\Models;

use CodeIgniter\Model;

class CommentModel extends Model
{
    protected $table = 'comments';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user', 'recipe_id', 'comment'];
    protected $useTimestamps = false;                               #modificar para usar fecha de edicion? necesario?
}?>