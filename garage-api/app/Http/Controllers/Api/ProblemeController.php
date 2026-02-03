<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\FirestoreService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProblemeController extends Controller
{
    protected FirestoreService $firestore;

    public function __construct(FirestoreService $firestore)
    {
        $this->firestore = $firestore;
    }

    // POST /api/problemes
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'idVoiture' => 'required|string|max:50',
            'idDefaut' => 'required|string|max:50',
            'description' => 'required|string|min:10|max:500',
            'urgence' => 'required|in:low,normal,high',
            'idEtatVoiture' => 'required|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $userId = $request->user_id; // Récupéré du middleware
        
        // Vérifier que l'utilisateur est propriétaire de la voiture
        $voiture = $this->firestore->getVoiture($request->idVoiture);
        
        if (!$voiture) {
            return response()->json([
                'success' => false,
                'message' => 'Voiture non trouvée.',
            ], 404);
        }
        
        $utilisateurId = $voiture['utilisateur_id'] ?? $voiture['idProprio'] ?? null;
        if ($utilisateurId !== $userId) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé. Vous n\'êtes pas propriétaire de cette voiture.',
            ], 403);
        }

        $problemeId = $this->firestore->createProbleme([
            'voiture_id' => $request->idVoiture,
            'defaut_id' => $request->idDefaut,
            'description' => $request->description,
            'urgence' => $request->urgence,
            'etat_voiture_id' => $request->idEtatVoiture,
            'date_probleme' => now()->toDateTimeString(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Problème signalé avec succès.',
            'id' => $problemeId,
        ], 201);
    }

    // PUT /api/problemes/{id}
    public function update(Request $request, $id)
    {
        $userId = $request->user_id; // Récupéré du middleware
        
        // Récupérer le problème
        $probleme = $this->firestore->getProbleme($id);
        
        if (!$probleme) {
            return response()->json([
                'success' => false,
                'message' => 'Problème non trouvé.',
            ], 404);
        }
        
        // Vérifier que l'utilisateur est propriétaire de la voiture
        $voiture = $this->firestore->getVoiture($probleme['voiture_id']);
        
        if (!$voiture) {
            return response()->json([
                'success' => false,
                'message' => 'Voiture non trouvée.',
            ], 404);
        }
        
        $utilisateurId = $voiture['utilisateur_id'] ?? $voiture['idProprio'] ?? null;
        if ($utilisateurId !== $userId) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé. Vous n\'êtes pas propriétaire de cette voiture.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'description' => 'sometimes|string|min:10|max:500',
            'urgence' => 'sometimes|in:low,normal,high',
            'idEtatVoiture' => 'sometimes|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = [];
        if ($request->has('description')) $data['description'] = $request->description;
        if ($request->has('urgence')) $data['urgence'] = $request->urgence;
        if ($request->has('idEtatVoiture')) $data['idEtatVoiture'] = $request->idEtatVoiture;
        
        if (empty($data)) {
            return response()->json([
                'success' => false,
                'message' => 'Aucune donnée à mettre à jour.',
            ], 400);
        }

        $this->firestore->updateProbleme($id, $data);

        return response()->json([
            'success' => true,
            'message' => 'Problème mis à jour avec succès.',
        ]);
    }

    // DELETE /api/problemes/{id}
    public function destroy(Request $request, $id)
    {
        $userId = $request->user_id; // Récupéré du middleware
        
        // Récupérer le problème
        $probleme = $this->firestore->getProbleme($id);
        
        if (!$probleme) {
            return response()->json([
                'success' => false,
                'message' => 'Problème non trouvé.',
            ], 404);
        }
        
        // Vérifier que l'utilisateur est propriétaire de la voiture
        $voiture = $this->firestore->getVoiture($probleme['voiture_id']);
        
        if (!$voiture) {
            return response()->json([
                'success' => false,
                'message' => 'Voiture non trouvée.',
            ], 404);
        }
        
        $utilisateurId = $voiture['utilisateur_id'] ?? $voiture['idProprio'] ?? null;
        if ($utilisateurId !== $userId) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé. Vous n\'êtes pas propriétaire de cette voiture.',
            ], 403);
        }

        $this->firestore->deleteProbleme($id);

        return response()->json([
            'success' => true,
            'message' => 'Problème supprimé avec succès.',
        ]);
    }
}