<?php namespace App\Models;

use CodeIgniter\Model;

class IngredientModel extends Model
{
    protected $table = 'ingredients';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name'];
    protected $useTimestamps = true;
    protected $validationRules = [
        'name' => 'required|min_length[2]|max_length[100]|is_unique[ingredients.name]'
    ];
    protected $validationMessages = [
        'name' => [
            'is_unique' => 'This ingredient already exists'
        ]
    ];

    /**
     * Get ingredient by name
     */
    public function getByName(string $name)
    {
        return $this->where('name', $name)->first();
    }

    /**
     * Get or create ingredient (returns ID)
     */
    public function getOrCreate(string $name): int
    {
        $ingredient = $this->getByName($name);

        if ($ingredient) {
            return $ingredient['id'];
        }

        $data = ['name' => $name];
        if (!$this->insert($data)) {
            throw new \RuntimeException('Failed to create ingredient: ' . $this->errors());
        }

        return $this->getInsertID();
    }

    /**
     * Get ingredients by recipe ID
     */
    public function getByRecipe(int $recipeId)
    {
        return $this->select('ingredients.*')
            ->join('recipe_ingredients', 'recipe_ingredients.ingredient_id = ingredients.id')
            ->where('recipe_ingredients.recipe_id', $recipeId)
            ->findAll();
    }

    /**
     * Get all ingredients with recipe count
     */
    public function getAllWithCount()
    {
        return $this->select('ingredients.*, COUNT(recipe_ingredients.recipe_id) as recipe_count')
            ->join('recipe_ingredients', 'recipe_ingredients.ingredient_id = ingredients.id', 'left')
            ->groupBy('ingredients.id')
            ->orderBy('name', 'ASC')
            ->findAll();
    }

    /**
     * Link ingredient to recipe
     */
    public function linkToRecipe(int $ingredientId, int $recipeId): bool
    {
        $db = \Config\Database::connect();
        $builder = $db->table('recipe_ingredients');

        return $builder->insert([
            'ingredient_id' => $ingredientId,
            'recipe_id' => $recipeId
        ]);
    }

    /**
     * Unlink ingredient from recipe
     */
    public function unlinkFromRecipe(int $ingredientId, int $recipeId): bool
    {
        $db = \Config\Database::connect();
        $builder = $db->table('recipe_ingredients');

        return $builder->where([
            'ingredient_id' => $ingredientId,
            'recipe_id' => $recipeId
        ])->delete();
    }

    /**
     * Process comma-separated ingredient list
     * Returns array of ingredient IDs
     */
    public function processIngredientList(string $ingredientList): array
    {
        $ingredients = array_map('trim', explode(',', strtolower($ingredientList)));
        $ingredientIds = [];

        foreach ($ingredients as $ingredient) {
            if (!empty($ingredient)) {
                $ingredientIds[] = $this->getOrCreate($ingredient);
            }
        }

        return $ingredientIds;
    }
}