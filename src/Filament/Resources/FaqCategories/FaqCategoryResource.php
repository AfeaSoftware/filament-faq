<?php

declare(strict_types=1);

namespace Afea\Cms\Faq\Filament\Resources\FaqCategories;

use Afea\Cms\Faq\Filament\Resources\FaqCategories\Pages\CreateFaqCategory;
use Afea\Cms\Faq\Filament\Resources\FaqCategories\Pages\EditFaqCategory;
use Afea\Cms\Faq\Filament\Resources\FaqCategories\Pages\ListFaqCategories;
use Afea\Cms\Faq\Models\FaqCategory;
use BackedEnum;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class FaqCategoryResource extends Resource
{
    public static function getModel(): string
    {
        /** @var class-string<FaqCategory> */
        return config('afea-faq.models.faq_category', FaqCategory::class);
    }

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFolder;

    public static function getNavigationLabel(): string
    {
        return __('afea-faq::category.navigation_label');
    }

    public static function getModelLabel(): string
    {
        return __('afea-faq::category.model_label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('afea-faq::category.plural_model_label');
    }

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return config('afea-faq.filament.navigation_group', 'Content');
    }

    public static function getNavigationSort(): ?int
    {
        return (int) config('afea-faq.filament.navigation_sort', 60) + 1;
    }

    public static function shouldRegisterNavigation(): bool
    {
        return (bool) config('afea-faq.filament.categories_in_navigation', false);
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('afea-faq::category.section'))
                ->schema([
                    TextInput::make('name')
                        ->label(__('afea-faq::category.name'))
                        ->required()
                        ->maxLength(255),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('afea-faq::category.name'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('faqs_count')
                    ->label(__('afea-faq::category.faqs_count'))
                    ->counts('faqs')
                    ->sortable(),
            ])
            ->recordActions([
                ActionGroup::make([
                    EditAction::make(),
                    DeleteAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFaqCategories::route('/'),
            'create' => CreateFaqCategory::route('/create'),
            'edit' => EditFaqCategory::route('/{record}/edit'),
        ];
    }
}
