<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MouvementResource\Pages;
use App\Models\Mouvement;
use App\Models\Produit;
use App\Models\Entrepot;
use App\Models\Fournisseur;
use App\Models\Stock;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use App\Exports\MouvementsExport;
use Maatwebsite\Excel\Facades\Excel;
use Filament\Tables\Actions\Action;

class MouvementResource extends Resource
{
    protected static ?string $model = Mouvement::class;
    protected static ?string $navigationIcon = 'heroicon-o-arrows-right-left';
    protected static ?string $navigationLabel = 'Mouvements';
    protected static ?string $navigationGroup = 'Stock';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Mouvement de stock')->schema([
                Forms\Components\Select::make('type')
                    ->label('Type de mouvement')
                    ->options(Mouvement::TYPES)
                    ->required()
                    ->live(),

                Forms\Components\Select::make('produit_id')
                    ->label('Produit')
                    ->options(Produit::where('actif', true)->pluck('designation', 'id'))
                    ->required()
                    ->searchable(),

                Forms\Components\Select::make('entrepot_id')
                    ->label('Entrepôt')
                    ->options(Entrepot::where('actif', true)->pluck('nom', 'id'))
                    ->required(),

                Forms\Components\Select::make('entrepot_destination_id')
                    ->label('Entrepôt destination')
                    ->options(Entrepot::where('actif', true)->pluck('nom', 'id'))
                    ->visible(fn(Get $get) => in_array($get('type'), ['transfert_entree', 'transfert_sortie']))
                    ->nullable(),

                Forms\Components\TextInput::make('quantite')
                    ->label('Quantité')
                    ->numeric()
                    ->required()
                    ->minValue(1),

                Forms\Components\TextInput::make('prix_unitaire')
                    ->label('Prix unitaire (FCFA)')
                    ->numeric()
                    ->prefix('FCFA'),

                Forms\Components\Select::make('fournisseur_id')
                    ->label('Fournisseur')
                    ->options(Fournisseur::where('actif', true)->pluck('nom', 'id'))
                    ->searchable()
                    ->nullable()
                    ->visible(fn(Get $get) => in_array($get('type'), ['entree', 'retour_fournisseur'])),

                Forms\Components\TextInput::make('reference_doc')
                    ->label('Référence document (BL, BC...)'),

                Forms\Components\DateTimePicker::make('date_mouvement')
                    ->label('Date du mouvement')
                    ->default(now())
                    ->required(),

                Forms\Components\Textarea::make('motif')
                    ->label('Motif / Observation')
                    ->rows(2)
                    ->columnSpanFull(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('date_mouvement', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('date_mouvement')
                    ->label('Date')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(fn($state) => Mouvement::TYPES[$state] ?? $state)
                    ->color(fn($state) => match($state) {
                        'entree', 'transfert_entree', 'retour_client' => 'success',
                        'sortie', 'transfert_sortie', 'retour_fournisseur' => 'danger',
                        'ajustement' => 'warning',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('produit.designation')
                    ->label('Produit')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('quantite')
                    ->label('Quantité')
                    ->numeric()
                    ->badge(),

                Tables\Columns\TextColumn::make('prix_unitaire')
                    ->label('Prix unit.')
                    ->money('XOF'),

                Tables\Columns\TextColumn::make('valeur_totale')
                    ->label('Valeur totale')
                    ->money('XOF')
                    ->sortable(),

                Tables\Columns\TextColumn::make('entrepot.nom')
                    ->label('Entrepôt'),

                Tables\Columns\TextColumn::make('reference_doc')
                    ->label('Réf. doc'),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Opérateur'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->label('Type')
                    ->options(Mouvement::TYPES),

                Tables\Filters\SelectFilter::make('entrepot_id')
                    ->label('Entrepôt')
                    ->relationship('entrepot', 'nom'),

                Tables\Filters\Filter::make('date_mouvement')
                    ->form([
                        Forms\Components\DatePicker::make('from')->label('Du'),
                        Forms\Components\DatePicker::make('until')->label('Au'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['from'], fn($q) => $q->whereDate('date_mouvement', '>=', $data['from']))
                            ->when($data['until'], fn($q) => $q->whereDate('date_mouvement', '<=', $data['until']));
                    }),
            ])
            ->headerActions([
                Action::make('export')
                    ->label('Exporter Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->action(fn() => Excel::download(
                        new MouvementsExport(), 
                        'mouvements-' . now()->format('d-m-Y') . '.xlsx'
                    )),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListMouvements::route('/'),
            'create' => Pages\CreateMouvement::route('/create'),
        ];
    }

        public static function canCreate(): bool
    {
        return in_array(auth()->user()->role, ['admin', 'gestionnaire', 'caissier']);
    }

    public static function canEdit($record): bool
    {
        return auth()->user()->role === 'admin';
    }

    public static function canDelete($record): bool
    {
        return auth()->user()->role === 'admin';
    }
}