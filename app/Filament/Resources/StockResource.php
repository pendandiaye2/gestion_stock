<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StockResource\Pages;
use App\Models\Stock;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use App\Exports\StockExport;
use Maatwebsite\Excel\Facades\Excel;
use Filament\Tables\Actions\Action;

class StockResource extends Resource
{
    protected static ?string $model = Stock::class;
    protected static ?string $navigationIcon = 'heroicon-o-archive-box';
    protected static ?string $navigationLabel = 'État des Stocks';
    protected static ?string $navigationGroup = 'Stock';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('produit_id')
                ->label('Produit')
                ->relationship('produit', 'designation')
                ->required(),

            Forms\Components\Select::make('entrepot_id')
                ->label('Entrepôt')
                ->relationship('entrepot', 'nom')
                ->required(),

            Forms\Components\TextInput::make('quantite')
                ->label('Quantité')
                ->numeric()
                ->required(),

            Forms\Components\TextInput::make('valeur_unitaire')
                ->label('Valeur unitaire (FCFA)')
                ->numeric()
                ->prefix('FCFA'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('produit.reference')
                    ->label('Référence')
                    ->badge()
                    ->color('gray')
                    ->searchable(),

                Tables\Columns\TextColumn::make('produit.designation')
                    ->label('Produit')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('produit.categorie.nom')
                    ->label('Catégorie')
                    ->badge(),

                Tables\Columns\TextColumn::make('entrepot.nom')
                    ->label('Entrepôt'),

                Tables\Columns\TextColumn::make('quantite')
                    ->label('Quantité')
                    ->numeric()
                    ->badge()
                    ->color(fn($record) => 
                        $record->quantite <= 0 ? 'danger' :
                        ($record->quantite <= $record->produit->seuil_alerte ? 'warning' : 'success')
                    ),

                Tables\Columns\TextColumn::make('valeur_unitaire')
                    ->label('Val. unitaire')
                    ->money('XOF'),

                Tables\Columns\TextColumn::make('valeur_totale')
                    ->label('Valeur totale')
                    ->money('XOF')
                    ->sortable(),

                Tables\Columns\TextColumn::make('date_maj')
                    ->label('Mis à jour le')
                    ->dateTime('d/m/Y H:i'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('entrepot_id')
                    ->label('Entrepôt')
                    ->relationship('entrepot', 'nom'),

                Tables\Filters\Filter::make('rupture')
                    ->label('En rupture')
                    ->query(fn($query) => $query->where('quantite', '<=', 0)),

                Tables\Filters\Filter::make('alerte')
                    ->label('Sous seuil alerte')
                    ->query(fn($query) => $query->whereHas('produit', fn($q) =>
                        $q->whereColumn('stocks.quantite', '<=', 'produits.seuil_alerte')
                    )),
            ])
            ->headerActions([
                Action::make('export')
                    ->label('Exporter Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->action(fn() => Excel::download(new StockExport(), 'stocks-' . now()->format('d-m-Y') . '.xlsx')),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStocks::route('/'),
        ];
    }
}