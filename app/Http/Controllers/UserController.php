<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if(auth()->user()->role!== 'admin'){
            return['message' => 'Non autorisé. Accès réservé aux administrateurs.'];
        }
        $users=User::with('podcasts')->get();
        return ['users'=>$users];
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if(auth()->user()->role!== 'admin'){
            return['message' => 'Non autorisé. Accès réservé aux administrateurs.'];
        }
        $validated = $request -> validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:user,animateur,admin'
        ]);
        $user = User::create([
            'first_name'=>'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:user,animateur,admin'
        ]);
         return [
            'message' => 'Utilisateur créé avec succès',
            'user' => $user
        ];
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        if (auth()->user()->role !== 'admin') {
            return ['message' => 'Non autorisé. Accès réservé aux administrateurs.'];
        }
        
        
        $user = User::with('podcasts')->find($id);
        
        if (!$user) {
            return ['message' => 'Utilisateur non trouvé'];
        }
        
        return ['user' => $user];
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function update(string $id)
    {
         if (auth()->user()->role !== 'admin') {
            return ['message' => 'Non autorisé. Accès réservé aux administrateurs.'];
        }
         $user = User::find($id);
        
        if (!$user) {
            return ['message' => 'Utilisateur non trouvé'];
        }
         $validated = $request->validate([
            'first_name' => 'sometimes|string|max:255',
            'last_name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $id,
            'password' => 'sometimes|string|min:8',
            'role' => 'sometimes|in:user,animateur,admin'
        ]);
         $user->update($validated);
        
        return [
            'message' => 'Utilisateur modifié avec succès',
            'user' => $user
        ];
    }

    
    public function destroy(string $id)
    {
        if (auth()->user()->role !== 'admin') {
            return ['message' => 'Non autorisé. Accès réservé aux administrateurs.'];
        }
        
        $user = User::find($id);
        
        if (!$user) {
            return ['message' => 'Utilisateur non trouvé'];
        }
        
       
        if ($user->id === auth()->user()->id) {
            return ['message' => 'Vous ne pouvez pas vous supprimer vous-même.'];
        }
        
      
        $user->delete();
        
        return ['message' => 'Utilisateur supprimé avec succès'];
    }
}
