<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class AuthController extends Controller
{
    // Inscription
    public function register(Request $request)
    {
        // Validation des données d'inscription
        $validatedData = $request->validate([
            'nom' => 'required|string|max:50',
            'prenom' => 'required|string|max:200',
            'email' => 'required|string|email|max:255|unique:users',
            'telephone' => 'required|string|max:20',
            'lieuResidence' => 'required|string|max:255',
            'password' => 'required|string|min:8',
        ]);

        // Création de l'utilisateur
        $user = User::create([
            'idutilisateur' => (string) Str::uuid(),
            'nom' => $validatedData['nom'],
            'prenom' => $validatedData['prenom'],
            'email' => $validatedData['email'],
            'telephone' => $validatedData['telephone'],
            'lieuResidence' => $validatedData['lieuResidence'],
            'role' => User::ROLE_CLIENT,
            'dateCreation' => Carbon::now(),
            'password' => bcrypt($validatedData['password']),
        ]);

        // Génération du token JWT
        $token = JWTAuth::fromUser($user);

        return $this->respondWithToken($token, 'inscrption reussite ', $user);
    }

    // Connexion
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('email', 'password');

        if (!$token = JWTAuth::attempt($credentials)) {
            return response()->json([
                'message' => 'Email ou mot de passe incorrect',
            ], 401);
        }

        $user = JWTAuth::user();

        return $this->respondWithToken($token, 'Connexion réussie', $user);
    }

    // Deconnexion
    public function logout(Request $request)
    {
        try {
            $token = JWTAuth::getToken();

            if (!$token) {
                return response()->json([
                    'message' => 'Aucun token fourni',
                ], 401);
            }

            JWTAuth::invalidate($token);

            return response()->json([
                'message' => 'Déconnexion réussie',
            ]);
        } catch (JWTException $e) {
            return response()->json([
                'message' => 'Token invalide ou déjà expiré',
            ], 401);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Erreur lors de la déconnexion',
            ], 500);
        }
    }

    private function respondWithToken(string $token, string $message, User $user)
    {
        return response()->json([
            'message' => $message,
            'access_token' => $token,
            'token_type' => 'bearer',
            'user' => $user,
            'expires_in' => ((int) config('jwt.ttl')) * 60,
        ]);
    }
}