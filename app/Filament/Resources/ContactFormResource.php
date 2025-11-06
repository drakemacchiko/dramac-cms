<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactFormResource\Pages;
use App\Filament\Resources\ContactFormResource\RelationManagers;
use App\Models\ContactForm;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ContactFormResource extends Resource
{
    protected static ?string $model = ContactForm::class;

    protected static ?string $navigationIcon = 'heroicon-o-envelope';

    protected static ?string $navigationGroup = 'Forms & Submissions';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Contact Forms';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Form Details')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (string $context, $state, Forms\Set $set) {
                                if ($context === 'create') {
                                    $set('slug', \Illuminate\Support\Str::slug($state));
                                }
                            }),
                        Forms\Components\TextInput::make('slug')
                            ->required()
                            ->rules(['alpha_dash'])
                            ->unique(ignoreRecord: true),
                        Forms\Components\TextInput::make('title')
                            ->required(),
                        Forms\Components\Textarea::make('description')
                            ->rows(3),
                        Forms\Components\Toggle::make('is_active')
                            ->label('Active')
                            ->default(true),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Form Fields')
                    ->schema([
                        Forms\Components\Repeater::make('fields')
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->label('Field Name')
                                    ->required()
                                    ->rules(['alpha_dash']),
                                Forms\Components\TextInput::make('label')
                                    ->label('Field Label')
                                    ->required(),
                                Forms\Components\Select::make('type')
                                    ->label('Field Type')
                                    ->options([
                                        'text' => 'Text',
                                        'email' => 'Email',
                                        'phone' => 'Phone',
                                        'textarea' => 'Textarea',
                                        'number' => 'Number',
                                        'select' => 'Select',
                                        'checkbox' => 'Checkbox',
                                        'radio' => 'Radio',
                                    ])
                                    ->required(),
                                Forms\Components\Textarea::make('options')
                                    ->label('Options (one per line)')
                                    ->helperText('For select, checkbox, and radio fields')
                                    ->visible(fn (Forms\Get $get) => in_array($get('type'), ['select', 'checkbox', 'radio'])),
                                Forms\Components\TextInput::make('placeholder')
                                    ->label('Placeholder'),
                                Forms\Components\Toggle::make('required')
                                    ->label('Required')
                                    ->default(false),
                            ])
                            ->columns(2)
                            ->collapsible()
                            ->addActionLabel('Add Field')
                            ->default([
                                ['name' => 'name', 'label' => 'Name', 'type' => 'text', 'required' => true],
                                ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true],
                                ['name' => 'message', 'label' => 'Message', 'type' => 'textarea', 'required' => true],
                            ]),
                    ]),

                Forms\Components\Section::make('Notifications')
                    ->schema([
                        Forms\Components\TextInput::make('notification_email')
                            ->label('Notification Email')
                            ->email()
                            ->helperText('Email address to receive form submissions'),
                        Forms\Components\Textarea::make('success_message')
                            ->label('Success Message')
                            ->default('Thank you for your message. We will get back to you soon!')
                            ->rows(3),
                    ]),

                Forms\Components\Section::make('Security Settings')
                    ->schema([
                        Forms\Components\Toggle::make('settings.recaptcha_enabled')
                            ->label('Enable reCAPTCHA')
                            ->live(),
                        Forms\Components\TextInput::make('settings.recaptcha_site_key')
                            ->label('reCAPTCHA Site Key')
                            ->visible(fn (Forms\Get $get) => $get('settings.recaptcha_enabled')),
                        Forms\Components\TextInput::make('settings.recaptcha_secret_key')
                            ->label('reCAPTCHA Secret Key')
                            ->password()
                            ->visible(fn (Forms\Get $get) => $get('settings.recaptcha_enabled')),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('slug')
                    ->badge(),
                Tables\Columns\TextColumn::make('submissions_count')
                    ->label('Submissions')
                    ->counts('submissions'),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->url(fn (ContactForm $record): string => route('frontend.contact', $record->slug))
                    ->icon('heroicon-m-eye')
                    ->openUrlInNewTab(),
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
            RelationManagers\SubmissionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListContactForms::route('/'),
            'create' => Pages\CreateContactForm::route('/create'),
            'edit' => Pages\EditContactForm::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->user()->role === 'super_admin' || auth()->user()->role === 'tenant_admin';
    }
}
