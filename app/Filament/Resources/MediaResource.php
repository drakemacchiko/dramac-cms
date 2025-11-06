<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MediaResource\Pages;
use App\Models\Media;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MediaResource extends Resource
{
    protected static ?string $model = Media::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';

    protected static ?string $navigationGroup = 'Content Management';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('File Upload')
                    ->schema([
                        Forms\Components\FileUpload::make('file_path')
                            ->label('File')
                            ->required()
                            ->directory('media')
                            ->preserveFilenames()
                            ->acceptedFileTypes([
                                'image/jpeg',
                                'image/png',
                                'image/gif',
                                'image/webp',
                                'image/svg+xml',
                                'application/pdf',
                                'application/msword',
                                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                'video/mp4',
                                'video/mpeg',
                                'video/quicktime',
                                'audio/mpeg',
                                'audio/wav',
                            ])
                            ->maxSize(50 * 1024) // 50MB
                            ->imageEditor()
                            ->imageEditorAspectRatios([
                                null,
                                '16:9',
                                '4:3',
                                '1:1',
                            ])
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set) {
                                if ($state) {
                                    $file = $state;
                                    if (is_object($file) && method_exists($file, 'getClientOriginalName')) {
                                        $originalName = $file->getClientOriginalName();
                                        $set('original_name', $originalName);
                                        $set('file_name', pathinfo($originalName, PATHINFO_FILENAME));
                                        $set('file_extension', pathinfo($originalName, PATHINFO_EXTENSION));
                                        $set('mime_type', $file->getMimeType());
                                        $set('file_size', $file->getSize());
                                    }
                                }
                            }),
                    ]),

                Forms\Components\Section::make('File Information')
                    ->schema([
                        Forms\Components\TextInput::make('file_name')
                            ->required()
                            ->maxLength(255)
                            ->label('Display Name'),

                        Forms\Components\Textarea::make('alt_text')
                            ->label('Alt Text')
                            ->helperText('Describe the image for accessibility')
                            ->maxLength(255)
                            ->rows(2),

                        Forms\Components\Textarea::make('description')
                            ->maxLength(1000)
                            ->rows(3),

                        Forms\Components\TextInput::make('caption')
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Technical Details')
                    ->schema([
                        Forms\Components\TextInput::make('original_name')
                            ->label('Original Filename')
                            ->disabled(),

                        Forms\Components\TextInput::make('file_extension')
                            ->label('File Type')
                            ->disabled(),

                        Forms\Components\TextInput::make('mime_type')
                            ->label('MIME Type')
                            ->disabled(),

                        Forms\Components\TextInput::make('file_size')
                            ->label('File Size (bytes)')
                            ->disabled(),
                    ])
                    ->columns(2)
                    ->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('file_path')
                    ->label('Preview')
                    ->size(60)
                    ->square()
                    ->defaultImageUrl(fn ($record) => match($record->getFileType()) {
                        'document' => asset('images/icons/document.svg'),
                        'video' => asset('images/icons/video.svg'),
                        'audio' => asset('images/icons/audio.svg'),
                        default => asset('images/icons/file.svg'),
                    }),

                Tables\Columns\TextColumn::make('file_name')
                    ->searchable()
                    ->sortable()
                    ->limit(30),

                Tables\Columns\TextColumn::make('file_extension')
                    ->label('Type')
                    ->badge()
                    ->color(fn (string $state): string => match (strtolower($state)) {
                        'jpg', 'jpeg', 'png', 'gif', 'webp', 'svg' => 'success',
                        'pdf', 'doc', 'docx' => 'info',
                        'mp4', 'mpeg', 'mov' => 'warning',
                        'mp3', 'wav' => 'gray',
                        default => 'secondary',
                    }),

                Tables\Columns\TextColumn::make('file_size')
                    ->label('Size')
                    ->formatStateUsing(fn ($state) => self::formatFileSize($state))
                    ->sortable(),

                Tables\Columns\TextColumn::make('mime_type')
                    ->label('MIME Type')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('alt_text')
                    ->limit(30)
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('file_extension')
                    ->label('File Type')
                    ->options([
                        'jpg' => 'JPG',
                        'jpeg' => 'JPEG',
                        'png' => 'PNG',
                        'gif' => 'GIF',
                        'webp' => 'WebP',
                        'svg' => 'SVG',
                        'pdf' => 'PDF',
                        'doc' => 'DOC',
                        'docx' => 'DOCX',
                        'mp4' => 'MP4',
                        'mpeg' => 'MPEG',
                        'mov' => 'MOV',
                        'mp3' => 'MP3',
                        'wav' => 'WAV',
                    ]),

                Tables\Filters\Filter::make('images_only')
                    ->label('Images Only')
                    ->query(fn (Builder $query) => 
                        $query->whereIn('file_extension', ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'])
                    ),

                Tables\Filters\Filter::make('created_at')
                    ->form([
                        Forms\Components\DatePicker::make('created_from'),
                        Forms\Components\DatePicker::make('created_until'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                
                Tables\Actions\Action::make('download')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(fn (Media $record): string => asset('storage/' . $record->file_path))
                    ->openUrlInNewTab(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListMedia::route('/'),
            'create' => Pages\CreateMedia::route('/create'),
            'view' => Pages\ViewMedia::route('/{record}'),
            'edit' => Pages\EditMedia::route('/{record}/edit'),
        ];
    }

    public static function formatFileSize(int $size): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $size > 1024 && $i < count($units) - 1; $i++) {
            $size /= 1024;
        }
        
        return round($size, 2) . ' ' . $units[$i];
    }
}