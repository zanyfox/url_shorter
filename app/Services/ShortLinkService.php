<?php

namespace App\Services;

use App\Models\ShortLink;
use Illuminate\Support\Str;

class ShortLinkService
{
    public function create(string $originalUrl, ?int $userId = null): ShortLink
    {
        return ShortLink::create([
            'user_id' => $userId,
            'original_url' => $originalUrl,
            'code' => $this->generateUniqueCode(),
        ]);
    }

    private function generateUniqueCode(int $length = 6): string
    {
        do {
            $code = Str::lower(Str::random($length));
        } while (ShortLink::where('code', $code)->exists());

        return $code;
    }
}
