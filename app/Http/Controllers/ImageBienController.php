<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ImageBien;
use App\Models\Biens;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ImageBienController extends Controller
{
    private function buildImageUrl(Request $request, string $path): string
    {
        return $request->getSchemeAndHttpHost() . '/storage/' . ltrim($path, '/');
    }

    private function extractLocalStoragePath(?string $url): ?string
    {
        if (!$url) {
            return null;
        }

        $path = parse_url($url, PHP_URL_PATH);

        if (!$path || !str_starts_with($path, '/storage/')) {
            return null;
        }

        return ltrim(substr($path, strlen('/storage/')), '/');
    }

    // Ajouter une image à un bien
    public function ajouterImage(Request $request, $bienId)
{
    // 🔍 Vérifier si le bien existe
    $bien = Biens::where('idbien', $bienId)->first();

    if (!$bien) {
        return response()->json([
            'message' => 'Bien non trouvé'
        ], 404);
    }

    // Validation: fichier image uniquement
    $request->validate([
        'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
    ]);

    $path = $request->file('image')->store('biens', 'public');
    $imageUrl = $this->buildImageUrl($request, $path);

    // ✅ Création de l'image
    $image = ImageBien::create([
        'idimage' => (string) Str::uuid(),
        'url' => $imageUrl,
        'bienId' => $bienId
    ]);

    return response()->json([
        'message' => 'Image ajoutée avec succès',
        'data' => $image
    ], 201);
}
// Récupérer les images d'un bien
public function afficherImagesBien($bienId)
{
    // 🔍 Vérifier si le bien existe
    $bien = Biens::where('idbien', $bienId)->first();

    if (!$bien) {
        return response()->json([
            'message' => 'Bien non trouvé'
        ], 404);
    }

    // ✅ Récupérer les images
    $images = ImageBien::where('bienId', $bienId)->get();

    return response()->json([
        'message' => 'Liste des images du bien',
        'data' => $images
    ], 200);
}
// Supprimer une image d’un bien
public function supprimerImage($id)
{
    $image = ImageBien::where('idimage', $id)->first();

    if (!$image) {
        return response()->json([
            'message' => 'Image non trouvée'
        ], 404);
    }

    // Supprimer aussi le fichier local si c'est une image uploadée
    $localPath = $this->extractLocalStoragePath($image->url);
    if ($localPath && Storage::disk('public')->exists($localPath)) {
        Storage::disk('public')->delete($localPath);
    }

    $image->delete();

    return response()->json([
        'message' => 'Image supprimée avec succès'
    ], 200);
}

// Modifier une image
public function modifierImage(Request $request, $id)
{
    $image = ImageBien::where('idimage', $id)->first();

    if (!$image) {
        return response()->json([
            'message' => 'Image non trouvée'
        ], 404);
    }

    // ✅ Validation: image uniquement
    $request->validate([
        'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
    ]);

    $oldLocalPath = $this->extractLocalStoragePath($image->url);
    if ($oldLocalPath && Storage::disk('public')->exists($oldLocalPath)) {
        Storage::disk('public')->delete($oldLocalPath);
    }

    $path = $request->file('image')->store('biens', 'public');
    $nextUrl = $this->buildImageUrl($request, $path);

    // 🔄 Mise à jour
    $image->update(['url' => $nextUrl]);

    return response()->json([
        'message' => 'Image modifiée avec succès',
        'data' => $image
    ], 200);
}
}
