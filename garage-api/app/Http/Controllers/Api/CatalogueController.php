<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\FirestoreService;
use Illuminate\Http\Request;

class CatalogueController extends Controller
{
    protected FirestoreService $firestore;

    public function __construct(FirestoreService $firestore)
    {
        $this->firestore = $firestore;
    }

    public function getMarques()
    {
        $marques = $this->firestore->getMarques();
        
        return response()->json([
            'success' => true,
            'data' => $marques,
            'count' => count($marques)
        ]);
    }

    public function getTypes()
    {
        $types = $this->firestore->getTypesVoiture();
        
        return response()->json([
            'success' => true,
            'data' => $types,
            'count' => count($types)
        ]);
    }

    public function getSourcesEnergie()
    {
        $sources = $this->firestore->getSourcesEnergie();
        
        return response()->json([
            'success' => true,
            'data' => $sources,
            'count' => count($sources)
        ]);
    }

    public function getDefauts()
    {
        $defauts = $this->firestore->getDefauts();
        
        return response()->json([
            'success' => true,
            'data' => $defauts,
            'count' => count($defauts)
        ]);
    }

    public function getEtats()
    {
        $etats = $this->firestore->getEtatsVoiture();
        
        return response()->json([
            'success' => true,
            'data' => $etats,
            'count' => count($etats)
        ]);
    }

    public function getAll()
    {
        return response()->json([
            'success' => true,
            'data' => [
                'marques' => $this->firestore->getMarques(),
                'types' => $this->firestore->getTypesVoiture(),
                'sources_energie' => $this->firestore->getSourcesEnergie(),
                'defauts' => $this->firestore->getDefauts(),
                'etats' => $this->firestore->getEtatsVoiture(),
            ]
        ]);
    }
}