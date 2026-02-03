<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\AuthController;
use Symfony\Component\HttpFoundation\Response;

class AuthApiMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Vérifier le token d'authentification
        $userId = AuthController::getUserIdFromToken($request);
        
        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé. Token invalide ou expiré.',
            ], 401);
        }
        
        // Ajouter l'ID de l'utilisateur à la requête pour utilisation dans les contrôleurs
        $request->merge(['user_id' => $userId]);
        
        return $next($request);
    }
}