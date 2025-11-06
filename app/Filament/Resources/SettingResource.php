<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SettingResource\Pages;
use App\Models\Setting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SettingResource extends Resource
{
    protected static ?string $model = Setting::class;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationGroup = 'System';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Settings';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Setting Information')
                    ->schema([
                        Forms\Components\TextInput::make('key')
                            ->required()
                            ->maxLength(255)
                            ->unique(Setting::class, 'key', ignoreRecord: true)
                            ->helperText('Unique identifier for this setting (e.g., site_name, contact_email)'),

                        Forms\Components\TextInput::make('display_name')
                            ->required()
                            ->maxLength(255)
                            ->helperText('Human-readable name for this setting'),

                        Forms\Components\Textarea::make('description')
                            ->maxLength(1000)
                            ->rows(3)
                            ->helperText('Description of what this setting controls'),

                        Forms\Components\Select::make('type')
                            ->required()
                            ->options([
                                'text' => 'Text',
                                'textarea' => 'Textarea',
                                'number' => 'Number',
                                'boolean' => 'Boolean',
                                'email' => 'Email',
                                'url' => 'URL',
                                'select' => 'Select',
                                'json' => 'JSON',
                                'file' => 'File',
                                'image' => 'Image',
                            ])
                            ->live()
                            ->afterStateUpdated(fn (callable $set) => $set('value', null)),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Setting Value')
                    ->schema([
                        Forms\Components\Textarea::make('options')
                            ->label('Select Options (JSON)')
                            ->helperText('For select type: {"option1": "Label 1", "option2": "Label 2"}')
                            ->rows(3)
                            ->visible(fn (Forms\Get $get) => $get('type') === 'select'),

                        Forms\Components\TextInput::make('value')
                            ->label('Value')
                            ->visible(fn (Forms\Get $get) => in_array($get('type'), ['text', 'email', 'url', 'number'])),

                        Forms\Components\Textarea::make('value')
                            ->label('Value')
                            ->rows(4)
                            ->visible(fn (Forms\Get $get) => in_array($get('type'), ['textarea', 'json'])),

                        Forms\Components\Toggle::make('value')
                            ->label('Value')
                            ->visible(fn (Forms\Get $get) => $get('type') === 'boolean'),

                        Forms\Components\Select::make('value')
                            ->label('Value')
                            ->options(function (Forms\Get $get) {
                                $options = $get('options');
                                if (empty($options)) {
                                    return [];
                                }
                                
                                $decoded = json_decode($options, true);
                                return is_array($decoded) ? $decoded : [];
                            })
                            ->visible(fn (Forms\Get $get) => $get('type') === 'select'),

                        Forms\Components\FileUpload::make('value')
                            ->label('File')
                            ->directory('settings')
                            ->visible(fn (Forms\Get $get) => $get('type') === 'file'),

                        Forms\Components\FileUpload::make('value')
                            ->label('Image')
                            ->image()
                            ->directory('settings')
                            ->imageEditor()
                            ->visible(fn (Forms\Get $get) => $get('type') === 'image'),
                    ])
                    ->columnSpanFull(),

                Forms\Components\Section::make('Configuration')
                    ->schema([
                        Forms\Components\Select::make('group')
                            ->options([
                                'general' => 'General',
                                'seo' => 'SEO',
                                'social' => 'Social Media',
                                'email' => 'Email',
                                'theme' => 'Theme',
                                'api' => 'API',
                                'security' => 'Security',
                                'advanced' => 'Advanced',
                            ])
                            ->default('general')
                            ->required(),

                        Forms\Components\Toggle::make('is_public')
                            ->label('Public Setting')
                            ->helperText('Can this setting be accessed in frontend templates?')
                            ->default(false),

                        Forms\Components\Toggle::make('is_required')
                            ->label('Required Setting')
                            ->helperText('Must this setting have a value?')
                            ->default(false),

                        Forms\Components\TextInput::make('validation_rules')
                            ->label('Validation Rules')
                            ->helperText('Laravel validation rules (e.g., required|email|max:255)')
                            ->maxLength(255),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('display_name')
                    ->label('Setting Name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('key')
                    ->label('Key')
                    ->searchable()
                    ->fontFamily('mono')
                    ->copyable(),

                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'text', 'textarea' => 'gray',
                        'number' => 'blue',
                        'boolean' => 'success',
                        'email' => 'info',
                        'url' => 'purple',
                        'select' => 'orange',
                        'json' => 'yellow',
                        'file', 'image' => 'pink',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('value')
                    ->limit(50)
                    ->formatStateUsing(function ($state, $record) {
                        return match ($record->type) {
                            'boolean' => $state ? 'Yes' : 'No',
                            'file', 'image' => $state ? 'File uploaded' : 'No file',
                            'json' => $state ? 'JSON data' : 'Empty',
                            default => $state ?: 'Not set',
                        };
                    }),

                Tables\Columns\TextColumn::make('group')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'general' => 'gray',
                        'seo' => 'success',
                        'social' => 'blue',
                        'email' => 'info',
                        'theme' => 'purple',
                        'api' => 'orange',
                        'security' => 'danger',
                        'advanced' => 'yellow',
                        default => 'gray',
                    }),

                Tables\Columns\IconColumn::make('is_public')
                    ->boolean()
                    ->label('Public'),

                Tables\Columns\IconColumn::make('is_required')
                    ->boolean()
                    ->label('Required'),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'text' => 'Text',
                        'textarea' => 'Textarea',
                        'number' => 'Number',
                        'boolean' => 'Boolean',
                        'email' => 'Email',
                        'url' => 'URL',
                        'select' => 'Select',
                        'json' => 'JSON',
                        'file' => 'File',
                        'image' => 'Image',
                    ]),

                Tables\Filters\SelectFilter::make('group')
                    ->options([
                        'general' => 'General',
                        'seo' => 'SEO',
                        'social' => 'Social Media',
                        'email' => 'Email',
                        'theme' => 'Theme',
                        'api' => 'API',
                        'security' => 'Security',
                        'advanced' => 'Advanced',
                    ]),

                Tables\Filters\Filter::make('is_public')
                    ->label('Public Settings')
                    ->query(fn (Builder $query): Builder => $query->where('is_public', true)),

                Tables\Filters\Filter::make('is_required')
                    ->label('Required Settings')
                    ->query(fn (Builder $query): Builder => $query->where('is_required', true)),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),

                    Tables\Actions\BulkAction::make('make_public')
                        ->label('Make Public')
                        ->icon('heroicon-o-eye')
                        ->requiresConfirmation()
                        ->action(function ($records) {
                            $records->each(function ($record) {
                                $record->update(['is_public' => true]);
                            });
                        })
                        ->color('success'),

                    Tables\Actions\BulkAction::make('make_private')
                        ->label('Make Private')
                        ->icon('heroicon-o-eye-slash')
                        ->requiresConfirmation()
                        ->action(function ($records) {
                            $records->each(function ($record) {
                                $record->update(['is_public' => false]);
                            });
                        })
                        ->color('gray'),
                ]),
            ])
            ->defaultSort('group')
            ->groupedBulkActions([
                // Add grouped bulk actions here if needed
            ])
            ->groups([
                'group' => Tables\Grouping\Group::make('group')
                    ->label('Setting Group')
                    ->collapsible(),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('tenant_id', auth()->user()->tenant_id)
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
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
            'index' => Pages\ListSettings::route('/'),
            'create' => Pages\CreateSetting::route('/create'),
            'view' => Pages\ViewSetting::route('/{record}'),
            'edit' => Pages\EditSetting::route('/{record}/edit'),
        ];
    }
}