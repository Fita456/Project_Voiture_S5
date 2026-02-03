<?php

namespace App\Services;

use Google\Cloud\Firestore\FirestoreClient;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;

class FirestoreService
{
    protected FirestoreClient $db;

    public function __construct()
    {
        try {
            $config = [
                'projectId' => env('FIREBASE_PROJECT_ID'),
                'keyFilePath' => base_path(env('FIREBASE_CREDENTIALS')),
            ];
            
            $this->db = new FirestoreClient($config);
        } catch (\Exception $e) {
            Log::error('Firestore connection error: ' . $e->getMessage());
            throw new \Exception('Impossible de se connecter à Firebase: ' . $e->getMessage());
        }
    }

    // ============================
    // UTILISATEURS
    // ============================

    public function findUserByEmail(string $email): ?array
    {
        try {
            $query = $this->db
                ->collection('utilisateurs')
                ->where('email', '==', $email)
                ->limit(1)
                ->documents();

            foreach ($query as $doc) {
                if ($doc->exists()) {
                    $data = $doc->data();
                    // S'assurer que tous les champs nécessaires existent
                    $data['id'] = $doc->id();
                    return $data;
                }
            }

            return null;
        } catch (\Exception $e) {
            Log::error('Error finding user by email: ' . $e->getMessage());
            return null;
        }
    }

    public function createUser(array $data): string
    {
        try {
            // Générer un ID unique
            $userId = 'user_' . time() . '_' . rand(1000, 9999);
            
            $data['createdAt'] = date('Y-m-d H:i:s');
            $data['updatedAt'] = date('Y-m-d H:i:s');
            
            $this->db->collection('utilisateurs')->document($userId)->set($data);
            
            return $userId;
        } catch (\Exception $e) {
            Log::error('Error creating user: ' . $e->getMessage());
            throw $e;
        }
    }

    public function getUserById(string $id): ?array
    {
        try {
            $docRef = $this->db->collection('utilisateurs')->document($id);
            $snapshot = $docRef->snapshot();

            if ($snapshot->exists()) {
                $data = $snapshot->data();
                $data['id'] = $snapshot->id();
                return $data;
            }

            return null;
        } catch (\Exception $e) {
            Log::error('Error getting user by id: ' . $e->getMessage());
            return null;
        }
    }

    // ============================
    // VOITURES
    // ============================

    public function getVoituresByUser(string $userId): array
    {
        try {
            $query = $this->db
                ->collection('voitures')
                ->where('utilisateur_id', '==', $userId)
                ->documents();
            
            $voitures = [];

            foreach ($query as $doc) {
                if ($doc->exists()) {
                    $data = $doc->data();
                    $data['id'] = $doc->id();
                    
                    // Renommer les champs pour correspondre à l'API
                    $data['idMarque'] = $data['marque_id'] ?? null;
                    $data['idSourceEnergie'] = $data['source_energie_id'] ?? null;
                    $data['idType'] = $data['type_id'] ?? null;
                    $data['idProprio'] = $data['utilisateur_id'] ?? null;
                    
                    $voitures[] = $data;
                }
            }

            return $voitures;
        } catch (\Exception $e) {
            Log::error('Error getting voitures by user: ' . $e->getMessage());
            return [];
        }
    }

    public function getVoiture(string $id): ?array
    {
        try {
            $docRef = $this->db->collection('voitures')->document($id);
            $snapshot = $docRef->snapshot();

            if ($snapshot->exists()) {
                $data = $snapshot->data();
                $data['id'] = $snapshot->id();
                
                // Renommer les champs pour correspondre à l'API
                $data['idMarque'] = $data['marque_id'] ?? null;
                $data['idSourceEnergie'] = $data['source_energie_id'] ?? null;
                $data['idType'] = $data['type_id'] ?? null;
                $data['idProprio'] = $data['utilisateur_id'] ?? null;
                
                return $data;
            }

            return null;
        } catch (\Exception $e) {
            Log::error('Error getting voiture: ' . $e->getMessage());
            return null;
        }
    }

