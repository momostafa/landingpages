<?php

namespace App\Services;

use Illuminate\Support\Facades\Session;

class CopilotContext
{
    /**
     * Set the current record ID for the Co-Pilot context.
     */
    public static function setRecordId(?int $id): void
    {
        if ($id) {
            Session::put('copilot_record_id', $id);
        } else {
            Session::forget('copilot_record_id');
        }
    }

    /**
     * Retrieve the current record ID.
     */
    public static function getRecordId(): ?int
    {
        return Session::pull('copilot_record_id') ?: Session::get('copilot_record_id');
    }

    /**
     * Check if we are in a Fabricator context.
     */
    public static function isFabricatorContext(): bool
    {
        // You can also check session or a specific flag here
        return Session::has('copilot_is_fabricator');
    }

    public static function setFabricatorContext(bool $isFabricator): void
    {
        Session::put('copilot_is_fabricator', $isFabricator);
    }
}
