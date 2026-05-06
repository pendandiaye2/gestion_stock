<?php

namespace App\Exports;

use App\Models\Stock;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StockExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    public function collection()
    {
        return Stock::with(['produit.categorie', 'entrepot'])->get();
    }

    public function title(): string
    {
        return 'État des Stocks';
    }

    public function headings(): array
    {
        return [
            'Référence',
            'Désignation',
            'Catégorie',
            'Entrepôt',
            'Quantité',
            'Valeur Unitaire (FCFA)',
            'Valeur Totale (FCFA)',
            'Seuil Alerte',
            'Statut',
            'Dernière MAJ',
        ];
    }

    public function map($stock): array
    {
        return [
            $stock->produit->reference,
            $stock->produit->designation,
            $stock->produit->categorie->nom ?? '-',
            $stock->entrepot->nom ?? '-',
            $stock->quantite,
            number_format($stock->valeur_unitaire, 0, ',', ' '),
            number_format($stock->quantite * $stock->valeur_unitaire, 0, ',', ' '),
            $stock->produit->seuil_alerte,
            $stock->quantite <= 0 ? 'RUPTURE' :
                ($stock->quantite <= $stock->produit->seuil_alerte ? 'ALERTE' : 'OK'),
            $stock->date_maj?->format('d/m/Y H:i'),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1E3A5F']],
            ],
        ];
    }
}