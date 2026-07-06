<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * عرض صفحة الإعدادات
     */
    public function index()
    {
        $settings = Setting::first();

        // إذا ماكو سجل، أنشئ كائن فارغ حتى ما تصير أخطاء بالـ Blade
        if (!$settings) {
            $settings = new Setting();
        }

        return view('settings.index', compact('settings'));
    }

    /**
     * حفظ الإعدادات
     */
    public function update(Request $request)
    {
        $settings = Setting::first();

        if (!$settings) {
            $settings = new Setting();
        }

        $data = $request->validate([
            'clinic_name' => 'nullable|string|max:255',
            'phone'       => 'nullable|string|max:50',
            'address'     => 'nullable|string|max:255',
            'logo'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('logo')) {

            $file = $request->file('logo');

            $filename = time() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('uploads'), $filename);

            $data['logo'] = 'uploads/' . $filename;
        }

        $settings->fill($data);
        $settings->save();

        return redirect()
            ->route('settings.index')
            ->with('success', 'تم حفظ الإعدادات بنجاح');
    }
}