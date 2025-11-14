<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Podcast; 
class PodcastController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $podcasts=Podcast::with('user')->get();
        return ['podcasts'=> $podcasts];
    }

    /**
     * Show the form for creating a new resource.
     */
  
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!in_array(auth()->user()->role, ['animateur', 'admin'])){return ['message'=>'Non autorisé. Seuls les animateurs et admins peuvent créer des podcasts.'];
        }
        $validated = $request->validate([
           'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image_url' => 'nullable|string',
            'genre' => 'required|string|max:255'
        ]);
        $podcast=auth()->user()->podcasts()->create($validated);
        return [
                    'message' => 'Podcast créé avec succès',
                    'podcast' => $podcast
        ];
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $podcast = Podcast::with('user','episodes')->find($id);
        if(!$podcast){
            return ['message'=>'Podcast non trouvé'];
        }
        return ['podcast'=>$podcast];
    }

    
   
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $podcast = Podcast::find($id);
    if(!$podcast){
        return ['message' => 'Podcast non trouvé'];

    }
     $user = auth()->user();
     if($user->role !== 'admin' && $podcast->user_id !== $user->id){
        return ['message' => 'Non autorisé. Vous ne pouvez modifier que vos propres podcasts.'];
     }
     $validated = $request->validate([
        'title' => 'sometimes|string|max:255',
        'description' => 'sometimes|string',
        'image_url' => 'nullable|string',
        'genre' => 'sometimes|string|max:255'
    ]);
    $podcast->update($validated);
    return[
        'message' => 'Podcast modifié avec succès',
        'podcast' => $podcast
    ];
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    $podcast = Podcast::find($id);
    
    
    if (!$podcast) {
       return [
            'message' => 'Podcast non trouvé'
        ];
    }
    
    
    $user = auth()->user();
    if ($user->role !== 'admin' && $podcast->user_id !== $user->id) {
        return [
            'message' => 'Non autorisé. Vous ne pouvez supprimer que vos propres podcasts.'
        ];
    }
    
    
    $podcast->delete();
    
    return [
        'message' => 'Podcast supprimé avec succès'
    ];
}
}
