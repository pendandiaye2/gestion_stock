<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProduitResource\Pages;
use App\Models\Produit;
use App\Models\Categorie;
use App\Models\Fournisseur;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use App\Services\QrCodeService;
use Filament\Notifications\Notification;    

class ProduitResource extends Resource
{
    protected static ?string $model = Produit::class;
    protected static ?string $navigationIcon = 'heroicon-o-cube';
    protected static ?string $navigationLabel = 'Produits';
    protected static ?string $navigationGroup = 'Stock';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informations générales')->schema([
                Forms\Components\TextInput::make('reference')
                    ->label('Référence')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(50),

                Forms\Components\TextInput::make('designation')
                    ->label('Désignation')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Select::make('categorie_id')
                    ->label('Catégorie')
                    ->options(Categorie::where('actif', true)->pluck('nom', 'id'))
                    ->required()
                    ->searchable(),

                Forms\Components\Select::make('fournisseur_id')
                    ->label('Fournisseur')
                    ->options(Fournisseur::where('actif', true)->pluck('nom', 'id'))
                    ->searchable()
                    ->nullable(),

                Forms\Components\Select::make('unite')
                    ->label('Unité')
                    ->options([
                        'pièce'   => 'Pièce',
                        'kg'      => 'Kilogramme',
                        'litre'   => 'Litre',
                        'boîte'   => 'Boîte',
                        'carton'  => 'Carton',
                        'mètre'   => 'Mètre',
                        'sachet'  => 'Sachet',
                    ])
                    ->default('pièce')
                    ->required(),

                Forms\Components\Textarea::make('description')
                    ->label('Description')
                    ->rows(3)
                    ->columnSpanFull(),
            ])->columns(2),

            Forms\Components\Section::make('Prix & Valorisation')->schema([
                Forms\Components\TextInput::make('prix_achat')
                    ->label('Prix d\'achat (FCFA)')
                    ->numeric()
                    ->prefix('FCFA')
                    ->required(),

                Forms\Components\TextInput::make('prix_vente')
                    ->label('Prix de vente (FCFA)')
                    ->numeric()
                    ->prefix('FCFA')
                    ->required(),

                Forms\Components\Select::make('methode_valorisation')
                    ->label('Méthode de valorisation')
                    ->options([
                        'PMP'  => 'Prix Moyen Pondéré (PMP)',
                        'FIFO' => 'Premier Entré Premier Sorti (FIFO)',
                        'LIFO' => 'Dernier Entré Premier Sorti (LIFO)',
                    ])
                    ->default('PMP')
                    ->required(),
            ])->columns(3),

            Forms\Components\Section::make('Stock & Alertes')->schema([
                Forms\Components\TextInput::make('seuil_alerte')
                    ->label('Seuil d\'alerte')
                    ->numeric()
                    ->default(10)
                    ->required(),

                Forms\Components\TextInput::make('stock_securite')
                    ->label('Stock de sécurité')
                    ->numeric()
                    ->default(5),

                Forms\Components\TextInput::make('emplacement')
                    ->label('Emplacement (Allée/Rayon)'),

                Forms\Components\TextInput::make('code_barre')
                    ->label('Code-barres')
                    ->unique(ignoreRecord: true),

                Forms\Components\Toggle::make('actif')
                    ->label('Actif')
                    ->default(true),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('reference')
                    ->label('Référence')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('designation')
                    ->label('Désignation')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('categorie.nom')
                    ->label('Catégorie')
                    ->badge(),

                Tables\Columns\TextColumn::make('unite')
                    ->label('Unité'),

                Tables\Columns\TextColumn::make('prix_achat')
                    ->label('Prix achat')
                    ->money('XOF')
                    ->sortable(),

                Tables\Columns\TextColumn::make('prix_vente')
                    ->label('Prix vente')
                    ->money('XOF')
                    ->sortable(),

                Tables\Columns\TextColumn::make('quantite_totale')
                    ->label('Stock total')
                    ->badge()
                    ->color(fn($record) => $record->est_en_rupture ? 'danger' : 'success'),

                Tables\Columns\TextColumn::make('seuil_alerte')
                    ->label('Seuil alerte'),

                Tables\Columns\IconColumn::make('actif')
                    ->label('Actif')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('categorie_id')
                    ->label('Catégorie')
                    ->relationship('categorie', 'nom'),

                Tables\Filters\TernaryFilter::make('actif')->label('Actif'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\Action::make('qrcode')
                    ->label('QR Code')
                    ->icon('heroicon-o-qr-code')
                    ->color('info')
                    ->modalHeading(fn($record) => 'QR Code — ' . $record->designation)
                    ->modalContent(function ($record) {
                        $service = new QrCodeService();
                        $path = $service->generer($record);
                        $url = asset($path);
                        return new \Illuminate\Support\HtmlString("
                            <div style='text-align:center; padding:20px'>
                                <img src='{$url}' style='width:200px; height:200px;'/>
                                <p style='margin-top:10px; font-weight:bold'>{$record->reference}</p>
                                <p>{$record->designation}</p>
                                <a href='{$url}' download style='display:inline-block; margin-top:10px; padding:8px 16px; background:#3B82F6; color:white; border-radius:6px; text-decoration:none'>
                                    ⬇ Télécharger
                                </a>
                            </div>
                        ");
                    })
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Fermer'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListProduits::route('/'),
            'create' => Pages\CreateProduit::route('/create'),
            'edit'   => Pages\EditProduit::route('/{record}/edit'),
        ];
    }
}