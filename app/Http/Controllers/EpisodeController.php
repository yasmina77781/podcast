<?php

namespace App\Http\Controllers;

use App\Models\Episode;
use App\Models\Podcast;
use Illuminate\Http\Request;

class EpisodeController extends Controller
{
   
    public function index($podcast_id)
    {
        
        $podcast = Podcast::find($podcast_id);
        
        if (!$podcast) {
            return [
                'message' => 'Podcast non trouvé'
            ];
        }
        
       
        $episodes = $podcast->episodes;
        
        return [
            'episodes' => $episodes
        ];
    }

    
    public function show($id)
    {
        
        $episode = Episode::with('podcast')->find($id);
        
        if (!$episode) {
            return [
                'message' => 'Épisode non trouvé'
            ];
        }
        
        return [
            'episode' => $episode
        ];
    }

    /**
     * Créer un épisode pour un podcast
     */
    public function store(Request $request, $podcast_id)
    {
        
        $podcast = Podcast::find($podcast_id);
        
        if (!$podcast) {
            return [
                'message' => 'Podcast non trouvé'
            ];
        }
        
        
        $user = auth()->user();
        if ($user->role !== 'admin' && $podcast->user_id !== $user->id) {
            return [
                'message' => 'Non autorisé. Vous ne pouvez ajouter des épisodes qu\'à vos propres podcasts.'
            ];
        }
        
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'audio_url' => 'required|string',
            'duration' => 'nullable|integer',
            'published_at' => 'nullable|date'
        ]);
        
       
        $episode = $podcast->episodes()->create($validated);
        
        return [
            'message' => 'Épisode créé avec succès',
            'episode' => $episode
        ];
    }

    
    public function update(Request $request, $id)
    {
        
        $episode = Episode::with('podcast')->find($id);
        
        if (!$episode) {
            return [
                'message' => 'Épisode non trouvé'
            ];
        }
        
       
        $user = auth()->user();
        if ($user->role !== 'admin' && $episode->podcast->user_id !== $user->id) {
            return [
                'message' => 'Non autorisé. Vous ne pouvez modifier que les épisodes de vos propres podcasts.'
            ];
        }
        
     
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'audio_url' => 'sometimes|string',
            'duration' => 'nullable|integer',
            'published_at' => 'nullable|date'
        ]);
        
        
        $episode->update($validated);
        
        return [
            'message' => 'Épisode modifié avec succès',
            'episode' => $episode
        ];
    }

   
    public function destroy($id)
    {
        
        $episode = Episode::with('podcast')->find($id);
        
        if (!$episode) {
            return[
                'message' => 'Épisode non trouvé'
            ];
        }
        
        // Vérifier les permissions (propriétaire du podcast parent ou admin)
        $user = auth()->user();
        if ($user->role !== 'admin' && $episode->podcast->user_id !== $user->id) {
            return[
                'message' => 'Non autorisé. Vous ne pouvez supprimer que les épisodes de vos propres podcasts.'
            ];
        }
        
        // Supprimer
        $episode->delete();
        
        return [
            'message' => 'Épisode supprimé avec succès'
        ];
    }
}