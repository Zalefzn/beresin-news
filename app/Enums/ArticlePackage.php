<?php

declare(strict_types=1);

namespace App\Enums;

enum ArticlePackage: string
{
    case General = 'umum';
    case Branding = 'branding';

    public function label(): string
    {
        return match ($this) {
            self::General => 'Berita Umum',
            self::Branding => 'Berita Khusus / Branding',
        };
    }

    /**
     * The disclosure readers see. A general story runs as an ordinary publication without a label;
     * only the branding package is an advertorial, as the Dewan Pers cyber media guideline requires.
     */
    public function publicLabel(): ?string
    {
        return match ($this) {
            self::General => null,
            self::Branding => 'Advertorial',
        };
    }

    /**
     * Whether an approved story also runs in the ad slots.
     */
    public function runsAsAd(): bool
    {
        return $this === self::Branding;
    }

    /**
     * How many photos the story may carry, the cover included.
     */
    public function maxPhotos(): int
    {
        return match ($this) {
            self::General => 1,
            self::Branding => 3,
        };
    }

    public function summary(): string
    {
        return match ($this) {
            self::General => 'Publikasi biasa tanpa label, maksimal 1 foto',
            self::Branding => 'Label "Advertorial", tampil di kotak iklan, maksimal 3 foto',
        };
    }

    public function priceSettingKey(): string
    {
        return match ($this) {
            self::General => 'price_general',
            self::Branding => 'price_branding',
        };
    }
}
