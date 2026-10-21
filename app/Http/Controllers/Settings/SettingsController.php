<?php

declare(strict_types=1);

namespace App\Http\Controllers\Settings;

use App\Contracts\Services\SettingsServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\UpdateSettingsRequest;

class SettingsController extends Controller
{
    public function __construct(protected SettingsServiceInterface $settingsService) {}

    public function index()
    {
        $settings = $this->settingsService->getAll()->keyBy('key');
        return view('settings.index', compact('settings'));
    }

    public function update(UpdateSettingsRequest $request)
    {
        $validated = $request->validated();

        foreach ($validated as $key => $value) {
            $this->settingsService->set($key, $value, gettype($value));
        }

        return redirect()->route('settings.index')
            ->with('success', 'Pengaturan berhasil disimpan');
    }
}