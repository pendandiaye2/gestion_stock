<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FournisseurResource\Pages;
use App\Models\Fournisseur;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FournisseurResource extends Resource
{
    protected static ?string $model = Fournisseur::class;
    protected static ?string $navigationIcon = 'heroicon-o-truck';
    protected static ?string $navigationLabel = 'Fournisseurs';
    protected static ?string $navigationGroup = 'Achats';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informations')->schema([
                Forms\Components\TextInput::make('nom')
                    ->label('Nom')
                    ->required(),

                Forms\Components\TextInput::make('code')
                    ->label('Code')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->extraInputAttributes(['style' => 'text-transform:uppercase']),

                Forms\Components\TextInput::make('contact_nom')
                    ->label('Nom du contact'),

                Forms\Components\TextInput::make('email')
                    ->label('Email')
                    ->email(),

                Forms\Components\TextInput::make('telephone')
                    ->label('Téléphone')
                    ->tel(),

                Forms\Components\TextInput::make('ville')
                    ->label('Ville'),

                Forms\Components\TextInput::make('pays')
                    ->label('Pays')
                    ->default('Sénégal'),

                Forms\Components\Select::make('conditions_paiement')
                    ->label('Conditions de paiement')
                    ->options([
                        'comptant'  => 'Comptant',
                        '30 jours'  => '30 jours',
                        '60 jours'  => '60 jours',
                        '90 jours'  => '90 jours',
                    ])
                    ->default('30 jours'),

                Forms\Components\TextInput::make('delai_livraison')
                    ->label('Délai livraison (jours)')
                    ->numeric()
                    ->default(7),

                Forms\Components\TextInput::make('note_evaluation')
                    ->label('Note /5')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(5)
                    ->step(0.1)
                    ->default(0),  

                Forms\Components\Textarea::make('notes')
                    ->label('Notes')
                    ->rows(3)
                    ->columnSpanFull(),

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

                Tables\Columns\TextColumn::make('contact_nom')
                    ->label('Contact'),

                Tables\Columns\TextColumn::make('telephone')
                    ->label('Téléphone'),

                Tables\Columns\TextColumn::make('conditions_paiement')
                    ->label('Paiement')
                    ->badge()
                    ->color('warning'),

                Tables\Columns\TextColumn::make('delai_livraison')
                    ->label('Délai')
                    ->suffix(' j'),

                Tables\Columns\TextColumn::make('note_evaluation')
                    ->label('Note')
                    ->badge()
                    ->color(fn($state) => $state >= 4 ? 'success' : ($state >= 3 ? 'warning' : 'danger')),

                Tables\Columns\IconColumn::make('actif')
                    ->label('Actif')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('actif')->label('Actif'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListFournisseurs::route('/'),
            'create' => Pages\CreateFournisseur::route('/create'),
            'edit'   => Pages\EditFournisseur::route('/{record}/edit'),
        ];
    }
}