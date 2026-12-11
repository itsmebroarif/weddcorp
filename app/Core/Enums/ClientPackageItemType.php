<?php

namespace App\Core\Enums;

/**
 * Asal baris item pada snapshot paket klien (client_package_items.type).
 *
 * `package`  = bawaan paket yang diterapkan
 * `add_on`   = penambahan per klien
 * `discount` = pengurangan/potongan per klien
 */
enum ClientPackageItemType: string
{
    case Package = 'package';
    case AddOn = 'add_on';
    case Discount = 'discount';

    public function label(): string
    {
        return match ($this) {
            self::Package => 'Paket',
            self::AddOn => 'Add-on',
            self::Discount => 'Diskon',
        };
    }
}
