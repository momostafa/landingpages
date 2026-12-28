<?php

namespace App\Filament\Resources\PageResource\Pages\Concerns;

use App\Models\Page;
use Illuminate\Support\Str;

trait ResolvesMentionPath
{
    /**
     * Resolves the dot-notation path for a specific block and field.
     *
     * Example:
     * Input Block Type: 'folio.about'
     * Input Field Name: 'skills'
     * Resulting Path: 'blocks.0.data.about.skills'
     *
     * This handles the Fabricator structure where keys inside the 'data' array
     * are stripped of their prefix (e.g., 'folio.').
     */
    public function resolveMentionPath(int $recordId, string $blockType, string $fieldName): string|int|null
    {
        if ($recordId) {
            $record = Page::findOrFail($recordId);
        } else {
            $record = $this->getRecord();
        }

        if (! $record || ! isset($record->blocks) || ! is_array($record->blocks)) {
            return null;
        }

        foreach ($record->blocks as $index => $block) {
            // Check if this block matches the type from Spotlight (e.g., 'folio.about')
            if (($block['type'] ?? '') === $blockType) {
                // Strip the prefix (e.g., 'folio.') to match the key in the 'data' array
                $strippedBlockType = Str::after($blockType, '.');

                return "blocks.{$index}.data.{$strippedBlockType}.{$fieldName}";
            }
        }

        return null;
    }
}