    public function setVoiture(string $id, array $data): bool
    {
        try {
            // Adapter la structure pour Firestore
            $firestoreData = [
                'modele' => $data['modele'] ?? null,
                'marque_id' => $data['idMarque'] ?? null,
                'source_energie_id' => $data['idSourceEnergie'] ?? null,
                'matricule' => $data['matricule'] ?? null,
                'type_id' => $data['idType'] ?? null,
                'utilisateur_id' => $data['utilisateur_id'] ?? $data['idProprio'] ?? null,
                'updatedAt' => date('Y-m-d H:i:s'),
            ];
            
            if (!isset($data['createdAt'])) {
                $firestoreData['createdAt'] = date('Y-m-d H:i:s');
            }
            
            $this->db->collection('voitures')->document($id)->set($firestoreData);
            return true;
        } catch (\Exception $e) {
            Log::error('Error setting voiture: ' . $e->getMessage());
            return false;
        }
    }

    public function updateVoiture(string $id, array $data): bool
    {
        try {
            $updateData = [];
            
            if (isset($data['modele'])) $updateData['modele'] = $data['modele'];
            if (isset($data['idMarque'])) $updateData['marque_id'] = $data['idMarque'];
            if (isset($data['idSourceEnergie'])) $updateData['source_energie_id'] = $data['idSourceEnergie'];
            if (isset($data['matricule'])) $updateData['matricule'] = $data['matricule'];
            if (isset($data['idType'])) $updateData['type_id'] = $data['idType'];
            
            $updateData['updatedAt'] = date('Y-m-d H:i:s');
            
            $this->db->collection('voitures')->document($id)->set($updateData, ['merge' => true]);
            return true;
        } catch (\Exception $e) {
            Log::error('Error updating voiture: ' . $e->getMessage());
            return false;
        }
    }

    public function deleteVoiture(string $id): bool
    {
        try {
            $this->db->collection('voitures')->document($id)->delete();
            return true;
        } catch (\Exception $e) {
            Log::error('Error deleting voiture: ' . $e->getMessage());
            return false;
        }
    }

    // ============================
    // PROBLEMES
    // ============================

    public function createProbleme(array $data): string
    {
        try {
            $problemeId = 'pb_' . time() . '_' . rand(1000, 9999);
            
            $firestoreData = [
                'voiture_id' => $data['voiture_id'] ?? null,
                'defaut_id' => $data['defaut_id'] ?? null,
                'description' => $data['description'] ?? '',
                'urgence' => $data['urgence'] ?? 'normal',
                'etat_voiture_id' => $data['etat_voiture_id'] ?? 'etat_2',
                'date_probleme' => $data['date_probleme'] ?? date('Y-m-d H:i:s'),
                'createdAt' => date('Y-m-d H:i:s'),
                'updatedAt' => date('Y-m-d H:i:s'),
            ];
            
            $this->db->collection('problemes_voiture')->document($problemeId)->set($firestoreData);
            
            return $problemeId;
        } catch (\Exception $e) {
            Log::error('Error creating probleme: ' . $e->getMessage());
            throw $e;
        }
    }

    public function getProblemesByVoiture(string $voitureId): array
    {
        try {
            $query = $this->db
                ->collection('problemes_voiture')
                ->where('voiture_id', '==', $voitureId)
                ->documents();
            
            $problemes = [];

            foreach ($query as $doc) {
                if ($doc->exists()) {
                    $data = $doc->data();
                    $data['id'] = $doc->id();
                    $problemes[] = $data;
                }
            }

            return $problemes;
        } catch (\Exception $e) {
            Log::error('Error getting problemes by voiture: ' . $e->getMessage());
            return [];
        }
    }

    public function getProbleme(string $id): ?array
    {
        try {
            $docRef = $this->db->collection('problemes_voiture')->document($id);
            $snapshot = $docRef->snapshot();

            if ($snapshot->exists()) {
                $data = $snapshot->data();
                $data['id'] = $snapshot->id();
                return $data;
            }

            return null;
        } catch (\Exception $e) {
            Log::error('Error getting probleme: ' . $e->getMessage());
            return null;
        }
    }

