<?php

namespace App\Http\Controllers;

use App\Services\ShortLinkService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(private ShortLinkService $shortLinkService)
    {
    }

    public function index(): View
    {
        return view('home');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'url' => ['required', 'url', 'max:2048'],
        ]);

        $shortLink = $this->shortLinkService->create(
            $validated['url'],
            $request->user()?->id,
        );

        return back()->with('short_url', $shortLink->short_url);
    }
}
