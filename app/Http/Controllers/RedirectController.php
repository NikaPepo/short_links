<?php

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RedirectController extends Controller
{
    public function __invoke(Request $request, string $slug): RedirectResponse
    {
        $link = Link::where('slug', $slug)->firstOrFail();

        Link::withoutTimestamps(function () use ($link, $request) {
            $link->clicks()->create([
                'ip_address' => $request->ip(),
                'user_agent' => substr((string) $request->userAgent(), 0, 1000),
                'clicked_at' => now(),
            ]);

            $link->forceFill([
                'clicks_count' => $link->clicks_count + 1,
                'last_clicked_at' => now(),
            ])->save();
        });

        return redirect()->away($link->original_url, 302);
    }
}
