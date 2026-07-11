<?php

namespace App\Models;

use App\Support\WhatsappHelper;
use Illuminate\Database\Eloquent\Model;

class WebsiteSetting extends Model
{
    protected $fillable = [
        'about',
        'vision',
        'mission',
        'brand_values',
        'roastery_story',
        'business_strengths',
        'address',
        'whatsapp_number',
        'email',
        'operational_hours',
        'instagram_url',
        'facebook_url',
        'tiktok_url',
        'maps_url',
        'updated_by',
    ];

    public static function current(): self
    {
        return self::query()->firstOrCreate([], [
            'about' => 'KOLE Coffee Roastery adalah brand coffee roastery yang berfokus pada coffee beans berkualitas.',
            'vision' => 'Menjadi coffee roastery lokal yang dipercaya pelanggan.',
            'mission' => "Menyediakan coffee beans berkualitas.\nMenjaga konsistensi roasting.\nMemberikan pelayanan terbaik.",
            'brand_values' => "Quality\nConsistency\nCraftsmanship",
            'roastery_story' => 'Cerita roastery KOLE Coffee akan diperbarui melalui admin.',
            'business_strengths' => "Fresh roast.\nKualitas konsisten.\nPelayanan responsif.",
            'address' => 'Alamat KOLE Coffee',
            'whatsapp_number' => '6281234567890',
            'email' => 'hello@kolecoffee.com',
            'operational_hours' => "Senin - Jumat: 09.00 - 17.00",
        ]);
    }

    public function lines(string $field): array
    {
        $value = $this->{$field} ?? '';

        return collect(preg_split('/\r\n|\r|\n/', $value))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->all();
    }

    public function normalizedWhatsappNumber(): string
    {
        return WhatsappHelper::normalize($this->whatsapp_number);
    }

    public function whatsappUrl(?string $message = null): string
    {
        return WhatsappHelper::url($message, $this->whatsapp_number);
    }
}