<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AlerteResource\Pages;
use App\Models\Alerte;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AlerteResource extends Resource
{
    protected static ?string $model = Alerte::class;
    protected static ?string $navigationIcon = 'heroicon-o-bell-alert';
    protected static ?string $navigationLabel = 'Alertes';
    protected static ?string $navigationGroup = 'Stock';
    protected static ?int $navigationSort = 3;

    public static function getBadge(): ?string
    {
        $count = Alerte::where('traitee', false)->count();
        return $count > 0 ? (string) $count : null;
    }

    public static function getBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()->schema([
                Forms\Components\Select::make('produit_id')
                    ->label('Produit')
                    ->relationship('produit', 'designation')
                    ->required(),

                Forms\Components\Select::make('entrepot_id')
                    ->label('Entrepôt')
                    ->relationship('entrepot', 'nom')
                    ->required(),

                Forms\Components\Select::make('type')
                    ->label('Type')
                    ->options(Alerte::TYPES)
                    ->required(),

                Forms\Components\TextInput::make('quantite_actuelle')
                    ->label('Quantité actuelle')
                    ->numeric()
                    ->required(),

                Forms\Components\TextInput::make('seuil_alerte')
                    ->label('Seuil alerte')
                    ->numeric()
                    ->required(),

                Forms\Components\Toggle::make('traitee')
                    ->label('Traitée'),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(fn($state) => Alerte::TYPES[$state] ?? $state)
                    ->color(fn($state) => match($state) {
                        'rupture' => 'danger',
                        'rupture_imminente' => 'warning',
                        'surstock' => 'info',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('produit.designation')
                    ->label('Produit')
                    ->searchable(),

                Tables\Columns\TextColumn::make('entrepot.nom')
                    ->label('Entrepôt'),

                Tables\Columns\TextColumn::make('quantite_actuelle')
                    ->label('Qté actuelle')
                    ->badge()
                    ->color('danger'),

                Tables\Columns\TextColumn::make('seuil_alerte')
                    ->label('Seuil'),

                Tables\Columns\IconColumn::make('traitee')
                    ->label('Traitée')
                    ->boolean(),

                Tables\Columns\IconColumn::make('commande_suggeree')
                    ->label('Commande suggérée')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('traitee')->label('Traitée'),
                Tables\Filters\SelectFilter::make('type')
                    ->label('Type')
                    ->options(Alerte::TYPES),
            ])
            ->actions([
                Tables\Actions\Action::make('traiter')
                    ->label('Marquer traitée')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->visible(fn($record) => !$record->traitee)
                    ->action(function ($record) {
                        $record->update([
                            'traitee'    => true,
                            'traitee_at' => now(),
                            'traitee_par' => auth()->id(),
                        ]);
                    }),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListAlertes::route('/'),
        ];
    }

        public static function canCreate(): bool
    {
        return false; // Les alertes sont créées automatiquement
    }

    public static function canDelete($record): bool
    {
        return auth()->user()->role === 'admin';
    }
}