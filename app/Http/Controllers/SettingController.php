<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Setting;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all();
        return view('settings.index', compact('settings'));
    }

    public function create()
    {
        $setting = new Setting();
        return view('settings.add', compact('setting'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'status' => 'required|in:Active,Inactive',
            'logo_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->except('logo_image');

        if ($request->hasFile('logo_image')) {
            $imageName = time() . '.' . $request->logo_image->extension();
            $request->logo_image->move(public_path('images'), $imageName);
            $data['logo_image'] = 'images/' . $imageName;
        }

        Setting::create($data);

        return redirect()->route('settings.index')->with('success', 'Setting created successfully.');
    }

    public function edit($id)
    {
        $setting = Setting::findOrFail($id);
        return view('settings.add', compact('setting'));
    }

    public function update(Request $request, $id)
    {
        $setting = Setting::findOrFail($id);

        $request->validate([
            'company_name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'status' => 'required|in:Active,Inactive',
            'logo_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->except('logo_image');

        if ($request->hasFile('logo_image')) {
            $imageName = time() . '.' . $request->logo_image->extension();
            $request->logo_image->move(public_path('images'), $imageName);
            $data['logo_image'] = 'images/' . $imageName;
        }

        $setting->update($data);

        return redirect()->route('settings.index')->with('success', 'Setting updated successfully.');
    }

    public function destroy($id)
    {
        $setting = Setting::findOrFail($id);
        $setting->delete();

        return redirect()->route('settings.index')->with('success', 'Setting deleted successfully.');
    }
}
