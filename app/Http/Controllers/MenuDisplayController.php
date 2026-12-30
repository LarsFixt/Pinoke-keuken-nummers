<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\MenuDesign;
use App\Models\MenuScreen;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

/**
 * The menu as shown on the TVs by the Yodeck player.
 */
class MenuDisplayController extends Controller
{
    /**
     * All screens in the rotation; the page switches between them itself.
     */
    public function index(Request $request): View
    {
        $screens = MenuScreen::query()
            ->where('is_in_rotation', true)
            ->whereHas('sections.items', fn (Builder $query) => $query->where('is_available', true))
            ->orderBy('position')
            ->orderBy('id')
            ->get();

        return $this->display($request, $screens);
    }

    /**
     * One screen, for a TV or Yodeck playlist that shows a fixed menu.
     *
     * The route runs without the web group, which also leaves out route model binding.
     */
    public function show(Request $request, string $slug): View
    {
        return $this->display($request, new Collection([MenuScreen::query()->where('slug', $slug)->firstOrFail()]));
    }

    /**
     * Add ?design=pitch to the URL to see another design without changing the menu.
     *
     * @param  Collection<int, MenuScreen>  $screens
     */
    private function display(Request $request, Collection $screens): View
    {
        $screens->load([
            'sections' => fn (Builder $query) => $query
                ->whereHas('items', fn (Builder $query) => $query->where('is_available', true)),
            'sections.items' => fn (Builder $query) => $query->where('is_available', true),
        ]);

        $previewDesign = MenuDesign::tryFrom($request->string('design')->value());

        if ($previewDesign !== null) {
            $screens->each(fn (MenuScreen $screen) => $screen->design = $previewDesign);
        }

        return view('menu.display', [
            'screens' => $screens,
            'designs' => $screens->pluck('design')->whenEmpty(fn ($designs) => $designs->push(MenuDesign::Classic))->unique(),
        ]);
    }
}
