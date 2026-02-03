<?php

namespace App\Helpers;

class ApiHelper
{
    /**
     * Format de réponse API standard
     */
    public static function successResponse($data = null, string $message = '', int $statusCode = 200)
    {
        $response = [
            'success' => true,
        ];
        
        if ($message) {
            $response['message'] = $message;
        }
        
        if ($data !== null) {
            $response['data'] = $data;
        }
        
        return response()->json($response, $statusCode);
    }

    /**
     * Format d'erreur API standard
     */
    public static function errorResponse(string $message, int $statusCode = 400, array $errors = [])
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];
        
        if (!empty($errors)) {
            $response['errors'] = $errors;
        }
        
        return response()->json($response, $statusCode);
    }

    /**
     * Valider les IDs de catalogue
     */
    public static function validateCatalogIds(array $data, \App\Services\FirestoreService $firestore): array
    {
        $errors = [];
        $collections = [
            'marque_id' => 'marques',
            'idMarque' => 'marques',
            'source_energie_id' => 'sources_energie',
            'idSourceEnergie' => 'sources_energie',
            'type_id' => 'types_voiture',
            'idType' => 'types_voiture',
            'defaut_id' => 'defauts',
            'idDefaut' => 'defauts',
            'etat_voiture_id' => 'etats_voiture',
            'idEtatVoiture' => 'etats_voiture',
        ];
        
        foreach ($collections as $field => $collection) {
            if (isset($data[$field]) && !empty($data[$field])) {
                if (!$firestore->documentExists($collection, $data[$field])) {
                    $errors[$field] = "L'ID {$data[$field]} n'existe pas dans la collection {$collection}";
                }
            }
        }
        
        return $errors;
    }
}