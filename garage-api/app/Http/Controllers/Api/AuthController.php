<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\FirestoreService;
use App\Helpers\ApiHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    protected FirestoreService $firestore;

    public function __construct(FirestoreService $firestore)
    {
        $this->firestore = $firestore;
    }

    // POST /api/auth/register
    public function register(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'nom'       => 'required|string|min:3|max:100',
                'email'     => 'required|email|max:100',
                'telephone' => 'required|string|min:6|max:20',
                'password'  => 'required|string|min:6|max:100',
            ]);

            if ($validator->fails()) {
                return ApiHelper::errorResponse('Validation échouée', 422, $validator->errors()->toArray());
            }

            // Vérifier si email déjà utilisé
            $existing = $this->firestore->findUserByEmail($request->email);
            if ($existing) {
                return ApiHelper::errorResponse('Cet email est déjà utilisé.', 409);
            }

            // Créer l'utilisateur dans Firestore
            $userData = [
                'nom'          => $request->nom,
                'email'        => $request->email,
                'telephone'    => $request->telephone,
                'mot_de_passe' => Hash::make($request->password),
                'createdAt'    => date('Y-m-d H:i:s'),
                'updatedAt'    => date('Y-m-d H:i:s'),
            ];

            $createdId = $this->firestore->createUser($userData);
            
            if (!$createdId) {
                return ApiHelper::errorResponse('Erreur lors de la création du compte.', 500);
            }

            // Générer un token simple
            $token = $this->generateSimpleToken($createdId);

            $userResponse = [
                'id'        => $createdId,
                'nom'       => $request->nom,
                'email'     => $request->email,
                'telephone' => $request->telephone,
            ];

            return ApiHelper::successResponse([
                'user'  => $userResponse,
                'token' => $token,
            ], 'Utilisateur créé avec succès.', 201);
            
        } catch (\Exception $e) {
            \Log::error('Register exception: ' . $e->getMessage());
            
            return ApiHelper::errorResponse('Erreur serveur lors de l\'inscription.', 500);
        }
    }

    // POST /api/auth/login
    public function login(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'username' => 'required|email',
                'password' => 'required|string',
            ]);

            if ($validator->fails()) {
                return ApiHelper::errorResponse('Validation échouée', 422, $validator->errors()->toArray());
            }

            // Utiliser la méthode d'authentification du service
            $user = $this->firestore->authenticateUser($request->username, $request->password);
            
            if (!$user) {
                return ApiHelper::errorResponse('Email ou mot de passe incorrect.', 401);
            }
            
            // Générer un token
            $token = $this->generateSimpleToken($user['id']);

            $userResponse = [
                'id'        => $user['id'],
                'nom'       => $user['nom'] ?? 'Utilisateur',
                'email'     => $user['email'] ?? null,
                'telephone' => $user['telephone'] ?? null,
            ];

            return ApiHelper::successResponse([
                'user'  => $userResponse,
                'token' => $token,
            ], 'Connexion réussie.');
            
        } catch (\Exception $e) {
            \Log::error('Login exception: ' . $e->getMessage());
            
            return ApiHelper::errorResponse('Erreur serveur lors de la connexion.', 500);
        }
    }

    // POST /api/auth/logout
    public function logout(Request $request)
    {
        return ApiHelper::successResponse(null, 'Déconnexion réussie.');
    }

    // GET /api/auth/me
    public function me(Request $request)
    {
        $userId = self::getUserIdFromToken($request);
        
        if (!$userId) {
            return ApiHelper::errorResponse('Non authentifié.', 401);
        }

        $user = $this->firestore->getUserById($userId);

        if (!$user) {
            return ApiHelper::errorResponse('Utilisateur non trouvé.', 404);
        }

        $userResponse = [
            'id'        => $user['id'],
            'nom'       => $user['nom'] ?? null,
            'email'     => $user['email'] ?? null,
            'telephone' => $user['telephone'] ?? null,
        ];

        return ApiHelper::successResponse($userResponse);
    }

    // Méthode pour extraire l'user_id du token
    public static function getUserIdFromToken(Request $request): ?string
    {
        $token = $request->bearerToken();
        
        if (!$token) {
            return null;
        }

        $payload = self::verifyToken($token);
        
        if (!$payload || !isset($payload['sub'])) {
            return null;
        }

        return $payload['sub'];
    }

    // Méthode de génération de token simplifiée
    private function generateSimpleToken(string $userId): string
    {
        $payload = [
            'sub' => $userId,
            'iat' => time(),
            'exp' => time() + (60 * 60 * 24 * 7), // 7 jours
        ];
        
        return base64_encode(json_encode($payload));
    }

    // Méthode pour vérifier le token
    public static function verifyToken($token): ?array
    {
        try {
            $payload = json_decode(base64_decode($token), true);
            
            if (!$payload || !isset($payload['sub']) || $payload['exp'] < time()) {
                return null;
            }
            
            return $payload;
        } catch (\Exception $e) {
            return null;
        }
    }
}