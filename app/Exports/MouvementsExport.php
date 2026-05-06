<?php

namespace App\Exports;

use App\Models\Mouvement;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class MouvementsExport implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    public function __construct(
        private ?string $dateDebut = null,
        private ?string $dateFin = null
    ) {}

    public function collection()
    {
        return Mouvement::with(['produit', 'entrepot', 'fournisseur', 'user'])
            ->when($this->dateDebut, fn($q) => $q->whereDate('date_mouvement', '>=', $this->dateDebut))
            ->when($this->dateFin, fn($q) => $q->whereDate('date_mouvement', '<=', $this->dateFin))
            ->orderBy('date_mouvement', 'desc')
            ->get();
    }

    public function title(): string
    {
        return 'Mouvements';
    }

    public function headings(): array
    {
        return [
            'Date',
            'Type',
            'Produit',
            'Entrepôt',
            'Quantité',
            'Prix Unitaire',
            'Valeur Totale',
            'Fournisseur',
            'Référence Doc',
            'Opérateur',
            'Motif',
        ];
    }

    public function map($mouvement): array
    {
        return [
            $mouvement->date_mouvement?->format('d/m/Y H:i'),
            Mouvement::TYPES[$mouvement->type] ?? $mouvement->type,
            $mouvement->produit->designation ?? '-',
            $mouvement->entrepot->nom ?? '-',
            $mouvement->quantite,
            number_format($mouvement->prix_unitaire, 0, ',', ' '),
            number_format($mouvement->valeur_totale, 0, ',', ' '),
            $mouvement->fournisseur->nom ?? '-',
            $mouvement->reference_doc ?? '-',
            $mouvement->user->name ?? '-',
            $mouvement->motif ?? '-',
        ];
    }
}