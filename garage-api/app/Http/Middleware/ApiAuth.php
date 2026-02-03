<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Log;

class ApiAuth
{
    public function handle(Request $request, Closure $next)
    {
        // Routes publiques qui ne nécessitent pas de token
        $publicRoutes = [
            'api/auth/register',
            'api/auth/login',
            'api/catalogue/',
            'api/debug/',
        ];
        
        $currentPath = $request->path();
        
        foreach ($publicRoutes as $publicRoute) {
            if (str_starts_with($currentPath, $publicRoute)) {
                Log::info('Route publique autorisée', ['route' => $currentPath]);
                return $next($request);
            }
        }
        
        // Pour les routes protégées, vérifier le token
        $token = $request->bearerToken();
        
        if (!$token) {
            Log::warning('Token manquant pour route protégée', ['route' => $currentPath]);
            return response()->json([
                'success' => false,
                'message' => 'Token d\'authentification manquant.',
            ], 401);
        }
        
        // Vérifier le token via AuthController
        $payload = AuthController::verifyToken($token);
        
        if (!$payload) {
            Log::warning('Token invalide', ['token' => substr($token, 0, 20) . '...']);
            return response()->json([
                'success' => false,
                'message' => 'Token invalide ou expiré.',
            ], 401);
        }
        
        Log::info('Token validé', ['user_id' => $payload['sub']]);
        
        // Ajouter l'ID utilisateur à la requête
        $request->merge(['user_id' => $payload['sub']]);
        $request->headers->set('X-User-ID', $payload['sub']);
        
        return $next($request);
    }
}