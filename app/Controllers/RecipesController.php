<?php namespace App\Controllers;

use App\Models\RecipeModel;
use App\Models\IngredientModel;

class RecipesController extends BaseController
{
    protected $recipeModel;
    protected $ingredientModel;

    public function __construct()
    {
        $this->recipeModel = new RecipeModel();
        $this->ingredientModel = new IngredientModel();
        helper(['form', 'url']);
    }

    public function index()
    {
        $data = [
            'recipes' => $this->recipeModel->getRecipesWithIngredients(),
            'title' => 'All Recipes'
        ];

        return view('recipes/index', $data);
    }

    public function search()
    {
        $ingredients = $this->request->getGet('ingredients');

        if (!empty($ingredients)) {
            $ingredientList = array_map('trim', explode(',', strtolower($ingredients)));
            $data['recipes'] = $this->recipeModel->searchByIngredients($ingredientList);
            $data['searchTerm'] = htmlspecialchars($ingredients);
        } else {
            $data['recipes'] = $this->recipeModel->getRecipesWithIngredients();
        }

        $data['title'] = 'Recipe Search';
        return view('recipes/index', $data);
    }

    public function view($id)
    {
        $recipe = $this->recipeModel->getRecipeWithIngredients($id);

        if (empty($recipe)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Recipe not found');
        }

        $data = [
            'recipe' => $recipe,
            'title' => $recipe['name']
        ];

        return view('recipes/view', $data);
    }


    // Other methods: create, edit, delete, etc.
    public function edit($id)
    {
        $recipe = $this->recipeModel->find($id);
        $ingredients = $this->ingredientModel->getByRecipe($id);

        return view('recipes/edit', [
            'recipe' => $recipe,
            'ingredientsList' => implode(', ', array_column($ingredients, 'name')),
            'title' => 'Edit Recipe'
        ]);
    }

    public function update($id)
    {
        $rules = [
            'name' => 'required|min_length[3]|max_length[255]',
            'ingredients' => 'required',
            'difficulty' => 'required|in_list[Easy,Medium,Hard]',
            'instructions' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Process update logic here
        // Then redirect with success message
        return redirect()->to("/recipes/$id")->with('message', 'Recipe updated successfully');
    }
    
    
    public function create()
    {
        return view('recipes/create', [
            'title' => 'Submit New Recipe'
        ]);
    }
    

    public function store()
    {
        $rules = [
            'name' => 'required|min_length[3]|max_length[255]',
            'ingredients' => 'required',
            'difficulty' => 'required|in_list[Easy,Medium,Hard]',
            'instructions' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = [
            'name'         => $this->request->getPost('name'),
            'ingredients'  => $this->request->getPost('ingredients'),
            'difficulty'   => $this->request->getPost('difficulty'),
            'instructions' => $this->request->getPost('instructions'),
            'user_id'      => auth()->id() // falls du Benutzer speicherst
        ];

        // Modell laden und speichern
        $recipeModel = new RecipeModel(); // oder dein Modellname
        $recipeModel->insert($data);

        return redirect()->to('/recipes')->with('message', 'Rezept erfolgreich gespeichert!');
        // Process form data and save to database
        // Redirect to recipe list or show success message
    }
}