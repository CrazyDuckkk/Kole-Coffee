<?php

namespace App\Support;

use App\Models\Product;
use App\Models\WebsiteSetting;

class WhatsappHelper
{
    public static function normalize(?string $number): string
    {
        $number = preg_replace('/[^0-9]/', '', $number ?? '');

        if ($number === '') {
            return '6281234567890';
        }

        if (str_starts_with($number, '0')) {
            return '62' . substr($number, 1);
        }

        return $number;
    }

    public static function url(?string $message = null, ?string $number = null): string
    {
        $number ??= WebsiteSetting::current()->whatsapp_number;

        $message = trim($message ?: self::defaultMessage());

        return 'https://wa.me/' . self::normalize($number) . '?text=' . rawurlencode($message);
    }

    public static function defaultMessage(): string
    {
        return 'Halo KOLE Coffee, saya ingin bertanya tentang produk coffee beans.';
    }

    public static function contactMessage(): string
    {
        return 'Halo KOLE Coffee, saya ingin bertanya tentang company profile dan produk coffee beans.';
    }

    public static function productMessage(Product $product): string
    {
        return "Halo KOLE Coffee, saya tertarik dengan produk {$product->name}. Apakah stok masih tersedia?";
    }
}