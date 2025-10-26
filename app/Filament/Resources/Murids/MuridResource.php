<?php

namespace App\Filament\Resources\Murids;
use Filament\Forms\Form;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use App\Filament\Resources\Murids\Pages\ManageMurids;
use App\Models\Murid;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MuridResource extends Resource
{
    protected static ?string $model = Murid::class;

    // protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUser; // ikon user

    protected static ?string $recordTitleAttribute = 'murid_nis';

    // 🔽 Label yang muncul di menu dan di halaman table
    protected static ?string $navigationLabel = 'Murid';

    // 🔽 Label yang muncul di header halaman list/detail
    protected static ?string $pluralModelLabel = 'Murid';
    protected static ?string $modelLabel = 'Murid';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('murid_nis')
                    ->required(),
                TextInput::make('murid_nama')
                    ->required(),
                TextInput::make('murid_telpon')
                    ->tel(),
                Select::make('id_kelas')
                    ->label('Kelas')
                    ->relationship('kelas', 'kelas_subnama') // relasi di model Murid
                    ->required()
                    ->searchable(), // agar bisa cari kelas kalau datanya banyak
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('murid_nis'),
                TextEntry::make('murid_nama'),
                TextEntry::make('murid_telpon'),
                TextEntry::make('kelas.kelas_subnama')
                ->label('Kelas'),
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
            ->recordTitleAttribute('murid_nis')
            ->columns([
                TextColumn::make('murid_nis')
                    ->searchable(),
                TextColumn::make('murid_nama')
                    ->searchable(),
                TextColumn::make('murid_telpon')
                    ->searchable(),
                TextColumn::make('kelas.kelas_subnama')
                    ->label('Kelas')
                    ->sortable()
                    ->searchable(),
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
            'index' => ManageMurids::route('/'),
        ];
    }
}
