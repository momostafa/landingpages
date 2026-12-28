<?php

namespace App\Filament\Actions;

use App\Support\BlockPathResolver;
use Filament\Actions\Action;
use Filament\Forms\Components\Field;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;
use Livewire\Component as LivewireComponent;

class InsertToChatAction extends Action
{
    protected ?string $fieldPath = null;

    protected function setUp(): void
    {
        parent::setUp();

        $this->label(__('Insert into Chat'));
        $this->icon(Heroicon::OutlinedArrowUpRight);
        $this->color('primary');

        // Standard Filament 4 state injection
        $this->mountUsing(function ($form, $record, $component) {
            // No specific modal filling needed for a direct trigger action.
        });

        $this->action(function (array $arguments, Field $component, LivewireComponent $livewire) {
            // 1. Get the raw statePath from the field component

            $statePath = $component->getStatePath(); // e.g. data.blocks.d576...-b03aab1835e1.data.about.description2

            // dd($statePath);

            // 2. Resolve identifiers using our utility
            $resolution = BlockPathResolver::resolve($statePath);

            if (! $resolution['blockId']) {
                return; // Fallback if path is not a builder block
            }

            // 3. Gather necessary data from the Livewire component and Field
            $content = trim($component->getState());
            $recordId = $livewire->data['id'] ?? null;
            $url = $livewire->getUrl(['record' => $recordId]);

            // 4. Dispatch to Chat Component
            $livewire->dispatch('copilot-mention-insert-to-chat', [
                'id' => Str::uuid()->toString(),
                'label' => "Field: {$resolution['blockType']}.{$resolution['fieldName']}",
                'content' => $content,
                'path' => $statePath,
                'url' => $url,
                'block_id' => $resolution['blockId'],
                'block_type' => $resolution['blockType'],
                'field_name' => $resolution['fieldName'],
                'isDirectInsert' => true,
            ]);

        });
    }
}
