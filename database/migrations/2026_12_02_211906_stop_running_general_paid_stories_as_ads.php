<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Only the branding package runs as an ad now. General paid stories stay published as ordinary news.
     */
    public function up(): void
    {
        DB::table('articles')
            ->where('package', 'umum')
            ->where('is_sponsored', true)
            ->update(['is_sponsored' => false, 'sponsored_until' => null]);
    }

    public function down(): void
    {
        //
    }
};
