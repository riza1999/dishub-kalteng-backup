<?php

use App\Models\Setting;

if (! function_exists('setting')) {
    function setting($key, $default = null)
    {
        $record = Setting::where('key', $key)->first();
        return $record ? $record->value : $default;
    }
}
