<?php

namespace App\Http\Controllers;

use App\Http\Requests\MenuItemRequest;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    public function index(Request $request)
    {
        $items = MenuItem::with('category')
            ->when($request->filled('category_id'),
                fn ($q) => $q->where('category_id', $request->category_id))
            ->when($request->filled('q'),
                fn ($q) => $q->where('name', 'like', '%' . $request->q . '%'))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('menu-items.index', [
            'items'      => $items,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('menu-items.create', [
            'categories' => Category::where('is_active', true)
                ->orderBy('name')->get(),
        ]);
    }

    public function store(MenuItemRequest $request)
    {
        $data = $request->validated();
        $data['is_available'] = $request->boolean('is_available');
        MenuItem::create($data);

        return redirect()->route('menu-items.index')
            ->with('success', 'Menu item added successfully.');
    }

    public function edit(MenuItem $menu_item)
    {
        return view('menu-items.edit', [
            'menuItem'   => $menu_item,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(MenuItemRequest $request, MenuItem $menu_item)
    {
        $data = $request->validated();
        $data['is_available'] = $request->boolean('is_available');
        $menu_item->update($data);

        return redirect()->route('menu-items.index')
            ->with('success', 'Menu item updated successfully.');
    }

    public function destroy(MenuItem $menu_item)
    {
        if ($menu_item->orderItems()->exists()) {
            return back()->with('error',
                'Item is used in existing orders and cannot be deleted.');
        }
        $menu_item->delete();

        return redirect()->route('menu-items.index')
            ->with('success', 'Menu item deleted successfully.');
    }
}
