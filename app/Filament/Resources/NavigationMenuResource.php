<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NavigationMenuResource\Pages;
use App\Filament\Resources\NavigationMenuResource\RelationManagers;
use App\Models\NavigationMenu;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class NavigationMenuResource extends Resource
{
    protected static ?string $model = NavigationMenu::class;

    protected static ?string $navigationIcon = 'heroicon-o-bars-3';

    protected static ?string $navigationGroup = 'Appearance';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Menus';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Menu Details')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (string $context, $state, Forms\Set $set) {
                                if ($context === 'create') {
                                    $set('slug', \Illuminate\Support\Str::slug($state));
                                }
                            }),
                        Forms\Components\Select::make('location')
                            ->label('Menu Location')
                            ->options([
                                'header' => 'Header',
                                'footer' => 'Footer',
                                'sidebar' => 'Sidebar',
                            ])
                            ->required(),
                        Forms\Components\Toggle::make('is_active')
                            ->label('Active')
                            ->default(true),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Menu Items')
                    ->schema([
                        Forms\Components\Repeater::make('items')
                            ->relationship()
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->required(),
                                Forms\Components\Select::make('type')
                                    ->options([
                                        'custom' => 'Custom URL',
                                        'page' => 'Page',
                                        'post' => 'Post',
                                        'category' => 'Category',
                                    ])
                                    ->live()
                                    ->required(),
                                Forms\Components\TextInput::make('url')
                                    ->label('URL')
                                    ->visible(fn (Forms\Get $get) => $get('type') === 'custom'),
                                Forms\Components\Select::make('target_id')
                                    ->label('Select Page')
                                    ->options(function (Forms\Get $get) {
                                        $type = $get('type');
                                        if ($type === 'page') {
                                            return \App\Models\Page::where('tenant_id', auth()->user()->tenant_id)
                                                ->pluck('title', 'id');
                                        } elseif ($type === 'post') {
                                            return \App\Models\Post::where('tenant_id', auth()->user()->tenant_id)
                                                ->pluck('title', 'id');
                                        } elseif ($type === 'category') {
                                            return \App\Models\Category::where('tenant_id', auth()->user()->tenant_id)
                                                ->pluck('name', 'id');
                                        }
                                        return [];
                                    })
                                    ->visible(fn (Forms\Get $get) => in_array($get('type'), ['page', 'post', 'category'])),
                                Forms\Components\TextInput::make('css_class')
                                    ->label('CSS Class'),
                                Forms\Components\TextInput::make('order')
                                    ->numeric()
                                    ->default(0),
                                Forms\Components\Toggle::make('is_active')
                                    ->label('Active')
                                    ->default(true),
                            ])
                            ->columns(2)
                            ->collapsible()
                            ->reorderable('order')
                            ->addActionLabel('Add Menu Item'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('location')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'header' => 'primary',
                        'footer' => 'secondary',
                        'sidebar' => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('items_count')
                    ->label('Items')
                    ->counts('items'),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('location')
                    ->options([
                        'header' => 'Header',
                        'footer' => 'Footer',
                        'sidebar' => 'Sidebar',
                    ]),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active'),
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

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('tenant_id', auth()->user()->tenant_id);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNavigationMenus::route('/'),
            'create' => Pages\CreateNavigationMenu::route('/create'),
            'edit' => Pages\EditNavigationMenu::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->user()->role === 'super_admin' || auth()->user()->role === 'tenant_admin';
    }
}
