<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CommandeAchatResource\Pages;
use App\Models\CommandeAchat;
use App\Models\Fournisseur;
use App\Models\Entrepot;
use App\Models\Produit;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CommandeAchatResource extends Resource
{
    protected static ?string $model = CommandeAchat::class;
    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $navigationLabel = 'Commandes Achat';
    protected static ?string $navigationGroup = 'Achats';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Commande')->schema([
                Forms\Components\TextInput::make('numero')
                    ->label('Numéro')
                    ->disabled()
                    ->placeholder('Auto-généré'),

                Forms\Components\Select::make('fournisseur_id')
                    ->label('Fournisseur')
                    ->options(Fournisseur::where('actif', true)->pluck('nom', 'id'))
                    ->required()
                    ->searchable(),

                Forms\Components\Select::make('entrepot_id')
                    ->label('Entrepôt de livraison')
                    ->options(Entrepot::where('actif', true)->pluck('nom', 'id'))
                    ->required(),

                Forms\Components\Select::make('statut')
                    ->label('Statut')
                    ->options(CommandeAchat::STATUTS)
                    ->default('brouillon')
                    ->required(),

                Forms\Components\DatePicker::make('date_commande')
                    ->label('Date commande')
                    ->default(today())
                    ->required(),

                Forms\Components\DatePicker::make('date_livraison_prevue')
                    ->label('Date livraison prévue'),

                Forms\Components\TextInput::make('tva')
                    ->label('TVA (%)')
                    ->numeric()
                    ->default(18),

                Forms\Components\Textarea::make('notes')
                    ->label('Notes')
                    ->rows(2)
                    ->columnSpanFull(),
            ])->columns(2),

            Forms\Components\Section::make('Lignes de commande')->schema([
                Forms\Components\Repeater::make('lignes')
                    ->relationship()
                    ->schema([
                        Forms\Components\Select::make('produit_id')
                            ->label('Produit')
                            ->options(Produit::where('actif', true)->pluck('designation', 'id'))
                            ->required()
                            ->searchable()
                            ->columnSpan(4),

                        Forms\Components\TextInput::make('quantite_commandee')
                            ->label('Quantité')
                            ->numeric()
                            ->required()
                            ->minValue(1)
                            ->columnSpan(2),

                        Forms\Components\TextInput::make('prix_unitaire')
                            ->label('Prix unit. (FCFA)')
                            ->numeric()
                            ->required()
                            ->prefix('FCFA')
                            ->columnSpan(3),

                        Forms\Components\TextInput::make('total')
                            ->label('Total')
                            ->numeric()
                            ->disabled()
                            ->prefix('FCFA')
                            ->columnSpan(3),
                    ])
                    ->columns(12)
                    ->addActionLabel('+ Ajouter un produit')
                    ->columnSpanFull(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('numero')
                    ->label('Numéro')
                    ->searchable()
                    ->badge()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('fournisseur.nom')
                    ->label('Fournisseur')
                    ->searchable(),

                Tables\Columns\TextColumn::make('statut')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn($state) => CommandeAchat::STATUTS[$state] ?? $state)
                    ->color(fn($state) => match($state) {
                        'brouillon' => 'gray',
                        'envoyee' => 'info',
                        'partiellement_recue' => 'warning',
                        'recue' => 'success',
                        'annulee' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('date_commande')
                    ->label('Date')
                    ->date('d/m/Y'),

                Tables\Columns\TextColumn::make('date_livraison_prevue')
                    ->label('Livraison prévue')
                    ->date('d/m/Y'),

                Tables\Columns\TextColumn::make('total_ttc')
                    ->label('Total TTC')
                    ->money('XOF')
                    ->sortable(),

                Tables\Columns\TextColumn::make('entrepot.nom')
                    ->label('Entrepôt'),

                Tables\Columns\TextColumn::make('createdBy.name')
                    ->label('Créée par'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('statut')
                    ->label('Statut')
                    ->options(CommandeAchat::STATUTS),

                Tables\Filters\SelectFilter::make('fournisseur_id')
                    ->label('Fournisseur')
                    ->relationship('fournisseur', 'nom'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListCommandeAchats::route('/'),
            'create' => Pages\CreateCommandeAchat::route('/create'),
            'edit'   => Pages\EditCommandeAchat::route('/{record}/edit'),
        ];
    }

        public static function canCreate(): bool
    {
        return in_array(auth()->user()->role, ['admin', 'responsable_achats']);
    }

    public static function canEdit($record): bool
    {
        return in_array(auth()->user()->role, ['admin', 'responsable_achats']);
    }

    public static function canDelete($record): bool
    {
        return auth()->user()->role === 'admin';
    }
}