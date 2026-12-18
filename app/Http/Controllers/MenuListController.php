<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\menu as Menu;
use Illuminate\Support\Facades\Session;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MenuListController extends Controller
{
    public function menulist()
    {
        $menus = Menu::orderBy('category')->orderBy('name')->get();
        return view('menulist', compact('menus'));
    }



    public function addmenu()
    {
        return view('addmenu');
    }


    public function menustore(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'price' => 'required|numeric|min:1',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:10240',
        ]);

         $exist = Menu::where('name', $request->name)->first();
         if ($exist) {
               return redirect()->back()->withInput()->with('error', 'This menu item already exists');
        }

        $filePath = null;

        if ($request->hasFile('image')) {
            File::ensureDirectoryExists(public_path('uploads/menus'));
            $fileName = time() . '_' . Str::random(6) . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/menus'), $fileName);
            $filePath = 'uploads/menus/' . $fileName;
        }


        Menu::create([
            'name'  => $request->name,
            'category' => $request->category,
            'price' => $request->price,
            'image' => $filePath,
        ]);

        return redirect()->route('menulist')->with('success', 'Menu added successfully!');
    }



    public function menuedit($id)
    {
        $menu = Menu::findOrFail($id);
        return view('editmenu', compact('menu'));
    }



    public function menuupdate(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);

       $request->validate([
            'name'  => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'price' => 'required|numeric|min:1',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
        ]);

        $existingMenu = Menu::where('name', $request->name)->where('id', '!=', $menu->id)->first();

        if ($existingMenu) {
        return redirect()->back()->withInput()->with('error', 'This Item already exists');
    }

        $filePath = $menu->image;

        if ($request->hasFile('image')) {

            if ($menu->image && File::exists(public_path($menu->image))) {
                File::delete(public_path($menu->image));
            }

            File::ensureDirectoryExists(public_path('uploads/menus'));
            $fileName = time() . '_' . Str::random(6) . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/menus'), $fileName);
            $filePath = 'uploads/menus/' . $fileName;
        }

        $menu->update([
            'name'  => $request->name,
            'category' => $request->category,
            'price' => $request->price,
            'image' => $filePath,
        ]);

        return redirect()->route('menulist')->with('success', 'Menu updated successfully!');
    }



    public function delete($id)
    {
        $menu = Menu::findOrFail($id);

        if ($menu->image && File::exists(public_path($menu->image))) {
            File::delete(public_path($menu->image));
        }

        $menu->delete();

        return redirect()->route('menulist')->with('success', 'Menu deleted successfully!');
    }
}
