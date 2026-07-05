<?php

namespace App\Http\Controllers\Cabinet;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cabinet\StoreLinkRequest;
use App\Models\Link;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LinkController extends Controller
{
    public function index(Request $request): View
    {
        $links = $request->user()
            ->links()
            ->latest()
            ->paginate(15);

        return view('cabinet.links.index', compact('links'));
    }

    public function create(): View
    {
        return view('cabinet.links.create');
    }

    public function store(StoreLinkRequest $request): RedirectResponse
    {
        $link = $request->user()->links()->create([
            'original_url' => $request->validated('original_url'),
            'slug' => Link::generateUniqueSlug(),
        ]);

        return redirect()
            ->route('links.show', $link)
            ->with('status', "Короткая ссылка создана: {$link->short_url}");
    }

    public function show(Request $request, Link $link): View
    {
        $this->authorizeOwner($request, $link);

        $clicks = $link->clicks()->latest('clicked_at')->paginate(25);

        return view('cabinet.links.show', [
            'link' => $link,
            'clicks' => $clicks,
        ]);
    }

    public function destroy(Request $request, Link $link): RedirectResponse
    {
        $this->authorizeOwner($request, $link);

        $link->delete();

        return redirect()
            ->route('links.index')
            ->with('status', 'Ссылка удалена.');
    }

    private function authorizeOwner(Request $request, Link $link): void
    {
        abort_unless($link->user_id === $request->user()->id, 403);
    }
}