    public function updateProbleme(string $id, array $data): bool
    {
        try {
            $updateData = [];
            
            if (isset($data['description'])) $updateData['description'] = $data['description'];
            if (isset($data['urgence'])) $updateData['urgence'] = $data['urgence'];
            if (isset($data['idEtatVoiture'])) $updateData['etat_voiture_id'] = $data['idEtatVoiture'];
            
            $updateData['updatedAt'] = date('Y-m-d H:i:s');
            
            $this->db->collection('problemes_voiture')->document($id)->set($updateData, ['merge' => true]);
            return true;
        } catch (\Exception $e) {
            Log::error('Error updating probleme: ' . $e->getMessage());
            return false;
        }
    }

    public function deleteProbleme(string $id): bool
    {
        try {
            $this->db->collection('problemes_voiture')->document($id)->delete();
            return true;
        } catch (\Exception $e) {
            Log::error('Error deleting probleme: ' . $e->getMessage());
            return false;
        }
    }

    // ============================
    // CATALOGUES
    // ============================

    public function getMarques(): array
    {
        return $this->getCollection('marques');
    }

    public function getTypesVoiture(): array
    {
        return $this->getCollection('types_voiture');
    }

    public function getSourcesEnergie(): array
    {
        return $this->getCollection('sources_energie');
    }

    public function getDefauts(): array
    {
        return $this->getCollection('defauts');
    }

    public function getEtatsVoiture(): array
    {
        return $this->getCollection('etats_voiture');
    }

    // ============================
    // METHODE GENERIQUE POUR COLLECTIONS
    // ============================

    private function getCollection(string $collectionName): array
    {
        try {
            $documents = $this->db->collection($collectionName)->documents();
            $items = [];
            
            foreach ($documents as $doc) {
                if ($doc->exists()) {
                    $data = $doc->data();
                    $data['id'] = $doc->id();
                    $items[] = $data;
                }
            }
            
            return $items;
        } catch (\Exception $e) {
            Log::error('Error getting collection ' . $collectionName . ': ' . $e->getMessage());
            return [];
        }
    }

    // ============================
    // AUTHENTIFICATION UTILISATEURS
    // ============================

    public function authenticateUser(string $email, string $password): ?array
    {
        try {
            $user = $this->findUserByEmail($email);
            
            if (!$user || !isset($user['mot_de_passe'])) {
                return null;
            }
            
            $storedPassword = $user['mot_de_passe'];
            
            // Vérifier si c'est un hash Bcrypt (commence par $2y$)
            if (Hash::check($password, $storedPassword)) {
                return $user;
            }
            
            return null;
        } catch (\Exception $e) {
            Log::error('Error authenticating user: ' . $e->getMessage());
            return null;
        }
    }

    // ============================
// METHODES UTILITAIRES
// ============================

/**
 * Vérifie si un document existe dans une collection
 */
public function documentExists(string $collection, string $id): bool
{
    try {
        $docRef = $this->db->collection($collection)->document($id);
        $snapshot = $docRef->snapshot();
        return $snapshot->exists();
    } catch (\Exception $e) {
        Log::error("Error checking document existence in {$collection}: " . $e->getMessage());
        return false;
    }
}

/**
 * Récupère un document par son ID
 */
public function getDocumentById(string $collection, string $id): ?array
{
    try {
        $docRef = $this->db->collection($collection)->document($id);
        $snapshot = $docRef->snapshot();

        if ($snapshot->exists()) {
            $data = $snapshot->data();
            $data['id'] = $snapshot->id();
            return $data;
        }

        return null;
    } catch (\Exception $e) {
        Log::error("Error getting document from {$collection}: " . $e->getMessage());
        return null;
    }
}

/**
 * Vérifie la validité des IDs de catalogue
 */
public function validateCatalogIds(array $ids): array
{
    $results = [];
    
    foreach ($ids as $collection => $id) {
        $results[$collection] = $this->documentExists($collection, $id);
    }
    
    return $results;
}

    // ============================
    // METHODES UTILITAIRES
    // ============================

    public function checkConnection(): bool
    {
        try {
            $this->db->collection('utilisateurs')->limit(1)->documents();
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}