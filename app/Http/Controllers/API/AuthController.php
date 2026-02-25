<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Hash;
use App\Models\Utilisateur;

class AuthController extends Controller
{

    public function register(Request $request)
    {
        $incomingFields = $request->validate([
            'identifiant' => 'required|string|max:200',
            'mot_de_passe' => 'required|string|min:4'
        ]);

        $utilisateurExiste = Utilisateur::exists();

        if ($utilisateurExiste) {
            return response()->json(['message' => 'Un utilisateur existe déjà.'], 403);
        }

        $utilisateur = Utilisateur::create($incomingFields);

        return response()->json(['message' => 'Utilisateur créé avec succès.'], 201);
        
    }

    public function login(Request $request)
    {
        $credentials = [
            'identifiant' => $request->identifiant,
            'mot_de_passe' => $request->mot_de_passe
        ];

        $utilisateur = Utilisateur::where('identifiant', $request->identifiant)->first();

        if (! $utilisateur || !Hash::check($request->mot_de_passe, $utilisateur->mot_de_passe)) {
            return response()->json(['message' => 'Identifiants incorrects'], 401);
        }

        // Générer le token
        $token = JWTAuth::fromUser($utilisateur);

        return response()->json([
            'token' => $token,
            'user'  => $utilisateur
        ]);
    }

    public function me()
    {
        return response()->json(auth()->user());
    }

    public function logout()
    {
        auth()->logout();
        return response()->json(['message' => 'Déconnexion réussie']);
    }
}