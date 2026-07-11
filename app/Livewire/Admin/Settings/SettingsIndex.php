<?php

namespace App\Livewire\Admin\Settings;

use App\Models\WebsiteSetting;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Pengaturan Website')]
class SettingsIndex extends Component
{
    public int $settingId = 0;

    public string $about = '';
    public string $vision = '';
    public string $mission = '';
    public string $brand_values = '';
    public string $roastery_story = '';
    public string $business_strengths = '';

    public string $address = '';
    public string $whatsapp_number = '';
    public string $email = '';
    public string $operational_hours = '';

    public ?string $instagram_url = null;
    public ?string $facebook_url = null;
    public ?string $tiktok_url = null;
    public ?string $maps_url = null;

    public function mount(): void
    {
        $setting = WebsiteSetting::current();

        $this->settingId = $setting->id;

        $this->about = $setting->about;
        $this->vision = $setting->vision;
        $this->mission = $setting->mission;
        $this->brand_values = $setting->brand_values;
        $this->roastery_story = $setting->roastery_story;
        $this->business_strengths = $setting->business_strengths;

        $this->address = $setting->address;
        $this->whatsapp_number = $setting->whatsapp_number;
        $this->email = $setting->email;
        $this->operational_hours = $setting->operational_hours;

        $this->instagram_url = $setting->instagram_url;
        $this->facebook_url = $setting->facebook_url;
        $this->tiktok_url = $setting->tiktok_url;
        $this->maps_url = $setting->maps_url;
    }

    public function save(): void
    {
        $validated = $this->validate(
            [
                'about' => ['required', 'string', 'min:20'],
                'vision' => ['required', 'string', 'min:10'],
                'mission' => ['required', 'string', 'min:10'],
                'brand_values' => ['required', 'string', 'min:5'],
                'roastery_story' => ['required', 'string', 'min:20'],
                'business_strengths' => ['required', 'string', 'min:10'],

                'address' => ['required', 'string', 'min:10'],
                'whatsapp_number' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
                'email' => ['required', 'email', 'max:150'],
                'operational_hours' => ['required', 'string', 'min:5'],

                'instagram_url' => ['nullable', 'url', 'max:255'],
                'facebook_url' => ['nullable', 'url', 'max:255'],
                'tiktok_url' => ['nullable', 'url', 'max:255'],
                'maps_url' => ['nullable', 'url', 'max:255'],
            ],
            [
                'about.required' => 'Tentang KOLE wajib diisi.',
                'vision.required' => 'Visi wajib diisi.',
                'mission.required' => 'Misi wajib diisi.',
                'brand_values.required' => 'Nilai brand wajib diisi.',
                'roastery_story.required' => 'Cerita roastery wajib diisi.',
                'business_strengths.required' => 'Keunggulan bisnis wajib diisi.',
                'address.required' => 'Alamat wajib diisi.',
                'whatsapp_number.required' => 'Nomor WhatsApp wajib diisi.',
                'whatsapp_number.regex' => 'Nomor WhatsApp hanya boleh berisi angka, spasi, +, -, dan tanda kurung.',
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'operational_hours.required' => 'Jam operasional wajib diisi.',
                'instagram_url.url' => 'URL Instagram tidak valid.',
                'facebook_url.url' => 'URL Facebook tidak valid.',
                'tiktok_url.url' => 'URL TikTok tidak valid.',
                'maps_url.url' => 'URL Google Maps tidak valid.',
            ]
        );

        $validated['updated_by'] = Auth::id();

        WebsiteSetting::findOrFail($this->settingId)->update($validated);

        session()->flash('success', 'Pengaturan website berhasil diperbarui.');
    }

    public function render()
    {
        return view('livewire.admin.settings.settings-index', [
            'title' => 'Pengaturan Website',
        ]);
    }
}