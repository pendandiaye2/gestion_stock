<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Categorie;
use App\Models\Entrepot;
use App\Models\Fournisseur;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ─── Users ───────────────────────────────────────────────
        User::create([
            'name'     => 'Administrateur',
            'email'    => 'admin@stocks.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
            'actif'    => true,
        ]);

        User::create([
            'name'     => 'Moussa Diallo',
            'email'    => 'gestionnaire@stocks.com',
            'password' => Hash::make('password'),
            'role'     => 'gestionnaire',
            'actif'    => true,
        ]);

        User::create([
            'name'     => 'Fatou Sow',
            'email'    => 'directeur@stocks.com',
            'password' => Hash::make('password'),
            'role'     => 'directeur',
            'actif'    => true,
        ]);

        // ─── Catégories ──────────────────────────────────────────
        foreach ([
            ['nom' => 'Électronique', 'code' => 'ELEC', 'couleur' => '#3B82F6'],
            ['nom' => 'Alimentaire',  'code' => 'ALIM', 'couleur' => '#10B981'],
            ['nom' => 'Textile',      'code' => 'TEXT', 'couleur' => '#F59E0B'],
            ['nom' => 'Matériaux',    'code' => 'MATR', 'couleur' => '#6B7280'],
            ['nom' => 'Bureautique',  'code' => 'BURE', 'couleur' => '#8B5CF6'],
        ] as $cat) {
            Categorie::create($cat);
        }

        // ─── Entrepôts ───────────────────────────────────────────
        Entrepot::create([
            'nom'            => 'Entrepôt Principal',
            'code'           => 'ENT-001',
            'adresse'        => 'Zone Industrielle',
            'ville'          => 'Dakar',
            'telephone'      => '+221 33 000 0001',
            'capacite'       => 10000,
            'zones'          => ['Zone A', 'Zone B', 'Zone C'],
            'responsable_id' => 1,
            'actif'          => true,
        ]);

        Entrepot::create([
            'nom'            => 'Boutique Centrale',
            'code'           => 'ENT-002',
            'adresse'        => 'Centre-ville',
            'ville'          => 'Dakar',
            'capacite'       => 2000,
            'zones'          => ['Rayon 1', 'Rayon 2'],
            'responsable_id' => 2,
            'actif'          => true,
        ]);

        // ─── Fournisseurs ────────────────────────────────────────
        Fournisseur::create([
            'nom'                 => 'Techno Supplies SARL',
            'code'                => 'FORN-001',
            'contact_nom'         => 'Ibrahima Ba',
            'email'               => 'contact@technosupplies.sn',
            'telephone'           => '+221 77 000 0001',
            'ville'               => 'Dakar',
            'conditions_paiement' => '30 jours',
            'delai_livraison'     => 7,
            'note_evaluation'     => 4.5,
        ]);

        Fournisseur::create([
            'nom'                 => 'Import Export Sénégal',
            'code'                => 'FORN-002',
            'contact_nom'         => 'Aminata Diop',
            'email'               => 'ies@ies.sn',
            'telephone'           => '+221 70 000 0002',
            'ville'               => 'Thiès',
            'conditions_paiement' => 'comptant',
            'delai_livraison'     => 14,
            'note_evaluation'     => 3.8,
        ]);
    }
}