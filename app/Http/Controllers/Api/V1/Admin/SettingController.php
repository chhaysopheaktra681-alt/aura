<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SettingController extends ApiController
{
    /**
     * Display all configuration settings.
     */
    public function index(): JsonResponse
    {
        $settings = Setting::all()->mapWithKeys(function (Setting $s) {
            return [$s->key => Setting::get($s->key)];
        });

        return $this->respondWithSuccess($settings);
    }

    /**
     * Update configuration settings.
     */
    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'settings' => ['required', 'array'],
        ]);

        foreach ($validated['settings'] as $key => $value) {
            $type = 'string';
            if (is_bool($value)) {
                $type = 'boolean';
            } elseif (is_int($value)) {
                $type = 'integer';
            } elseif (is_float($value)) {
                $type = 'float';
            } elseif (is_array($value)) {
                $type = 'json';
            }

            Setting::set($key, $value, $type);
        }

        return $this->index();
    }
}

