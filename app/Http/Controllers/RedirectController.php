<?php

namespace App\Http\Controllers;

use App\Models\LinkClick;
use App\Models\ShortLink;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;

class RedirectController extends Controller
{
    public function __invoke(string $code): RedirectResponse|Response
    {
        $shortLink = ShortLink::where('code', $code)->firstOrFail();

        LinkClick::create([
            'short_link_id' => $shortLink->id,
            'ip_address' => request()->ip() ?? '0.0.0.0',
            'clicked_at' => now(),
        ]);

        return redirect()->away($shortLink->original_url);
    }
}
