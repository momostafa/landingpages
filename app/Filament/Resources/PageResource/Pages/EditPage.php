<?php

namespace App\Filament\Resources\PageResource\Pages;

use App\Filament\Resources\PageResource;
use App\Filament\Resources\PageResource\Pages\Concerns\HasPreviewModal;
use App\Filament\Resources\PageResource\Pages\Concerns\ResolvesMentionPath;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Notification;
use Livewire\Attributes\On;
use Livewire\Component as LivewireComponent;
use Pboivin\FilamentPeek\Pages\Actions\PreviewAction;
use Z3d0X\FilamentFabricator\Facades\FilamentFabricator;
use Z3d0X\FilamentFabricator\Models\Contracts\Page as PageContract;

class EditPage extends EditRecord
{
    use HasPreviewModal;
    use ResolvesMentionPath;

    protected static string $resource = PageResource::class;

    public static bool $formActionsAreSticky = true;

    public function mount(string|int $record): void
    {
        // Call the parent mount first so Filament can initialize the record
        parent::mount($record);

        // Note: CopilotContext logic removed as we are moving to
        // a Registry-based discovery model via Spotlight.
    }

    public static function getResource(): string
    {
        return config('filament-fabricator.page-resource') ?? static::$resource;
    }

    protected function getActions(): array
    {
        return [
            PreviewAction::make(),

            ViewAction::make()
                ->visible(config('filament-fabricator.enable-view-page')),

            DeleteAction::make(),

            Action::make('visit')
                ->label(__('filament-fabricator::page-resource.actions.visit'))
                ->url(function () {
                    /** @var PageContract $page */
                    $page = $this->getRecord();

                    return FilamentFabricator::getPageUrlFromId($page->id);
                })
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->openUrlInNewTab()
                ->color('success')
                ->visible(config('filament-fabricator.routing.enabled')),

            Action::make('save')
                ->action('save')
                ->label(__('filament-fabricator::page-resource.actions.save')),
        ];
    }

    //     $this->dispatch('copilot-apply-direct-insert', [
    //     // Map the nested keys to the expected variables for the EditPage listener
    //     'blockId'   => $meta['block_id'] ?? null,
    //     'blockType' => $meta['block_type'] ?? null,
    //     'fieldName' => $meta['field_name'] ?? null,
    //     'content'   => $mention['content'],
    // ]);

    // protected function mutateFormDataBeforeSave(array $data): array
    // {

    //     $state = LivewireComponent::all();
    //     $dotPath = array_keys(Arr::dot($state));
    //     dd($state,$dotPath);

