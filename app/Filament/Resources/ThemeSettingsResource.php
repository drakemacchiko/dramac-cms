<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ThemeSettingsResource\Pages;
use App\Filament\Resources\ThemeSettingsResource\RelationManagers;
use App\Models\ThemeSettings;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ThemeSettingsResource extends Resource
{
    protected static ?string $model = ThemeSettings::class;

    protected static ?string $navigationIcon = 'heroicon-o-paint-brush';

    protected static ?string $navigationGroup = 'Appearance';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Theme Settings';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Theme Configuration')
                    ->schema([
                        Forms\Components\Select::make('theme_name')
                            ->label('Theme')
                            ->options([
                                'default' => 'Default Theme',
                                'modern' => 'Modern Theme',
                                'classic' => 'Classic Theme',
                            ])
                            ->default('default')
                            ->required(),
                    ]),

                Forms\Components\Section::make('Color Scheme')
                    ->schema([
                        Forms\Components\ColorPicker::make('primary_color')
                            ->label('Primary Color')
                            ->default('#3b82f6'),
                        Forms\Components\ColorPicker::make('secondary_color')
                            ->label('Secondary Color')
                            ->default('#6b7280'),
                        Forms\Components\ColorPicker::make('accent_color')
                            ->label('Accent Color')
                            ->default('#f59e0b'),
                    ])
                    ->columns(3),

                Forms\Components\Section::make('Typography')
                    ->schema([
                        Forms\Components\Select::make('font_family')
                            ->label('Font Family')
                            ->options([
                                'Inter' => 'Inter',
                                'Roboto' => 'Roboto',
                                'Open Sans' => 'Open Sans',
                                'Lato' => 'Lato',
                                'Montserrat' => 'Montserrat',
                                'Playfair Display' => 'Playfair Display',
                            ])
                            ->default('Inter'),
                    ]),

                Forms\Components\Section::make('Layout Settings')
                    ->schema([
                        Forms\Components\Select::make('header_style')
                            ->label('Header Style')
                            ->options([
                                'default' => 'Default',
                                'centered' => 'Centered',
                                'minimal' => 'Minimal',
                            ])
                            ->default('default'),
                        Forms\Components\Select::make('sidebar_position')
                            ->label('Sidebar Position')
                            ->options([
                                'right' => 'Right',
                                'left' => 'Left',
                                'none' => 'No Sidebar',
                            ])
                            ->default('right'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Branding')
                    ->schema([
                        Forms\Components\FileUpload::make('logo_url')
                            ->label('Logo')
                            ->image()
                            ->directory('branding/logos'),
                        Forms\Components\FileUpload::make('favicon_url')
                            ->label('Favicon')
                            ->image()
                            ->directory('branding/favicons'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Custom CSS')
                    ->schema([
                        Forms\Components\Textarea::make('custom_css')
                            ->label('Custom CSS')
                            ->rows(10)
                            ->helperText('Add custom CSS to override theme styles.'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('theme_name')
                    ->label('Theme')
                    ->badge(),
                Tables\Columns\ColorColumn::make('primary_color')
                    ->label('Primary Color'),
                Tables\Columns\TextColumn::make('font_family')
                    ->label('Font'),
                Tables\Columns\TextColumn::make('header_style')
                    ->label('Header Style')
                    ->badge(),
                Tables\Columns\ImageColumn::make('logo_url')
                    ->label('Logo')
                    ->circular(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                // Remove bulk actions as there should only be one theme settings per tenant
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
            'index' => Pages\ListThemeSettings::route('/'),
            'create' => Pages\CreateThemeSettings::route('/create'),
            'edit' => Pages\EditThemeSettings::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->user()->role === 'super_admin' || auth()->user()->role === 'tenant_admin';
    }
}
