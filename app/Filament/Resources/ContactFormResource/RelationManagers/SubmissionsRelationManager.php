<?php

namespace App\Filament\Resources\ContactFormResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Models\ContactFormSubmission;

class SubmissionsRelationManager extends RelationManager
{
    protected static string $relationship = 'submissions';

    protected static ?string $recordTitleAttribute = 'id';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Submission Details')
                    ->schema([
                        Forms\Components\KeyValue::make('data')
                            ->label('Form Data')
                            ->disabled()
                            ->columnSpanFull(),
                        
                        Forms\Components\TextInput::make('ip_address')
                            ->label('IP Address')
                            ->disabled(),
                        
                        Forms\Components\TextInput::make('user_agent')
                            ->label('User Agent')
                            ->disabled()
                            ->columnSpanFull(),
                        
                        Forms\Components\Toggle::make('is_read')
                            ->label('Mark as Read')
                            ->default(false),
                        
                        Forms\Components\Textarea::make('notes')
                            ->label('Internal Notes')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('submitted_at')
                    ->label('Submitted')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
                
                Tables\Columns\ViewColumn::make('data')
                    ->label('Form Data')
                    ->view('filament.tables.columns.form-data')
                    ->searchable(false)
                    ->sortable(false),
                
                Tables\Columns\TextColumn::make('ip_address')
                    ->label('IP Address')
                    ->toggleable()
                    ->toggledHiddenByDefault(),
                
                Tables\Columns\IconColumn::make('is_read')
                    ->label('Read')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable()
                    ->toggleable()
                    ->toggledHiddenByDefault(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_read')
                    ->label('Read Status')
                    ->placeholder('All submissions')
                    ->trueLabel('Read submissions')
                    ->falseLabel('Unread submissions'),
                
                Tables\Filters\Filter::make('submitted_today')
                    ->label('Submitted Today')
                    ->query(fn (Builder $query): Builder => $query->whereDate('submitted_at', today())),
                
                Tables\Filters\Filter::make('submitted_this_week')
                    ->label('This Week')
                    ->query(fn (Builder $query): Builder => $query->whereBetween('submitted_at', [
                        now()->startOfWeek(),
                        now()->endOfWeek()
                    ])),
            ])
            ->headerActions([
                Tables\Actions\Action::make('mark_all_read')
                    ->label('Mark All as Read')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->action(function () {
                        $this->getOwnerRecord()->submissions()->update(['is_read' => true]);
                        
                        $this->notify('success', 'All submissions marked as read');
                    })
                    ->requiresConfirmation(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->modalWidth('4xl'),
                
                Tables\Actions\EditAction::make()
                    ->modalWidth('2xl'),
                
                Tables\Actions\Action::make('toggle_read')
                    ->label(fn (ContactFormSubmission $record): string => $record->is_read ? 'Mark Unread' : 'Mark Read')
                    ->icon(fn (ContactFormSubmission $record): string => $record->is_read ? 'heroicon-o-x-circle' : 'heroicon-o-check-circle')
                    ->color(fn (ContactFormSubmission $record): string => $record->is_read ? 'gray' : 'success')
                    ->action(function (ContactFormSubmission $record) {
                        $record->update(['is_read' => !$record->is_read]);
                        
                        $status = $record->is_read ? 'read' : 'unread';
                        $this->notify('success', "Submission marked as {$status}");
                    }),
                
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('mark_read')
                        ->label('Mark as Read')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->action(function ($records) {
                            $records->each->update(['is_read' => true]);
                            
                            $count = $records->count();
                            $this->notify('success', "{$count} submissions marked as read");
                        }),
                    
                    Tables\Actions\BulkAction::make('mark_unread')
                        ->label('Mark as Unread')
                        ->icon('heroicon-o-x-circle')
                        ->color('gray')
                        ->action(function ($records) {
                            $records->each->update(['is_read' => false]);
                            
                            $count = $records->count();
                            $this->notify('success', "{$count} submissions marked as unread");
                        }),
                    
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('submitted_at', 'desc')
            ->poll('30s') // Auto-refresh every 30 seconds
            ->emptyStateHeading('No submissions yet')
            ->emptyStateDescription('Submissions will appear here when users fill out this form.')
            ->emptyStateIcon('heroicon-o-inbox');
    }
}