    //     /*
    //     array:189 [▼ // app/Filament/Resources/PageResource/Pages/EditPage.php:85
    //     0 => "data.id"
    //     1 => "data.user_id"
    //     2 => "data.title"
    //     3 => "data.slug"
    //     4 => "data.layout"
    //     5 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.image.e767c661-2d6a-4a30-b56b-83e31d8438eb"
    //     6 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.skills.31c5be82-9ce5-4da8-8829-4f9131d92be3.skill"
    //     7 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.skills.31c5be82-9ce5-4da8-8829-4f9131d92be3.proficiency"
    //     8 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.skills.54e2e0bc-ab0d-47f4-b6fd-32692aa94fcd.skill"
    //     9 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.skills.54e2e0bc-ab0d-47f4-b6fd-32692aa94fcd.proficiency"
    //     10 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.skills.ca0a9738-178a-436d-88a5-227c9aab74f5.skill"
    //     11 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.skills.ca0a9738-178a-436d-88a5-227c9aab74f5.proficiency"
    //     12 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.skills.36b7d911-8b23-4ffa-a6ee-ef48f0640978.skill"
    //     13 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.skills.36b7d911-8b23-4ffa-a6ee-ef48f0640978.proficiency"
    //     14 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.skills.57eeb2cb-180d-4ca8-9aaf-a91a7b05cb38.skill"
    //     15 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.skills.57eeb2cb-180d-4ca8-9aaf-a91a7b05cb38.proficiency"
    //     16 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.skills.4ece877d-374d-455e-adde-e73fdddc82b6.skill"
    //     17 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.skills.4ece877d-374d-455e-adde-e73fdddc82b6.proficiency"
    //     18 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.skills.919fc341-e59c-4200-85b9-4507437ea04f.skill"
    //     19 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.skills.919fc341-e59c-4200-85b9-4507437ea04f.proficiency"
    //     20 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.skills.7b52a728-953b-49b1-b41b-52278386430f.skill"
    //     21 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.skills.7b52a728-953b-49b1-b41b-52278386430f.proficiency"
    //     22 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.heading"
    //     23 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.contacts.0.type"
    //     24 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.contacts.0.value"
    //     25 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.contacts.1.type"
    //     26 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.contacts.1.value"
    //     27 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.contacts.2.type"
    //     28 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.contacts.2.value"
    //     29 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.contacts.3.type"
    //     30 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.contacts.3.value"
    //     31 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.contacts.4.type"
    //     32 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.contacts.4.value"
    //     33 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.counters.0.label"
    //     34 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.counters.0.number"
    //     35 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.counters.1.label"
    //     36 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.counters.1.number"
    //     37 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.counters.2.label"
    //     38 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.counters.2.number"
    //     39 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.counters.3.label"
    //     40 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.counters.3.number"
    //     41 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.heading2"
    //     42 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.is_active"
    //     43 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.description"
    //     44 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.description2"
    //     45 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.data.about.section_name"
    //     46 => "data.blocks.3708c88a-8f01-400d-b47c-afefade0072b.type"
    //     */

    //     // $state = LivewireComponent::all();
    //     // $blocks = $state['data']['blocks'];
    //     // //$testField = $state['data']['blocks']['60a7d453-44b3-487f-811e-52d28303a24f']['data']['about']['description2'];

    //     // dd($state,$blocks);

    //     /*
    //     "I believe great interfaces are invisible — they get out of the user's way. My work is fast, accessible and built to last. When I'm not coding, you'll find me hi ▶" // app/Filament/Resources/PageResource/Pages/EditPage.php:86
    //     array:4 [▼ // app/Filament/Resources/PageResource/Pages/EditPage.php:86
    //     "60a7d453-44b3-487f-811e-52d28303a24f" => array:2 [▼
    //         "data" => array:1 [▼
    //         "about" => array:10 [▼
    //             "image" => array:1 [▶]
    //             "skills" => array:8 [▶]
    //             "heading" => "A bit about"
    //             "contacts" => array:5 [▶]
    //             "counters" => array:4 [▶]
    //             "heading2" => "who I am"
    //             "is_active" => true
    //             "description" => "Elliott, an experienced freelancer with 5 years of experience in website and app development based in Paris, has had the pleasure of collaborating with startups ▶"
    //             "description2" => "I believe great interfaces are invisible — they get out of the user's way. My work is fast, accessible and built to last. When I'm not coding, you'll find me hi ▶"
    //             "section_name" => "About Me"
    //         ]
    //         ]
    //         "type" => "folio.about"
    //     ]
    //     "133c524b-0395-4bc4-ae02-bac5c72dee90" => array:2 [▶]
    //     "61d1b0df-c1fd-47b3-83e3-f910ed226d20" => array:2 [▶]
    //     "591e28be-2e78-4b53-b618-69023c949ed2" => array:2 [▶]
    //     ]
    //     */

    //     return $data;
    // }

    // /**
    //  * Inspect and extract value from an active Livewire component state
    //  * using dot notation (e.g., 'data.blocks.0.data.content').
    //  */
    // public static function resolvePath(LivewireComponent $livewire): mixed
    // {
    //     // Get the full component public state array
    //     $state = $livewire->all();
    //     $dotPath = array_keys(Arr::dot($state));
    //     dd($state,$dotPath);

