<?php

declare(strict_types=1);

namespace Afea\Cms\Faq\Filament\RelationManagers;

use Afea\Cms\Faq\Concerns\HasFaqs;
use Filament\Actions\ActionGroup;
use Filament\Actions\AttachAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DetachAction;
use Filament\Actions\DetachBulkAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Drop this relation manager into any Filament resource whose model uses
 * {@see HasFaqs} to manage the attached FAQ list:
 *
 *     public static function getRelations(): array
 *     {
 *         return [FaqsRelationManager::class];
 *     }
 *
 * Uses the pivot `order` column so admins can drag-and-drop FAQ order per
 * host record independently.
 */
class FaqsRelationManager extends RelationManager
{
    protected static string $relationship = 'faqs';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('afea-faq::faq.relation_title');
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('question')
            ->reorderable('faqables.order')
            ->defaultSort('faqables.order')
            ->columns([
                TextColumn::make('question')
                    ->label(__('afea-faq::faq.question'))
                    ->searchable()
                    ->limit(60)
                    ->tooltip(fn ($record): ?string => Str::length((string) $record->question) > 60 ? $record->question : null),

                TextColumn::make('category.name')
                    ->label(__('afea-faq::faq.category'))
                    ->badge()
                    ->color('gray')
                    ->toggleable(),
            ])
            ->headerActions([
                AttachAction::make()
                    ->preloadRecordSelect()
                    ->recordSelectSearchColumns(['question']),
            ])
            ->recordActions([
                ActionGroup::make([
                    DetachAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DetachBulkAction::make(),
                ]),
            ]);
    }
}
