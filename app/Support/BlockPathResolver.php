<?php

namespace App\Support;

class BlockPathResolver
{
    /**
     * Extracts the Block UUID and Field Name from a Filament state path.
     *
     * Example Input: "data.blocks.d576...-b03aab1835e1.data.about.description2"
     * Result: [
     *    'blockId' => 'd576...-b03aab1835e1',
     *    'blockType' => 'folio.about',
     *    'fieldName' => 'description2'
     * ]
     */
    public static function resolve(string $statePath): array
    {
        // Extract the UUID: The part between 'blocks.' and '.data'
        preg_match('/blocks\.([a-zA-Z0-9\-\.]+)\.data/', $statePath, $matches);
        $blockId = $matches[1] ?? null;

        // Identify the block type (e.g., folio.about)
        // We find the part between '.data.' and the next dot or end of string
        $parts = explode('.data.', $statePath);
        $dataPart = $parts[1] ?? '';
        $blockType = explode('.', $dataPart)[0];

        // Identify the field name (the last segment)
        $pathSegments = explode('.', $statePath);
        $fieldName = end($pathSegments);

        return [
            'blockId' => $blockId,
            'blockType' => $blockType,
            'fieldName' => $fieldName,
        ];
    }
}
