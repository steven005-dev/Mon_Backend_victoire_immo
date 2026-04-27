<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favori;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
class FavoisController extends Controller
{
    //Ajouter un bien aux favoris
    public function AjouterFavori(Request $request){
        //validation des donnéés
        $Validatedata = $request->validate([
            'bienId' => 'required|string|max:100',
            ]);

        //creation de favoris 
        $favoris = Favori::create([
            'idFavoris' => (String) Str::uuid(),
            'idutilisateur' => Auth::id(),
            'idbien' => $Validatedata['bienId'],
            'dateAjout' => now(),

        ]);

        //Réponse
        return response()->json([
            'message' => 'Bien ajouté au favaoris',
            'favoris' => $favoris
        ], 201);    
        
            
    }

    //Supprimer un bien des favoris
    public function SupprimerFavori(Request $request, $id){
        //vérifier si le favoris existe 
        $favoris = Favori::where('idfavoris',$id)->first();
        if(!$favoris){
            return response()->json([
                'message' => 'Favoris non trouvé'
            ], 404);
        }

        $favoris->delete();
        return response()->json([
            'message' => 'Bien supprimé des favoris'
        ], 200);
    }
}
