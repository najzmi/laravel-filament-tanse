<?php

namespace App\Filament\Resources\Pelanggarans;

use App\Filament\Resources\Pelanggarans\Pages\ManagePelanggarans;
use App\Models\Pelanggaran;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PelanggaranResource extends Resource
{
    protected static ?string $model = Pelanggaran::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'pelanggaran_nama';

    // Label yang muncul di menu dan di halaman table
    protected static ?string $navigationLabel = 'Pelanggaran';

    // Label yang muncul di header halaman list/detail
    protected static ?string $pluralModelLabel = 'Pelanggaran';
    protected static ?string $modelLabel = 'Pelanggaran';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('pelanggaran_nama')
                    ->required(),
                TextInput::make('pelanggaran_poin')
                    ->label('Jumlah Poin')
                    ->required()
                    ->numeric(),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('pelanggaran_nama'),
                TextEntry::make('pelanggaran_poin')
                    ->label('Jumlah Poin')
                    ->numeric(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('pelanggaran_nama')
            ->columns([
                TextColumn::make('pelanggaran_nama')
                    ->searchable(),
                TextColumn::make('pelanggaran_poin')
                    ->numeric()
                    ->label('Jumlah Poin')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManagePelanggarans::route('/'),
        ];
    }
}
