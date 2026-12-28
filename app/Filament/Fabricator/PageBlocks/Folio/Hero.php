<?php

namespace App\Filament\Fabricator\PageBlocks\Folio;

use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Z3d0X\FilamentFabricator\PageBlocks\PageBlock;

class Hero extends PageBlock
{
    public static function getBlockSchema(): Block
    {
        return Block::make('folio.hero')
            ->visible(fn (Get $get) => $get('../layout') == 'folio')
            ->icon('heroicon-o-user')
            ->schema([
                Group::make()
                    ->schema([
                        Toggle::make('hero.is_active')
                            ->label('Show Hero Section')
                            ->reactive()
                            ->default(true)
                            ->helperText('Show or hide the Hero section on the landing Page.'),
                    ]),
                Section::make(__('Hero Section'))
                    ->description(__('This section is used to display your Hero section.'))
                    ->collapsible()
                    ->collapsed(true)
                    ->visible(fn (Get $get) => (bool) ($get('hero.is_active') ?? true))
                    ->icon('heroicon-o-photo')
                    ->schema([
                        Group::make()
                            ->schema([
                                Section::make(__('Hero Section Details'))
                                    ->icon('heroicon-o-bars-3-bottom-left')
                                    ->collapsed(false)
                                    ->schema([
                                        TextInput::make('hero.section_name')
                                            ->label(__('Hero Section Name'))
                                            ->prefixIcon('heroicon-o-bars-3-bottom-left')
                                            ->default('Available for work')
                                            ->placeholder(__('Available for work'))
                                            ->maxLength(140),
                                        TextInput::make('hero.heading')
                                            ->label('Heading 1')
                                            ->default('Hi, ')
                                            ->prefixIcon('heroicon-o-bars-3-bottom-left')
                                            ->placeholder(__('Hi, '))
                                            ->maxLength(160),
                                        TextInput::make('hero.heading2')
                                            ->label('Heading 2')
                                            ->default("I'm Eliott")
                                            ->prefixIcon('heroicon-o-bars-3-bottom-left')
                                            ->placeholder(__("I'm Eliott"))
                                            ->maxLength(160),
                                        Textarea::make('hero.description')
                                            ->label('Description')
                                            ->default('Freelance UI/UX Designer & Frontend Developer. I design and build digital products that people love to use — fast, clean, and accessible')
                                            ->placeholder(__('Enter Description e.g. Freelance UI/UX Designer & Frontend Developer...'))
                                            ->maxLength(160)
                                            ->columnSpanFull(),
                                        TextInput::make('hero.view_my_work')
                                            ->label('View my work')
                                            ->default('View my work')
                                            ->prefixIcon('heroicon-o-bars-3-bottom-left')
                                            ->placeholder(__('View my work'))
                                            ->maxLength(160),
                                        TextInput::make('hero.view_my_work_url')
                                            ->label('View my work URL')
                                            ->default('#portfolio')
                                            // ->url()
                                            ->prefixIcon('heroicon-o-bars-3-bottom-left')
                                            ->placeholder(__('View my work'))
                                            ->maxLength(160),
                                        TextInput::make('hero.get_in_touch')
                                            ->label('Get in touch')
                                            ->default('Get in touch')
                                            ->prefixIcon('heroicon-o-bars-3-bottom-left')
                                            ->placeholder(__('Get in touch'))
                                            ->maxLength(160),
                                        TextInput::make('hero.get_in_touch_url')
                                            ->label('Get in touch URL')
                                            ->default('#contact')
                                            // ->url()
                                            ->prefixIcon('heroicon-o-bars-3-bottom-left')
                                            ->placeholder(__('Get in touch'))
                                            ->maxLength(160),
                                        TextInput::make('hero.projects_done')
                                            ->label('Projects Done')
                                            ->default('34+')
                                            ->prefixIcon('heroicon-o-bars-3-bottom-left')
                                            ->placeholder(__('34+'))
                                            ->maxLength(50),
                                        TextInput::make('hero.happy_clients')
                                            ->label('Happy Clients')
                                            ->default('21+')
                                            ->prefixIcon('heroicon-o-bars-3-bottom-left')
                                            ->placeholder(__('21+'))
                                            ->maxLength(50),
                                        TextInput::make('hero.experience')
                                            ->label('Experience')
                                            ->default('5y+')
                                            ->prefixIcon('heroicon-o-bars-3-bottom-left')
                                            ->placeholder(__('5y+'))
                                            ->maxLength(50),
                                    ])->columns(3),

                                Section::make(__('Hero Image'))
                                    ->description(__('Image for your Hero Section.'))
                                    ->icon('heroicon-o-sparkles')
                                    ->collapsed(true)
                                    ->columns(3)
                                    ->schema([
                                        FileUpload::make('hero.image')
                                            ->label('Hero Image')
                                            ->default('templates/folio/assets/images/hero/profile.jpeg')
                                            ->directory('media/templates/folio/hero')
                                            ->maxSize(10000)
                                            ->image()
                                            ->visibility('public')
                                            ->columnSpan(2)
                                            ->imageEditor()
                                            ->helperText(__('Image for your Hero Section.')),

                                        TextInput::make('hero.image_badge')
                                            ->label('Image Badge')
                                            ->default('Open to projects')
                                            ->prefixIcon('heroicon-o-bars-3-bottom-left')
                                            ->placeholder(__('Open to projects'))
                                            ->maxLength(50),
                                    ]),

                            ]),
                    ]),

            ]);
    }

    public static function mutateData(array $data): array
    {
        return $data;
    }
}