    //     // Use Laravel's Arr helper to dig into nested arrays safely
    //     //return Arr::get($state, $dotPath);
    // }

    /**
     * Handles the "Apply Change" event from the Copilot Chat component.
     * for InsertToChatAction
     * The #[On] attribute automatically registers this as a listener.
     */
    #[On('copilot-apply-direct-insert')]
    public function handleDirectInsertUpdate(array $payload)
    {
        // Extract variables from the payload
        $blockId = $payload['blockId'] ?? null;
        $blockType = $payload['blockType'] ?? null;
        $fieldName = $payload['fieldName'] ?? null;
        $content = $payload['content'] ?? null;

        if (! $blockId || ! $blockType || ! $fieldName) {
            \Log::error('Direct Insert failed: Missing required keys in payload.', ['payload' => $payload]);

            return;
        }

        // dd($payload);
        // 1. Check if the block exists in our current form data
        if (isset($this->data['blocks'][$blockId])) {

            // 2. Update the nested value surgically:
            // blocks -> [UUID] -> data -> [type] -> [field]
            $this->data['blocks'][$blockId]['data'][$blockType][$fieldName] = $content;

            // 3. Force Livewire to recognize the change in the array.
            // Maybe we should use? data_set($this->data, $path, $content);
            // instead of $this->data = $this->data need to validate
            $this->data = $this->data;

            $this->save();

        } else {
            \Log::error("Direct Insert failed: Block ID {$blockId} not found in form state.");
        }
    }

    /**
     * Listens for the success event from CopilotChat and refreshes
     * the current record state in the UI.
     * for applyMentionUpdate "Spotlight Mention"
     */
    #[On('copilot-update-success')]
    public function refreshRecord()
    {

        $this->fillForm();

        \Filament\Notifications\Notification::make()
            ->title('Content Updated and Saved')
            ->success()
            ->send();
    }

    // protected function mutateFormDataBeforeSave(array $data): array
    // {

    //     // Replace these with actual values from your Sample Fabricator Blocks (Sample 2)
    //         $blockType = 'folio.about';
    //         $fieldName = 'skills';

    //         $record = $this->getRecord();
    //         if (!$record || !isset($record->blocks)) {
    //             dd("Record or blocks not found.");
    //         }

    //         $blocks = $record->blocks; // This is the array from your Sample 2
    //         $foundPath = null;

    //         foreach ($blocks as $index => $block) {
    //             // Check if this block matches the type we are looking for
    //             if (($block['type'] ?? '') === $blockType) {
    //                 // Construct the path: blocks.[index].data.[block_type].[field_name]
    //                 $foundPath = "blocks.{$index}.data.{$blockType}.{$fieldName}";
    //                 break;
    //             }
    //         }

    //         /* blocks.0.data.folio.about.skills
    //         * $skills = $data['blocks'][0]['data']['folio']['about']['skills'];
    //         * Errors
    //         *    ErrorException
    //         *    app/Filament/Resources/PageResource/Pages/EditPage.php:99
    //         *   Undefined array key "folio"
    //         */

    //         /* blocks.0.data.about.skills
    //         * $skills = $data['blocks'][0]['data']['about']['skills'];
    //         * Success! Returns Skills Array Same Array as in 'Full Record Data' => $record->blocks
    //         */
    //         $skills = $data['blocks'][0]['data']['about']['skills']; // The Winner!
    //     dd([
    //         'Target Block' => $blockType,
    //         'Target Field' => $fieldName,
    //         'Resolved Path' => $foundPath,
    //         'Full Record Data' => $record->blocks, // To see the structure
    //         'Validate foundPath' => $skills // should return Skills array
    //     ]);

    //     return $data;

    // }

    /**
     * TEST ONLY: Verify if we can dynamically resolve the state path
     * for a specific block and field without manual looping in the UI.
     */
    // public function testResolvePath(): void
    // {
    //         // Replace these with actual values from your Sample Fabricator Blocks (Sample 2)
    //         $blockType = 'folio.about';
    //         $fieldName = 'skills';

