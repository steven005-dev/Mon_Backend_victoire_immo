<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Biens;
use Illuminate\Support\Str;
class BienController extends Controller
{
    //Ajouter un bien
    public function ajouterBien(Request $request){        
       // ✅ Validation
    $validatedData = $request->validate([
        'titre' => 'required|string|max:100',
        'description' => 'required|string',
        'prix' => 'required|numeric|min:0',
        'superficie' => 'required|numeric|min:0',
        'type' => 'required|string',
        'statut' => 'required|string',
        'ville' => 'required|string|max:100',
        'commune' => 'required|string|max:100',
        'quartier' => 'required|string|max:100',
        'disponible' => 'required|boolean',
        'latitude' => 'required|numeric|between:-90,90',
        'longitude' => 'required|numeric|between:-180,180',
    ]);

    // ✅ Création du bien
    $bien = Biens::create([
        'idbien' => (string) Str::uuid(),
        'titre' => $validatedData['titre'],
        'description' => $validatedData['description'],
        'prix' => $validatedData['prix'],
        'superficie' => $validatedData['superficie'],
        'type' => $validatedData['type'],
        'statut' => $validatedData['statut'],
        'ville' => $validatedData['ville'],
        'commune' => $validatedData['commune'],
        'quartier' => $validatedData['quartier'],
        'disponible' => $validatedData['disponible'],
        'latitude' => $validatedData['latitude'],
        'longitude' => $validatedData['longitude'],
    ]);

    // ✅ Réponse
    return response()->json([
        'message' => 'Bien ajouté avec succès',
        'bien' => $bien
    ], 201);
}

//Modifier un bien
public function modifierBien(Request $request, $id){
    // 🔍 Vérifier si le bien existe
    $bien = Biens::where('idbien', $id)->first();

    if (!$bien) {
        return response()->json([
            'message' => 'Bien non trouvé'
        ], 404);
    }

    // ✅ Validation (souple pour modification)
    $validatedData = $request->validate([
        'titre' => 'sometimes|string|max:100',
        'description' => 'sometimes|string',
        'prix' => 'sometimes|numeric|min:0',
        'superficie' => 'sometimes|numeric|min:0',
        'type' => 'sometimes|string',
        'statut' => 'sometimes|string',
        'ville' => 'sometimes|string|max:100',
        'commune' => 'sometimes|string|max:100',
        'quartier' => 'sometimes|string|max:100',
        'disponible' => 'sometimes|boolean',
        'latitude' => 'sometimes|numeric|between:-90,90',
        'longitude' => 'sometimes|numeric|between:-180,180',
    ]);

    // 🔄 Mise à jour
    $bien->update($validatedData);

    // ✅ Réponse
    return response()->json([
        'message' => 'Bien modifié avec succès',
        'bien' => $bien
    ], 200);
}

//Supprimer un bien
public function supprimerBien($id){
    // 🔍 Vérifier si le bien existe
    $bien = Biens::where('idbien', $id)->first();

    if (!$bien) {
        return response()->json([
            'message' => 'Bien non trouvé'
        ], 404);
    }

    
    $bien->delete();

    
    return response()->json([
        'message' => 'Bien supprimé avec succès'
    ], 200);
}

//Afficher tous les biens
public function AfficherBien()
{
    $biens = Biens::with('images')->paginate(10);

    return response()->json([
        'message' => 'Liste de tous les biens',
        'data' => $biens
    ], 200);
}

//Afficher un bien en détail
public function afficherDetailed($id)
{
    $bien = Biens::with('images')->where('idbien', $id)->first();

    if (!$bien) {
        return response()->json([
            'message' => 'Bien non trouvé'
        ], 404);
    }

    return response()->json([
        'message' => 'Détail du bien',
        'data' => $bien
    ], 200);
}
//filtrer les biens
public function filtrerBiens(Request $request)
{
    $query = Biens::with('images');

    // 🔎 Filtre par statut de transaction
    if ($request->has('statut')) {
        $query->where('statut', $request->statut);
    }

    // 🔎 Filtre par type
    if ($request->has('type')) {
        $query->where('type', $request->type);
    }

    // 📍 Filtre par localisation (ville, commune, quartier)
    if ($request->has('ville')) {
        $query->where('ville', 'LIKE', '%' . $request->ville . '%');
    }

    if ($request->has('commune')) {
        $query->where('commune', 'LIKE', '%' . $request->commune . '%');
    }

    if ($request->has('quartier')) {
        $query->where('quartier', 'LIKE', '%' . $request->quartier . '%');
    }

    // 💰 Filtre par prix
    if ($request->has('prix_min')) {
        $query->where('prix', '>=', $request->prix_min);
    }

    if ($request->has('prix_max')) {
        $query->where('prix', '<=', $request->prix_max);
    }

    // 📊 Résultat avec pagination
    $biens = $query->paginate(10);

    return response()->json([
        'message' => 'Liste des biens filtrés',
        'data' => $biens
    ], 200);
}

}