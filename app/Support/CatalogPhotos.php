<?php

namespace App\Support;

class CatalogPhotos
{
    public static function forCategory(string $category, int $variant = 0): string
    {
        $photos = match ($category) {
            'Abayas', "Women's Clothing" => ['abaya-black', 'abaya-studio'],
            'Room Decor', 'Bean Bags' => ['beanbag-lounge', 'beanbag-home'],
            'Backpacks' => ['backpack'],
            'Glasses' => ['sunglasses'],
            'Jewelry', 'Accessories' => ['jewelry'],
            'Gloves' => ['gloves'],
            'Footwear' => ['heels'],
            'Maxi Dresses', 'Western Dresses' => ['dress-pink', 'dress-navy'],
            'Cardigans' => ['cardigan'],
            'Straps' => ['handbag-detail'],
            default => ['handbag-tan', 'handbag-leather', 'handbag-brown', 'handbag-detail'],
        };

        return '/media/catalog/'.$photos[$variant % count($photos)].'.jpg';
    }
}
