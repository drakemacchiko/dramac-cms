<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WidgetResource\Pages;
use App\Filament\Resources\WidgetResource\RelationManagers;
use App\Models\Widget;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class WidgetResource extends Resource
{
    protected static ?string $model = Widget::class;

    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';

    protected static ?string $navigationGroup = 'Appearance';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Widgets';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Widget Configuration')
                    ->schema([
                        Forms\Components\Select::make('area')
                            ->label('Widget Area')
                            ->options([
                                'sidebar' => 'Sidebar',
                                'footer' => 'Footer',
                                'header' => 'Header',
                            ])
                            ->required(),
                        Forms\Components\Select::make('type')
                            ->label('Widget Type')
                            ->options([
                                'text' => 'Text Widget',
                                'recent_posts' => 'Recent Posts',
                                'contact_info' => 'Contact Information',
                                'social_links' => 'Social Links',
                                'custom_html' => 'Custom HTML',
                            ])
                            ->live()
                            ->required(),
                        Forms\Components\TextInput::make('title')
                            ->label('Widget Title'),
                        Forms\Components\TextInput::make('order')
                            ->label('Display Order')
                            ->numeric()
                            ->default(0),
                        Forms\Components\Toggle::make('is_active')
                            ->label('Active')
                            ->default(true),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Content')
                    ->schema([
                        Forms\Components\Textarea::make('content')
                            ->label('Content')
                            ->rows(5)
                            ->visible(fn (Forms\Get $get) => in_array($get('type'), ['text', 'custom_html'])),
                    ]),

                Forms\Components\Section::make('Widget Settings')
                    ->schema([
                        // Recent Posts Settings
                        Forms\Components\TextInput::make('settings.limit')
                            ->label('Number of Posts to Show')
                            ->numeric()
                            ->default(5)
                            ->visible(fn (Forms\Get $get) => $get('type') === 'recent_posts'),

                        // Contact Info Settings
                        Forms\Components\TextInput::make('settings.address')
                            ->label('Address')
                            ->visible(fn (Forms\Get $get) => $get('type') === 'contact_info'),
                        Forms\Components\TextInput::make('settings.phone')
                            ->label('Phone')
                            ->tel()
                            ->visible(fn (Forms\Get $get) => $get('type') === 'contact_info'),
                        Forms\Components\TextInput::make('settings.email')
                            ->label('Email')
                            ->email()
                            ->visible(fn (Forms\Get $get) => $get('type') === 'contact_info'),
                        Forms\Components\Textarea::make('settings.hours')
                            ->label('Business Hours')
                            ->rows(4)
                            ->visible(fn (Forms\Get $get) => $get('type') === 'contact_info'),

                        // Social Links Settings
                        Forms\Components\TextInput::make('settings.facebook')
                            ->label('Facebook URL')
                            ->url()
                            ->visible(fn (Forms\Get $get) => $get('type') === 'social_links'),
                        Forms\Components\TextInput::make('settings.twitter')
                            ->label('Twitter URL')
                            ->url()
                            ->visible(fn (Forms\Get $get) => $get('type') === 'social_links'),
                        Forms\Components\TextInput::make('settings.linkedin')
                            ->label('LinkedIn URL')
                            ->url()
                            ->visible(fn (Forms\Get $get) => $get('type') === 'social_links'),
                        Forms\Components\TextInput::make('settings.instagram')
                            ->label('Instagram URL')
                            ->url()
                            ->visible(fn (Forms\Get $get) => $get('type') === 'social_links'),
                        Forms\Components\TextInput::make('settings.youtube')
                            ->label('YouTube URL')
                            ->url()
                            ->visible(fn (Forms\Get $get) => $get('type') === 'social_links'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'text' => 'gray',
                        'recent_posts' => 'primary',
                        'contact_info' => 'success',
                        'social_links' => 'warning',
                        'custom_html' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('area')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'sidebar' => 'primary',
                        'footer' => 'secondary',
                        'header' => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('order')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('area')
                    ->options([
                        'sidebar' => 'Sidebar',
                        'footer' => 'Footer',
                        'header' => 'Header',
                    ]),
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'text' => 'Text Widget',
                        'recent_posts' => 'Recent Posts',
                        'contact_info' => 'Contact Information',
                        'social_links' => 'Social Links',
                        'custom_html' => 'Custom HTML',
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
            ])
            ->reorderable('order');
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
            'index' => Pages\ListWidgets::route('/'),
            'create' => Pages\CreateWidget::route('/create'),
            'edit' => Pages\EditWidget::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->user()->role === 'super_admin' || auth()->user()->role === 'tenant_admin';
    }
}
