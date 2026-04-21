<?php

declare(strict_types=1);

namespace Afea\Cms\Faq\Filament\Resources\Faqs;

use Afea\Cms\Faq\Filament\Resources\Faqs\Pages\CreateFaq;
use Afea\Cms\Faq\Filament\Resources\Faqs\Pages\EditFaq;
use Afea\Cms\Faq\Filament\Resources\Faqs\Pages\ListFaqs;
use Afea\Cms\Faq\Models\Faq;
use BackedEnum;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use UnitEnum;

class FaqResource extends Resource
{
    public static function getModel(): string
    {
        /** @var class-string<Faq> */
        return config('afea-faq.models.faq', Faq::class);
    }

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedQuestionMarkCircle;

    public static function getNavigationLabel(): string
    {
        return __('afea-faq::faq.navigation_label');
    }

    public static function getModelLabel(): string
    {
        return __('afea-faq::faq.model_label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('afea-faq::faq.plural_model_label');
    }

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return config('afea-faq.filament.navigation_group', 'Content');
    }

    public static function getNavigationSort(): ?int
    {
        return (int) config('afea-faq.filament.navigation_sort', 60);
    }

    protected static ?string $recordTitleAttribute = 'question';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(12)->schema([
                Group::make([
                    Section::make(__('afea-faq::faq.content_section'))
                        ->description(__('afea-faq::faq.content_section_description'))
                        ->schema([
                            TextInput::make('question')
                                ->label(__('afea-faq::faq.question'))
                                ->required()
                                ->maxLength(255),

                            RichEditor::make('answer')
                                ->label(__('afea-faq::faq.answer'))
                                ->toolbarButtons([
                                    ['bold', 'italic', 'underline', 'strike', 'link'],
                                    ['h2', 'h3'],
                                    ['blockquote', 'bulletList', 'orderedList'],
                                    ['customBlocks'],
                                    ['undo', 'redo'],
                                ])
                                ->customBlocks((array) config('afea-cms.rich_content.blocks', []))
                                ->activePanel('customBlocks')
                                ->required(),
                        ])
                        ->collapsible(),
                ])->columnSpan(['sm' => 12, 'md' => 8]),

                Group::make([
                    Section::make(__('afea-faq::faq.settings_section'))
                        ->description(__('afea-faq::faq.settings_section_description'))
                        ->schema([
                            Select::make('faq_category_id')
                                ->label(__('afea-faq::faq.category'))
                                ->relationship('category', 'name')
                                ->searchable()
                                ->preload()
                                ->native(false)
                                ->createOptionForm([
                                    TextInput::make('name')
                                        ->label(__('afea-faq::category.name'))
                                        ->required()
                                        ->maxLength(255),
                                ]),

                            TextInput::make('order')
                                ->label(__('afea-faq::faq.order'))
                                ->numeric()
                                ->default(0)
                                ->required(),

                            Toggle::make('is_active')
                                ->label(__('afea-faq::faq.is_active'))
                                ->default(true),
                        ])
                        ->collapsible(),
                ])->columnSpan(['sm' => 12, 'md' => 4]),
            ])->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('order')
            ->defaultSort('order')
            ->columns([
                TextColumn::make('order')
                    ->label(__('afea-faq::faq.order'))
                    ->alignCenter()
                    ->sortable(),

                TextColumn::make('question')
                    ->label(__('afea-faq::faq.question'))
                    ->searchable()
                    ->limit(60),

                TextColumn::make('category.name')
                    ->label(__('afea-faq::faq.category'))
                    ->badge()
                    ->color('gray')
                    ->sortable()
                    ->toggleable(),

                IconColumn::make('is_active')
                    ->label(__('afea-faq::faq.is_active'))
                    ->boolean()
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('faq_category_id')
                    ->label(__('afea-faq::faq.category'))
                    ->relationship('category', 'name')
                    ->native(false),

                TernaryFilter::make('is_active')
                    ->label(__('afea-faq::faq.is_active'))
                    ->native(false),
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
            'index' => ListFaqs::route('/'),
            'create' => CreateFaq::route('/create'),
            'edit' => EditFaq::route('/{record}/edit'),
        ];
    }
}
