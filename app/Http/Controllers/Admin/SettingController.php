<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\File;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = [
            'shop_name' => Setting::getValue('shop_name', 'Toko Berkah POS'),
            'shop_address' => Setting::getValue('shop_address', ''),
            'shop_phone' => Setting::getValue('shop_phone', ''),
            'shop_logo' => Setting::getValue('shop_logo', ''),
            'tax_percentage' => Setting::getValue('tax_percentage', '11'),
            'receipt_format' => Setting::getValue('receipt_format', 'simple'),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'shop_name' => 'required|string|max:255',
            'shop_address' => 'required|string',
            'shop_phone' => 'required|string',
            'tax_percentage' => 'required|numeric|min:0|max:100',
            'receipt_format' => 'required|in:simple,detailed',
            'shop_logo' => 'nullable|image|max:1024',
        ]);

        Setting::setValue('shop_name', $request->input('shop_name'));
        Setting::setValue('shop_address', $request->input('shop_address'));
        Setting::setValue('shop_phone', $request->input('shop_phone'));
        Setting::setValue('tax_percentage', $request->input('tax_percentage'));
        Setting::setValue('receipt_format', $request->input('receipt_format'));

        if ($request->hasFile('shop_logo')) {
            $oldLogo = Setting::getValue('shop_logo');
            if ($oldLogo && File::exists(public_path($oldLogo))) {
                File::delete(public_path($oldLogo));
            }

            $logo = $request->file('shop_logo');
            $filename = 'logo_' . time() . '.' . $logo->getClientOriginalExtension();
            $logo->move(public_path('uploads'), $filename);
            Setting::setValue('shop_logo', 'uploads/' . $filename);
        }

        return redirect()->route('admin.settings.index')
            ->with('success', 'Pengaturan toko berhasil diperbarui.');
    }
}
