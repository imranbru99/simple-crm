<?php

namespace App\Filament\Desk;

use App\Filament\Desk\CrmAccountResource\Pages;
use App\Models\CrmAccount;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CrmAccountResource extends Resource
{
    protected static ?string $model = CrmAccount::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Accounts';

    protected static ?string $modelLabel = 'Simple CRM';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('account')->label('Account')->required()->maxLength(180),
                Forms\Components\DatePicker::make('last_touch')->label('Last touch'),
                Forms\Components\DatePicker::make('next_touch')->label('Next'),
                Forms\Components\TextInput::make('owner')->label('Owner')->required()->maxLength(180),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('account')->label('Account')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('last_touch')->label('Last touch')->date()->sortable(),
                Tables\Columns\TextColumn::make('next_touch')->label('Next')->date()->sortable(),
                Tables\Columns\TextColumn::make('owner')->label('Owner')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
