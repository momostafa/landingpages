# LandingPages

Dynamic landing page builder with Filament Fabricator - SaaS-ready starter kit

[![Laravel](https://img.shields.io/badge/Laravel-12.x-red.svg)](https://laravel.com)
[![Filament](https://img.shields.io/badge/Filament-4.x-orange.svg)](https://filamentphp.com)
[![License](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)

## LandingPages Visual Showcase

A curated visual overview of the LandingPages project. The repository includes full-page screenshots, focused section crops, and a hero composition for easy previewing.

<p align="center">
  <img src="showcase/landingpages-hero-art-1.png" alt="LandingPages Hero Art" width="100%"/>
</p>

## Base Templates

<p align="center">
  <img src="showcase/landingpages-hero-art-2.png" alt="LandingPages Base Templates" width="100%"/>
</p>

## Featured screens

<table style="border: none;">
  <tr style="border: none;">
    <td align="center" style="padding: 0;"><b>Play Template (Light)</b></td>
    <td align="center" style="padding: 0;"><b>Play Template (Dark)</b></td>
  </tr>
  <tr style="border: none;">
    <td><img src="showcase/play-light-hero.png" alt="Play Light" width="100%"/></td>
    <td><img src="showcase/play-dark-footer.png" alt="Play Dark" width="100%"/></td>
  </tr>
</table>

<table style="border: none;">
  <tr style="border: none;">
    <td align="center" style="padding: 0;"><b>Folio Template (Light)</b></td>
    <td align="center" style="padding: 0;"><b>Folio Template (Dark)</b></td>
  </tr>
  <tr style="border: none;">
    <td><img src="showcase/folio-light-hero.png" alt="Folio Light" width="100%"/></td>
    <td><img src="showcase/folio-dark-projects.png" alt="Folio Dark" width="100%"/></td>
  </tr>
</table>

<table style="border: none;">
  <tr style="border: none;">
    <td align="center" style="padding: 0;"><b>Page Editor (Overview)</b></td>
    <td align="center" style="padding: 0;"><b>Page Editor (Sections)</b></td>
  </tr>
  <tr style="border: none;">
    <td><img src="showcase/Edit-Page-editor-overview.png" alt="Editor Overview" width="100%"/></td>
    <td><img src="showcase/Edit-Page-editor-sections.png" alt="Editor Sections" width="100%"/></td>
  </tr>
</table>

<table style="border: none;">
  <tr style="border: none;">
    <td align="center" style="padding: 0;"><b>Page Editor (Ai Content Generation)</b></td>
    <td align="center" style="padding: 0;"><b>Prompt Editor (Prompt Builder)</b></td>
  </tr>
  <tr style="border: none;">
    <td><img src="showcase/ai-content-generation.png" alt="Page Editor (Ai Content Generation)" width="100%"/></td>
    <td><img src="showcase/prompt-builder.png" alt="Prompt Editor (Prompt Builder)" width="100%"/></td>
  </tr>
</table>

<p align="center">
  <img src="showcase/InsertToChatSmall.gif" alt="LandingPages AI Workflows Preview" width="100%" />
</p>

[▶️ Watch the full 2:50 walkthrough on YouTube](https://www.youtube.com/watch?v=v6Pf60E1vLw)

## 🆕 New Features

### [![GitHub Release](https://img.shields.io/github/v/release/momostafa/landingpages)](https://github.com/momostafa/landingpages/releases/latest)

- **AI Content Generation**: Advanced AI integration allowing users to generate, preview, and apply multiple content variants directly within the builder.
- **Prompt Builder**: A dynamic workspace for composing reusable prompt templates with TipTap JSON-based rich text formatting and string interpolation.
- **Mention System**: Users can reference specific fields/blocks (e.g., `Folio.about.description`) via `@` mentions, which are resolved into context for the LLM and rendered as clickable source badges in the chat history.
- **Insert To Chat**: A conversational interface allowing users to "inject" specific block content into a chat session for iterative refinement with surgical database updates.

## ⚠️ Important Notes

### Filament Fabricator Dependency

**WARNING**: This project uses a customized version of Filament Fabricator with extended Page model functionality. To prevent breaking changes:

- **Do NOT update Filament Fabricator** via composer unless you've tested the new version thoroughly
- The Page model (`app/Models/Page.php`) has been extended with:
  - `user_id` field for multi-user/SaaS support
  - Custom methods for block management
- Future roadmap includes forking Filament Fabricator to maintain compatibility

### Multi-User Architecture

The Page model includes a `user_id` field, making the application SaaS-ready from day one. This allows:

- Each user to manage their own pages
- Future multi-tenancy support
- User-specific page permissions

### Integrations & Dependencies

This project integrates with private forks for core functionality:

- **CopilotChat Integration**: Uses `momostafa/filament-copilot-dev`
- **Spotlight Integration**: Uses `momostafa/filament-spotlight`

### AI Generation Architecture (Important Distinction)

It is critical to note that there are two separate AI generation workflows in this system. While both use the **Prompt Builder** as the common source for templates, their execution models are distinct:

1. **AI Content Generation (`class ContentAction extends Action`)**: 
   - **Purpose**: Direct execution.
   - **Behavior**: Designed for one-shot generation where the user selects a variant and applies it directly to a page block.

2. **CopilotChat Integration (`class InsertToChatAction extends Action`)**:
   - **Purpose**: Conversational & Resumable.
   - **Behavior**: Designed for multi-turn dialogue where content is "injected" into a chat session for iterative refinement, with the ability to resume conversations and update the database via the chat interface.

## ✨ Features

- **SaaS-Ready Starter Kit** - Built with multi-user architecture from day one
- **Dynamic Building Blocks** - Mix and match Tailwind components to create unique pages
- **Lightning Fast Setup** - Get your first landing page live in under 1 hour
- **Pre-Loaded Templates** - Start with Play or Folio, customize or build from scratch
- **Visual Page Builder** - Built with Filament Fabricator for intuitive drag-and-drop page creation
- **Filament Admin Panel** - Full admin interface for managing pages and content
- **Responsive Design** - All templates are fully responsive and mobile-friendly
- **Dark Mode Support** - Built-in dark mode switching
- **RTL Support** - Play template supports Right-to-Left languages with Arabic sample content
- **Multi-Language Support** - Built-in language switcher and translation support for page blocks
- **Email Management** - Dedicated Filament Resource to view contact form submissions
- **Livewire Integration** - Fast, reactive UI components
- **Tailwind CSS 4** - Utility-first CSS framework for rapid styling
- **SQLite by Default** - Quick setup with included demo database
- **AI Content Generation**: Generate high-quality content variants using LLMs. Select your favorite variant and apply it instantly to the page block without losing other field data (e.g., images, headings).

## 🤖 AI Content Generation Interaction Modules

The system provides two distinct ways to interact with AI, depending on your workflow needs:

### 1. Direct Content Generation (One-Shot)

**Best for:** Quick, targeted improvements to specific text fields.
**Workflow**: You trigger a generation for a specific field, preview multiple high-quality variants side-by-side, and click "Apply" to instantly update the block.
**Experience**: High speed, low friction. Ideal for "filling in the blanks" or refining existing copy.

### 2. CopilotChat (Conversational & Resumable)

**Best for:** Complex tasks, deep rewriting, or iterative content development.
**Workflow**: You "inject" a block of content into a persistent chat session. You can then have a multi-turn conversation with the AI to refine, expand, or change the tone of that content.
**Experience**: Conversational and context-aware. Once the content is perfected in chat, the final version is synced back to your page.

## 🛠️ Integrating AI Workflows

You can easily attach either AI workflow to any form component using the `hintAction` method.

### Option A: Direct Content Generation

Use this when you want to trigger the variant generation and selection modal directly from a field.

```php
Textarea::make('about.description')
    ->label('Description 1')
    ->default("I'm Eliott, a freelance designer and frontend developer based in Paris...")
    ->rows(4)
    ->hintAction(
        ContentAction::make('ai_content')
            ->blockType('folio.about')      // Matches the "type" key in your JSON blocks
            ->fieldPath('about.description') // The nested key inside the "data" object
    )
    ->live()
    ->columnSpanFull(),
```

**How it works**: Clicking the icon opens a modal that generates variants based on your Prompt Builder templates. Selecting a variant updates the field immediately.

### Option B: CopilotChat Integration

Use this when you want to open a conversational chat where the content of this specific field is the starting point for the AI's work.

```php
Textarea::make('about.description2')
    ->label('Description 2')
    ->default("I believe great interfaces are invisible — they get out of the user's way. My work is fast, accessible and built to last. When I'm not coding, you'll find me hiking or hunting for a good espresso.")
    ->live()
    ->hintAction(function () {
        try {
            return InsertToChatAction::make('insert-to-chat');
        } catch (\Exception $e) {
            return null;
        }
    })
    ->rows(4)
    ->columnSpanFull()
    ->required(),
```

**How it works**: Clicking the icon opens the CopilotChat interface. The content of this field is injected into the chat, allowing you to "talk" to the AI to refine it. Once satisfied, the chat session can sync the final result back to the page.

### Key Parameters

- **`blockType`** (Direct Only): Must match the `type` value of the block in your JSON structure (e.g., `folio.about`).
- **`fieldPath`** (Direct Only): The specific key inside the block's `data` object where the AI content should be saved (e.g., `about.description`).
- **`live()`**: Recommended for both options so that the UI updates immediately once the AI content is accepted or synced.

## 📦 Templates

### Play Template

Modern multi-purpose landing page template based on [Play Tailwind](https://tailgrids.com/free-templates/play-tailwind/) (MIT License). Includes hero, services, pricing, team, and testimonial sections.

**Additional Features:**

- RTL support for Right-to-Left languages
- Multi-language support with built-in language switcher
- Arabic sample content included

### Folio Template

Portfolio template with clean, modern design perfect for personal or business portfolios.
Based on [Folio by Laurent Begey. Distributed by ThemeWagon](https://themewagon.github.io/folio-html/)

## 🚀 Quick Start

### 1. Clone the Repository

```bash
git clone https://github.com/momostafa/landingpages.git
cd landingpages
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Environment Setup

```bash
cp .env.example .env
php artisan key:generate
```

### 4. AI SDK Configuration (Required)

Before running migrations, you must publish the Laravel AI SDK configuration and migration files:

```bash
php artisan vendor:publish --provider="Laravel\Ai\AiServiceProvider"
```

### 5. Database Setup

The project uses SQLite by default. Create the database file:

```bash
touch database/database.sqlite
php artisan migrate
```

**Note**: A MySQL database dump is available in `database/landing_pages.sql` if you prefer to use MySQL instead of SQLite. To use MySQL, update your `.env` file with your MySQL credentials and import the SQL file.

### 6. Build Assets

```bash
npm run build
```

### 7. Start Development Server

```bash
php artisan serve
```

Visit `http://localhost:8000/admin` to access the admin panel.

## 🛠️ Usage

### Accessing the Admin Panel

1. Visit `http://localhost:8000/admin`
2. Register a new account or login with admin@admin.com / admin123
3. Navigate to **Pages** in the Filament admin panel.
4. Create a new page and select a template (Play or Folio).
5. Add page blocks using the visual builder.
6. Configure each block with your content.

### Creating Pages

1. **Choose a Layout**: Select from available layouts (Play or Folio).
2. **Add Blocks**: Drag and drop page blocks to build your page.
3. **Configure Content**: Fill in the content for each block (text, images, links, etc.).
4. **Preview**: Use the preview functionality to see your changes.
5. **Publish**: Make your page live when ready.

### Previewing Pages

While creating a page, you can preview it by:

- Enabling the inline side preview (Mobile View Only).
- Clicking the preview button on the top right; a modal overlay will appear with four view options (Desktop, Tablet, Mobile, Landscape).
- Direct URL: `http://localhost:8000/preview/{slug}`

## 🏗️ Architecture Overview

The project is structured to separate layout definitions from content blocks, allowing for high modularity.

### Layouts

Layouts define the primary structure of a page (e.g., Header, Footer, and Main Content area). These are located in:

`resources/views/components/filament-fabricator/layouts/`

- `play.blade.php`: Structure for the Play template
- `folio.blade.php`: Structure for the Folio template

### Page Blocks

Blocks are individual content sections (e.g., Hero, Pricing, Contact Form). They are organized by template to keep the builder clean:

`app/Filament/Fabricator/PageBlocks/`

- `Play/`: All blocks specific to the Play template
- `Folio/`: All blocks specific to the Folio template

### Frontend Rendering

The backend classes map directly to Blade components in:

`resources/views/components/filament-fabricator/page-blocks/`

- Corresponding blade files for the Page Blocks

## 🌍 Multi-Language Support

### Overview

LandingPages supports multi-language content for page blocks using the `laravel-translatable` and `filament-translatable` packages. The Play template includes RTL support and Arabic sample content by default.

### Adding Translations to Page Blocks

To make a page block translatable, use the `Translations` component from `happenv-com/filament-translatable`:

```php
// app/Filament/Fabricator/PageBlocks/Play/Navbar.php
use Happenv\FilamentTranslatable\Forms\Component\Translations;

class Navbar extends PageBlock
{
    public static function getBlockSchema(): Block
    {
        return Block::make('play.navbar')
            ->label('Navigation Bar')
            ->visible(fn (Get $get) => $get('../layout') == 'play')
            ->icon('heroicon-o-user')
        ->schema([
            Translations::make('translations')
                ->prefixLocaleLabel()
                ->contained(false)
                ->exclude([
                    'navbar.is_active',
                    'navbar.logo_dark',
                    'navbar.logo_light',
                    'navbar.menu_items.title_link',
                    'navbar.menu_items.title_type',
                    'navbar.menu_items.is_active',
                    'navbar.signin_link',
                    'navbar.signup_link'
                ])
                ->schema([
                    Group::make()
                        ->schema([
                            Toggle::make('navbar.is_active')
                                ->default(true)
                                ->reactive()
                                ->label(__('Show Navigation Section'))
                                ->helperText(__('Show or hide the Navigation section on the landing Page.')),
                        ]),

                    // Add other translatable fields here
                    TextInput::make('navbar.heading')
                        ->label(__('Heading'))
                        ->required(),
                ]),
        ]);
    }
}
```

### Known Limitations

- Some minor Arabic text is still hardcoded (planned to be dynamic in future updates)
- RTL support needs more testing and refinement, especially for responsive behavior on mobile
- Language switcher is currently available for Play template only

## 👨‍💻 Developer Guide: Adding Custom Blocks

To add a new custom block to the system, follow these steps:

### 1. Create the Block Class

Create a new class in `app/Filament/Fabricator/PageBlocks/[TemplateName]/`. This class defines the data schema for your block.

### 2. Create the Blade Component

Create the corresponding view file in `resources/views/components/filament-fabricator/page-blocks/[TemplateName]/`.

### 3. Register the Block

Ensure your block is properly registered in the template's block registry.

## ⚙️ Configuration

### Database Configuration

By default, the project uses SQLite. To use MySQL or PostgreSQL, update your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### Filament Admin Configuration

Admin panel configuration is in `app/Providers/Filament/AdminPanelProvider.php`. You can customize:

- Panel theme
- Authentication
- User management
- And more

## 🛠️ Tech Stack

- **Framework**: Laravel 12
- **Admin Panel / UI**: Filament 4 (Custom Actions, Modal Schemas, Grid Layouts)
- **Editor Backend**: TipTap JSON storage with native Filament `RichEditor` and `RichContentRenderer`
- **Text Processing Pipeline**: Laravel Fluent `Str` and `Collection` string processing helpers
- **AI Integration**: Laravel AI SDK for structured content generation

## 📝 Credits

### Packages Used

- [z3d0x/filament-fabricator](https://github.com/z3d0x/filament-fabricator) - Page builder
- [momostafa/filament-copilot-dev](https://github.com/momostafa/filament-copilot-dev) - Filament Copilot fork from [eslam-reda-div/filament-copilot](https://github.com/eslam-reda-div/filament-copilot)
- [momostafa/filament-spotlight](https://github.com/momostafa/filament-spotlight) - Filament Spotlight fork from [pxlrbt/filament-spotlight](https://github.com/pxlrbt/filament-spotlight)
- [wire-elements/spotlight](https://github.com/wire-elements/spotlight) - Spotlight
- [Astrotomic/laravel-translatable](https://github.com/Astrotomic/laravel-translatable) - Laravel translation package
- [happenv-com/filament-translatable](https://github.com/happenv-com/filament-translatable) - Filament translation form component
- [mokhosh/filament-rating](https://github.com/mokhosh/filament-rating) - Rating component
- [guava/filament-icon-picker](https://github.com/guava-labs/filament-icon-picker) - Icon picker
- [codeat3/blade-unicons](https://github.com/codeat3/blade-unicons) - Icon set
- [codeat3/blade-google-material-design-icons](https://github.com/codeat3/blade-google-material-design-icons) - Icon set
- [codeat3/blade-devicons](https://github.com/codeat3/blade-devicons) - Icon set
- [blade-ui-kit/blade-icons](https://github.com/blade-ui-kit/blade-icons) - Icon set
- [blade-ui-kit/blade-heroicons](https://github.com/blade-ui-kit/blade-heroicons) - Icon set

### Templates

- **Play Template** - Based on [Play Tailwind](https://tailgrids.com/free-templates/play-tailwind/) by TailGrids (MIT License)
- **Folio Template** - Based on [Folio by Laurent Begey. Distributed by ThemeWagon](https://themewagon.github.io/folio-html/)

## 🧪 Development

### Running Tests

```bash
composer run test
```

### Code Formatting

```bash
./vendor/bin/pint
```

### Building for Production

```bash
npm run build
php artisan optimize
php artisan config:cache
php artisan route:cache
```

## 🤝 Contributing

Contributions are welcome! Please read [CONTRIBUTING.md](CONTRIBUTING.md) for details on our code of conduct and the process for submitting pull requests.

## 📄 License

This project is open-sourced software licensed under the [MIT license](LICENSE).

## 🆘 Support

For support, please open an issue on GitHub or contact the maintainers.

## 🗺️ Roadmap

### Current Known Issues

- Make all hardcoded text dynamic for full translation support
- Improve RTL mobile responsiveness
- Test and refine RTL behavior across all components
- Extend multi-language support to Folio template

### v1.1

- [ ] Block template export/import
- [ ] Static HTML export command
- [ ] Master template protection

### v2.0

- [ ] Multi-tenancy support
- [ ] Team collaboration
- [ ] Version history for pages
- [ ] A/B testing integration
