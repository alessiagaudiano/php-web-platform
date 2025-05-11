<?php namespace App\Controllers;

use App\Models\RecipeModel;
use App\Models\IngredientModel;
use Config\Database;

class RecipesController extends BaseController
{
    protected $recipeModel;
    protected $ingredientModel;
    protected $db;

    public function __construct()
    {
        $this->recipeModel = new RecipeModel();
        $this->ingredientModel = new IngredientModel();
        $this->db = Database::connect(); // <- Datenbank-Instanz setzen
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
        // Validierungsregeln
        $rules = [
            'name' => 'required|min_length[3]|max_length[255]',
            'ingredients' => 'required',
            'difficulty' => 'required|in_list[Easy,Medium,Hard]',
            'instructions' => 'required'
        ];

        // Formularvalidierung
        if (!$this->validate($rules)) {
            // Im Fehlerfall zurück zum Formular mit den Eingabewerten und Fehlernachrichten
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Rezeptmodell instanziieren
        $recipeModel = new RecipeModel();

        // Rezeptdaten aus dem Formular holen
        $data = [
            'name' => $this->request->getPost('name'),
            'difficulty' => $this->request->getPost('difficulty'),
            'instructions' => $this->request->getPost('instructions'),
            // Hier kannst du auch 'ingredients' oder andere Felder hinzufügen, je nach Bedarf
        ];

        // Rezept in der Datenbank aktualisieren
        if (!$recipeModel->update($id, $data)) {
            // Wenn das Rezept nicht gefunden wurde oder ein Fehler bei der Aktualisierung auftritt
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Rezept nicht gefunden oder Fehler bei der Aktualisierung');
        }

        // Erfolgreiche Aktualisierung und Weiterleitung
        return redirect()->to("/recipes/$id")->with('message', 'Recipe updated successfully');
    }



    public function create()
    {
        return view('recipes/create', [
            'title' => 'Submit New Recipe'
        ]);
    }
    

//    public function store()
//    {
//        $rules = [
//            'name' => 'required|min_length[3]|max_length[255]',
//            'ingredients' => 'required',
//            'difficulty' => 'required|in_list[Easy,Medium,Hard]',
//            'instructions' => 'required'
//        ];
//
//        if (!$this->validate($rules)) {
//            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
//        }
//        $data = [
//            'name'         => $this->request->getPost('name'),
//            'ingredients'  => $this->request->getPost('ingredients'),
//            'difficulty'   => $this->request->getPost('difficulty'),
//            'instructions' => $this->request->getPost('instructions'),
//            'user_id'      => auth()->id() // falls du Benutzer speicherst
//        ];
//
//        // Modell laden und speichern
//        $recipeModel = new RecipeModel(); // oder dein Modellname
//        $recipeModel->insert($data);
//
//        return redirect()->to('/recipes')->with('message', 'Rezept erfolgreich gespeichert!');
//        // Process form data and save to database
//        // Redirect to recipe list or show success message
//    }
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

        // Rezept speichern
        $recipeData = [
            'name' => $this->request->getPost('name'),
            'Difficulty' => $this->request->getPost('difficulty'),
            'RecipeSteps' => $this->request->getPost('instructions'),
            'user_id' => auth()->id()
        ];

        $recipeId = $this->recipeModel->insert($recipeData);

        // Zutaten verarbeiten
        $ingredientNames = explode(',', $this->request->getPost('ingredients'));
        $ingredientModel = new \App\Models\IngredientModel();

        foreach ($ingredientNames as $name) {
            $cleanName = trim(strtolower($name));
            if (empty($cleanName)) continue;

            // existiert Zutat schon?
            $ingredient = $ingredientModel->where('name', $cleanName)->first();
            if (!$ingredient) {
                $ingredientId = $ingredientModel->insert(['name' => $cleanName]);
            } else {
                $ingredientId = $ingredient['id'];
            }

            // Beziehung in recipe_ingredients speichern
            $this->db->table('recipe_ingredients')->insert([
                'recipe_id' => $recipeId,
                'ingredient_id' => $ingredientId
            ]);
        }

        return redirect()->to('/recipes')->with('message', 'Rezept erfolgreich gespeichert!');
    }
}