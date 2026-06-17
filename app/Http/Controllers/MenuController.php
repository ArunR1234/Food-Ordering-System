<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\menu as Menu;

class MenuController extends Controller
{

    public function menu(Request $request)
    {
        [$menus, $categories] = $this->menuResults($request);

        return view('menu', compact('menus', 'categories'));
    }



    public function searchh(Request $request)
    {
        [$menus, $categories] = $this->menuResults($request);

        return view('menu', compact('menus', 'categories'));
    }


    public function search(Request $request)
    {
        [$menus] = $this->menuResults($request);

        return view('search', compact('menus'));
    }

    private function menuResults(Request $request): array
    {
        $query = trim((string) $request->input('query'));
        $category = $request->input('category');
        $sort = $request->input('sort', 'name');

        $menus = Menu::query()
            ->when($query, function ($q) use ($query) {
                $q->where(function ($inner) use ($query) {
                    $inner->where('name', 'like', "%{$query}%")
                        ->orWhere('category', 'like', "%{$query}%");
                });
            })
            ->when($category && $category !== 'all', function ($q) use ($category) {
                $q->where('category', $category);
            });

        match ($sort) {
            'price_low' => $menus->orderBy('price'),
            'price_high' => $menus->orderByDesc('price'),
            'newest' => $menus->latest(),
            default => $menus->orderBy('name'),
        };

        $categories = Menu::select('category')
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->filter()
            ->values();

        return [$menus->get(), $categories];
    }
}