    //         $record = $this->getRecord();
    //         if (!$record || !isset($record->blocks)) {
    //             dd("Record or blocks not found.");
    //         }

    //         $blocks = $record->blocks; // This is the array from your Sample 2
    //         $foundPath = null;

    //         foreach ($blocks as $index => $block) {
    //             // Check if this block matches the type we are looking for
    //             if (($block['type'] ?? '') === $blockType) {
    //                 // Construct the path: blocks.[index].data.[block_type].[field_name]
    //                 $foundPath = "blocks.{$index}.data.{$blockType}.{$fieldName}";
    //                 break;
    //             }
    //         }

    //     dd([
    //         'Target Block' => $blockType,
    //         'Target Field' => $fieldName,
    //         'Resolved Path' => $foundPath,
    //         'Full Record Data' => $record->blocks // To see the structure
    //     ]);
    // }

    // use Illuminate\Support\Facades\DB;
    // use Throwable; // For robust error handling

    /**
     * Updates a specific nested value within the 'prompt_blocks' JSON array
     * column using MySQL's native JSON_SET function.
     *
     * @param  int  $recordId  The ID of the record to update (e.g., 30).
     * @param  string  $path  The JSON path to the nested field (e.g., "prompt_blocks.0.data.tone").
     * @param  string  $content  The new value to set (e.g., "Professional").
     * @return bool True on success, false otherwise.
     */
    // public static function handleCopilotApply(int $recordId, string $path, string $content): bool
    // {
    //     // 1. Adapt the simple path format (e.g., "prompt_blocks.0.data.tone")
    //     // into the standard MySQL JSON path format (e.g., "$.0.data.tone").
    //     // We replace the leading column name with '$.' to start traversal at the root of that column.
    //     $mysqlJsonPath = str_replace('prompt_blocks.', '$.', $path);

    //     try {
    //         // 2. Execute the raw JSON_SET update query.
    //         // We use 'prompt_blocks' as the target column for JSON_SET to operate on.
    //         $affected = DB::table('agent_prompts')
    //             ->where('id', $recordId)
    //             // JSON_SET takes the column, the path, and the new value.
    //             ->update([
    //                 'prompt_blocks' => DB::raw("JSON_SET(prompt_blocks, '{$mysqlJsonPath}', ?)", [$content])
    //             ]);

    //         // 3. Check if the update was successful (affected rows > 0)
    //         return $affected > 0;

    //     } catch (Throwable $e) {
    //         // Log the error for debugging purposes
    //         \Log::error("JSON Update Failed for Record ID {$recordId} at path '{$path}': " . $e->getMessage());
    //         return false; // Return failure if any exception occurs
    //     }
    // }

    // --- EXAMPLE USAGE (Testing the function) ---
    /*
    $recordId = 30;
    $pathStringFromUI = "prompt_blocks.0.data.tone"; // The string you generated
    $newContent = "Hi, I am Elliot a frontend designer with 5 years experience...";

    if (self::handleCopilotApply($recordId, $pathStringFromUI, $newContent)) {
        dd("Successfully updated record {$recordId} using JSON_SET.");
    } else {
        dd("Failed to update record {$recordId}. Check logs for details.");
    }
    */

    /**
     * Listen for the 'Apply' event from the Copilot Chat drawer.
     * This updates the form state directly using the dot-notation path.
     */
    // #[On('copilot-apply-content')]
    // public function handleCopilotApply(string $path, string $content): void
    // {
    //     // 1. Update the internal data array using Laravel's data_set helper
    //     // This handles nested keys like 'blocks.0.data.description' perfectly.
    //     data_set($this->data, $path, $content);

    //     // 2. Tell Filament to refresh the form state and UI
    //     $this->form->fill($this->data);

    //     // 3. Notify the user
    //     Notification::make()
    //         ->title('Content Applied')
    //         ->success()
    //         ->send();
    // }
}
