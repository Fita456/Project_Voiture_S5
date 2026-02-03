<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\FirestoreService;
use App\Helpers\ApiHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VoitureController extends Controller
{
    protected FirestoreService $firestore;

    public function __construct(FirestoreService $firestore)
    {
        $this->firestore = $firestore;
    }

    // GET /api/voitures
    public function index(Request $request)
    {
        $userId = $request->user_id; // Récupéré du middleware
        
        $voitures = $this->firestore->getVoituresByUser($userId);
        
        return ApiHelper::successResponse($voitures, '', 200);
    }

    // POST /api/voitures
    public function store(Request $request)
    {
        $userId = $request->user_id; // Récupéré du middleware
        
        $validator = Validator::make($request->all(), [
            'id' => 'required|string|max:50',
            'modele' => 'required|string|max:50',
            'idMarque' => 'required|string|max:50',
            'idSourceEnergie' => 'required|string|max:50',
            'matricule' => 'required|string|max:20|unique:voitures,matricule',
            'idType' => 'required|string|max:50',
            'idProprio' => 'required|string|max:50',
        ], [
            'matricule.unique' => 'Ce numéro d\'immatriculation est déjà utilisé.',
        ]);

        if ($validator->fails()) {
            return ApiHelper::errorResponse('Validation échouée', 422, $validator->errors()->toArray());
        }

        // Vérifier que l'utilisateur est le propriétaire
        if ($request->idProprio !== $userId) {
            return ApiHelper::errorResponse('Vous ne pouvez pas ajouter une voiture pour un autre utilisateur.', 403);
        }

        // Vérifier l'existence des IDs de catalogue
        $catalogErrors = ApiHelper::validateCatalogIds([
            'idMarque' => $request->idMarque,
            'idSourceEnergie' => $request->idSourceEnergie,
            'idType' => $request->idType,
        ], $this->firestore);
        
        if (!empty($catalogErrors)) {
            return ApiHelper::errorResponse('IDs de catalogue invalides', 422, $catalogErrors);
        }

        $data = [
            'id' => $request->id,
            'modele' => $request->modele,
            'idMarque' => $request->idMarque,
            'idSourceEnergie' => $request->idSourceEnergie,
            'matricule' => $request->matricule,
            'idType' => $request->idType,
            'utilisateur_id' => $request->idProprio,
        ];

        $success = $this->firestore->setVoiture($request->id, $data);
        
        if (!$success) {
            return ApiHelper::errorResponse('Erreur lors de la création de la voiture.', 500);
        }

        return ApiHelper::successResponse($data, 'Voiture créée avec succès.', 201);
    }

    // GET /api/voitures/{id}
    public function show(Request $request, $id)
    {
        $userId = $request->user_id; // Récupéré du middleware
        
        $voiture = $this->firestore->getVoiture($id);
        
        if (!$voiture) {
            return ApiHelper::errorResponse('Voiture non trouvée.', 404);
        }
        
        // Vérifier que l'utilisateur est propriétaire
        $utilisateurId = $voiture['utilisateur_id'] ?? $voiture['idProprio'] ?? null;
        if ($utilisateurId !== $userId) {
            return ApiHelper::errorResponse('Accès non autorisé.', 403);
        }
        
        return ApiHelper::successResponse($voiture);
    }

    // PUT /api/voitures/{id}
    public function update(Request $request, $id)
    {
        $userId = $request->user_id; // Récupéré du middleware
        
        $voiture = $this->firestore->getVoiture($id);
        
        if (!$voiture) {
            return ApiHelper::errorResponse('Voiture non trouvée.', 404);
        }
        
        // Vérifier que l'utilisateur est propriétaire
        $utilisateurId = $voiture['utilisateur_id'] ?? $voiture['idProprio'] ?? null;
        if ($utilisateurId !== $userId) {
            return ApiHelper::errorResponse('Accès non autorisé.', 403);
        }

        $validator = Validator::make($request->all(), [
            'modele' => 'sometimes|string|max:50',
            'idMarque' => 'sometimes|string|max:50',
            'idSourceEnergie' => 'sometimes|string|max:50',
            'matricule' => 'sometimes|string|max:20',
            'idType' => 'sometimes|string|max:50',
        ]);

        if ($validator->fails()) {
            return ApiHelper::errorResponse('Validation échouée', 422, $validator->errors()->toArray());
        }

        // Vérifier les IDs de catalogue si présents
        $catalogErrors = ApiHelper::validateCatalogIds([
            'idMarque' => $request->idMarque,
            'idSourceEnergie' => $request->idSourceEnergie,
            'idType' => $request->idType,
        ], $this->firestore);
        
        if (!empty($catalogErrors)) {
            return ApiHelper::errorResponse('IDs de catalogue invalides', 422, $catalogErrors);
        }

        $data = $request->only([
            'modele', 'idMarque', 'idSourceEnergie', 'matricule', 'idType'
        ]);
        
        if (empty($data)) {
            return ApiHelper::errorResponse('Aucune donnée à mettre à jour.', 400);
        }

        $success = $this->firestore->updateVoiture($id, $data);
        
        if (!$success) {
            return ApiHelper::errorResponse('Erreur lors de la mise à jour de la voiture.', 500);
        }

        return ApiHelper::successResponse(null, 'Voiture mise à jour avec succès.');
    }

    // DELETE /api/voitures/{id}
    public function destroy(Request $request, $id)
    {
        $userId = $request->user_id; // Récupéré du middleware
        
        $voiture = $this->firestore->getVoiture($id);
        
        if (!$voiture) {
            return ApiHelper::errorResponse('Voiture non trouvée.', 404);
        }
        
        // Vérifier que l'utilisateur est propriétaire
        $utilisateurId = $voiture['utilisateur_id'] ?? $voiture['idProprio'] ?? null;
        if ($utilisateurId !== $userId) {
            return ApiHelper::errorResponse('Accès non autorisé.', 403);
        }

        $success = $this->firestore->deleteVoiture($id);
        
        if (!$success) {
            return ApiHelper::errorResponse('Erreur lors de la suppression de la voiture.', 500);
        }

        return ApiHelper::successResponse(null, 'Voiture supprimée avec succès.');
    }

    // GET /api/voitures/{id}/problemes
    public function getProblemes(Request $request, $id)
    {
        $userId = $request->user_id; // Récupéré du middleware
        
        $voiture = $this->firestore->getVoiture($id);
        
        if (!$voiture) {
            return ApiHelper::errorResponse('Voiture non trouvée.', 404);
        }
        
        // Vérifier que l'utilisateur est propriétaire
        $utilisateurId = $voiture['utilisateur_id'] ?? $voiture['idProprio'] ?? null;
        if ($utilisateurId !== $userId) {
            return ApiHelper::errorResponse('Accès non autorisé.', 403);
        }

        $problemes = $this->firestore->getProblemesByVoiture($id);

        return ApiHelper::successResponse($problemes);
    }
}