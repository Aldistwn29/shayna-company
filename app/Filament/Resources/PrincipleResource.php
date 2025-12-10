<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PrincipleResource\Pages;
use App\Models\Principle;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Get;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Illuminate\Support\HtmlString;
use Illuminate\Database\Eloquent\Builder;

class PrincipleResource extends Resource
{
    protected static ?string $model = Principle::class;

    protected static ?string $navigationIcon = 'heroicon-o-light-bulb';

    protected static ?string $navigationGroup = 'Content';

    protected static ?string $modelLabel = 'Principle';

    /**
     * Badge jumlah record di sidebar.
     */
    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Section::make('Informasi Utama')
                ->columns(2)
                ->schema([
                    TextInput::make('title')
                        ->label('Judul')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(255)
                        ->live(onBlur: true),
                    Toggle::make('is_active')
                        ->label('Aktif')
                        ->default(true)
                        ->helperText('Nonaktifkan untuk sembunyikan dari publik.'),
                    FileUpload::make('image_url')
                        ->label('Gambar')
                        ->image()
                        ->directory('principles/images')
                        ->imageEditor()
                        ->imageEditorAspectRatios([
                            '1:1',
                            '4:3',
                            '16:9',
                        ])
                        ->required()
                        ->maxSize(2048)
                        ->columnSpanFull(),
                    Textarea::make('description')
                        ->label('Deskripsi')
                        ->rows(4)
                        ->maxLength(1000)
                        ->columnSpanFull(),
                ]),
            Section::make('Ikon & SVG')
                ->columns(2)
                ->schema([
                    Textarea::make('icon_svg')
                        ->label('SVG Icon')
                        ->rows(6)
                        ->helperText('Tempel markup SVG. Akan dipratinjau otomatis.')
                        ->columnSpan(1),
                    Forms\Components\Placeholder::make('icon_preview')
                        ->label('Preview')
                        ->content(fn(Get $get) => $get('icon_svg')
                            ? new HtmlString($get('icon_svg'))
                            : 'SVG belum diisi')
                        ->columnSpan(1)
                        ->visible(fn(Get $get) => filled($get('icon_svg'))),
                ]),
        ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\ImageColumn::make('image_url')
                    ->label('Image')
                    ->square()
                    ->height(60),


                Tables\Columns\TextColumn::make('description')
                    ->label('Description')
                    ->limit(50)
                    ->wrap(),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Active')
                    ->sortable(),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPrinciples::route('/'),
            'create' => Pages\CreatePrinciple::route('/create'),
            'edit' => Pages\EditPrinciple::route('/{record}/edit'),
            'view' => Pages\ViewPrinciple::route('/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->orderBy('sort_order')
            ->orderByDesc('id');
    }
}
