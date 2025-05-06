<?php namespace App\Models;

use CodeIgniter\Model;

class RecipeModel extends Model
{
    protected $table = 'recipes';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'Difficulty', 'RecipeSteps', 'user_id'];
    protected $useTimestamps = true;

    public function getRecipesWithIngredients()
    {
        $builder = $this->db->table('recipes r');
        $builder->select('r.*, u.username, GROUP_CONCAT(i.name SEPARATOR ", ") as ingredients');
        $builder->join('users u', 'u.id = r.user_id');
        $builder->join('recipe_ingredients ri', 'ri.recipe_id = r.id');
        $builder->join('ingredients i', 'i.id = ri.ingredient_id');
        $builder->groupBy('r.id');
       // $builder->orderBy('r.created_at', 'DESC');

        return $builder->get()->getResultArray();
    }

    public function getRecipeWithIngredients($id)
    {
        return $this->select('recipes.*, users.username, GROUP_CONCAT(ingredients.name SEPARATOR ", ") as ingredients')
            ->join('users', 'users.id = recipes.user_id')
            ->join('recipe_ingredients', 'recipe_ingredients.recipe_id = recipes.id')
            ->join('ingredients', 'ingredients.id = recipe_ingredients.ingredient_id')
            ->where('recipes.id', $id)
            ->groupBy('recipes.id')
            ->first();
    }

    public function searchByIngredients(array $ingredients)
    {
        $count = count($ingredients);
        $placeholders = implode(',', array_fill(0, $count, '?'));

        $subquery = $this->db->table('recipe_ingredients ri')
            ->select('ri.recipe_id')
            ->join('ingredients i', 'i.id = ri.ingredient_id')
            ->whereIn('i.name', $ingredients)
            ->groupBy('ri.recipe_id')
            ->having('COUNT(DISTINCT i.name)', $count)
            ->getCompiledSelect();

        $builder = $this->db->table('recipes r');
        $builder->select('r.*, u.username, GROUP_CONCAT(i.name SEPARATOR ", ") as ingredients');
        $builder->join('users u', 'u.id = r.user_id');
        $builder->join('recipe_ingredients ri', 'ri.recipe_id = r.id');
        $builder->join('ingredients i', 'i.id = ri.ingredient_id');
        $builder->where("r.id IN ($subquery)", null, false);
        $builder->groupBy('r.id');

        return $builder->get()->getResultArray();
    }

    // Other methods...
}