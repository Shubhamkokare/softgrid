<?php

namespace App\Filament\Resources\Applications\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Columns\SelectColumn;
use Illuminate\Support\Facades\Mail;
use App\Mail\RejectedNotification;
use App\Mail\SelectedNotification;
use App\Mail\ShortlistedNotification;


class ApplicationsTable
{
    
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->searchable(),    
                     TextColumn::make('job.title')
                    ->label('Job Title')
                    ->searchable()
                    ->sortable()
                    ->color('primary')
                    ->weight('medium'),           
                TextColumn::make('user.name')
                    ->sortable(),
                     TextColumn::make('user.resume.id')
                    ->label('Resume')
                    ->formatStateUsing(function ($state) {
                        return $state ? 'View Resume' : 'No Resume';
                    })
                    ->url(fn ($record) => route('admin.resume.view', $record->user_id))
                    ->openUrlInNewTab()
                    ->color('primary')
                    ->alignCenter(),
                    TextColumn::make('created_at')
                    ->label('Applied At')
                    ->dateTime('M j, Y h:i A')
                    ->sortable()
                    ->icon('heroicon-o-calendar')
                    ->color('gray'),

                TextColumn::make('updated_at')
                    ->label('Last Updated')
                    ->dateTime('M j, Y h:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('interview_at')
                    ->label('Interview Time')
                    ->dateTime('d-m-Y h:i A', 'Asia/Kolkata') // specify timezone here
                    ->sortable(),
                TextColumn::make('job_id') 
                    ->label('Job')                  
                    ->sortable(),
                      SelectColumn::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'shortlisted' => 'Shortlisted',
                        'selected' => 'Selected',
                        'rejected' => 'Rejected',
                        'interview' => 'Interview Scheduled',
                    ])
                    ->afterStateUpdated(function ($record, $state) {
                        if (in_array($state, ['shortlisted', 'selected', 'rejected'])) {
                            if ($state === 'shortlisted') {
                                \App\Models\Shortlist::create([
                                         'user_id' => $record->user_id,
                                         'job_id' => $record->job_id,
                                          'status' => 'shortlisted',
                                         'documents' => $record->documents,
                                          ]);
                                Mail::to($record->user->email)->send(new ShortlistedNotification($record));
                                                                     $record->delete();

                            } elseif ($state === 'selected') {
                                            \App\Models\Selected::create([
                                         'user_id' => $record->user_id,
                                         'job_id' => $record->job_id,
                                          'status' => 'selected',
                                         'documents' => $record->documents,
                                          ]);

                                Mail::to($record->user->email)->send(new SelectedNotification($record));
                                            $record->delete();

                            } elseif ($state === 'rejected') {
                                  \App\Models\Rejected::create([
                                         'user_id' => $record->user_id,
                                         'job_id' => $record->job_id,
                                          'status' => 'rejected',
                                         'documents' => $record->documents,
                                          ]);
                                     $record->delete();
                                Mail::to($record->user->email)->send(new RejectedNotification($record));
                            }
                        }
                    }),             
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
