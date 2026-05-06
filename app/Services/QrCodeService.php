<?php

namespace App\Services;

use App\Models\Produit;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;

class QrCodeService
{
    public function generer(Produit $produit): string
    {
        $contenu = json_encode([
            'ref'  => $produit->reference,
            'nom'  => $produit->designation,
            'code' => $produit->code_barre,
        ]);

        $dossier = 'qrcodes';
        $fichier = $dossier . '/' . $produit->reference . '.svg';

        $qr = QrCode::format('svg')
            ->size(200)
            ->errorCorrection('H')
            ->generate($contenu);

        Storage::disk('public')->put($fichier, $qr);

        $path = 'storage/' . $fichier;
        $produit->update(['qr_code_path' => $path]);

        return $path;
    }
}