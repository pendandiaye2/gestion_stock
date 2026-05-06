<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EntrepotResource\Pages;
use App\Models\Entrepot;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class EntrepotResource extends Resource
{
    protected static ?string $model = Entrepot::class;
    protected static ?string $navigationIcon = 'heroicon-o-building-office';
    protected static ?string $navigationLabel = 'Entrepôts';
    protected static ?string $navigationGroup = 'Paramètres';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informations générales')->schema([
                Forms\Components\TextInput::make('nom')
                    ->label('Nom')
                    ->required(),

                Forms\Components\TextInput::make('code')
                    ->label('Code')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->extraInputAttributes(['style' => 'text-transform:uppercase']),

                Forms\Components\TextInput::make('adresse')
                    ->label('Adresse'),

                Forms\Components\TextInput::make('ville')
                    ->label('Ville'),

                Forms\Components\TextInput::make('telephone')
                    ->label('Téléphone')
                    ->tel(),

                Forms\Components\Select::make('responsable_id')
                    ->label('Responsable')
                    ->options(User::pluck('name', 'id'))
                    ->searchable(),

                Forms\Components\TextInput::make('capacite')
                    ->label('Capacité (unités)')
                    ->numeric(),

                Forms\Components\TagsInput::make('zones')
                    ->label('Zones / Allées')
                    ->placeholder('Ex: Zone A, Allée 1...'),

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
                Tables\Columns\TextColumn::make('code')
                    ->label('Code')
                    ->badge()
                    ->searchable(),

                Tables\Columns\TextColumn::make('nom')
                    ->label('Nom')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('ville')
                    ->label('Ville'),

                Tables\Columns\TextColumn::make('responsable.name')
                    ->label('Responsable'),

                Tables\Columns\TextColumn::make('capacite')
                    ->label('Capacité')
                    ->numeric()
                    ->suffix(' unités'),

                Tables\Columns\TextColumn::make('stocks_count')
                    ->label('Produits stockés')
                    ->counts('stocks')
                    ->badge()
                    ->color('success'),

                Tables\Columns\IconColumn::make('actif')
                    ->label('Actif')
                    ->boolean(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListEntrepots::route('/'),
            'create' => Pages\CreateEntrepot::route('/create'),
            'edit'   => Pages\EditEntrepot::route('/{record}/edit'),
        ];
    }
}