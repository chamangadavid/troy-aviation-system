<?php

namespace App\Http\Controllers\MyTroyAviation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use App\Models\MyTroyAviation\Setting;

class SettingController extends Controller
{

    // public function settingsIndex(Request $request)
    // {
        
    //     return Inertia::render('MyTroy-Aviation/Settings/Index', [


    //     ]);
    // }

    /*
    |--------------------------------------------------------------------------
    | SETTINGS PAGE
    |--------------------------------------------------------------------------
    */

    public function settingsIndex(Request $request)
    {
        $settings = Setting::all()
            ->groupBy('group')
            ->map(function ($items) {
                return $items->mapWithKeys(function ($item) {
                    return [
                        $item->key => [
                            'value' => $item->value,
                            'type' => $item->type,
                            'is_public' => $item->is_public,
                        ],
                    ];
                });
            });

        return Inertia::render(
            'MyTroy-Aviation/Settings/Index',
            [
                'settings' => $settings,
                'company' => [
                    'name' => Setting::getValue(
                        'company_name',
                        'Troy Aviation'
                    ),
                    'logo' => Setting::getValue('company_logo'),
                ],
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE SETTINGS
    |--------------------------------------------------------------------------
    */

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'group' => [
                'required',
                'in:general,contact,branding,social,business,seo,system',
            ],

            'settings' => [
                'required',
                'array',
            ],

            'settings.*' => [
                'nullable',
                'string',
                'max:10000',
            ],

            'logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'favicon' => [
                'nullable',
                'image',
                'mimes:png,ico,jpg',
                'max:2048',
            ],
        ]);

        $group = $validated['group'];

        /*
        |--------------------------------------------------------------------------
        | SAVE NORMAL SETTINGS
        |--------------------------------------------------------------------------
        */

        foreach ($validated['settings'] as $key => $value) {

            if (!preg_match('/^[a-z0-9_]+$/', $key)) {
                throw ValidationException::withMessages([
                    'settings' => 'Invalid setting key supplied.',
                ]);
            }

            Setting::setValue(
                $key,
                $value,
                $group,
                'text',
                $group !== 'system'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | UPLOAD COMPANY LOGO
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('logo')) {

            $oldLogo = Setting::getValue('company_logo');

            if ($oldLogo) {
                Storage::disk('public')->delete($oldLogo);
            }

            $path = $request->file('logo')
                ->store('settings', 'public');

            Setting::setValue(
                'company_logo',
                $path,
                'branding',
                'image',
                true
            );
        }

        /*
        |--------------------------------------------------------------------------
        | UPLOAD FAVICON
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('favicon')) {

            $oldFavicon = Setting::getValue('company_favicon');

            if ($oldFavicon) {
                Storage::disk('public')->delete($oldFavicon);
            }

            $path = $request->file('favicon')
                ->store('settings', 'public');

            Setting::setValue(
                'company_favicon',
                $path,
                'branding',
                'image',
                true
            );
        }

        return redirect()
            ->route('troy-aviation.settings.index')
            ->with('success', 'Settings updated successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | RESET SETTINGS GROUP
    |--------------------------------------------------------------------------
    */

    public function resetSettings(string $group)
    {
        abort_unless(
            in_array($group, [
                'general',
                'contact',
                'branding',
                'social',
                'business',
                'seo',
                'system',
            ], true),
            404
        );

        Setting::where('group', $group)->delete();

        return redirect()
            ->route('troy-aviation.settings.index')
            ->with('success', ucfirst($group) . ' settings reset.');
    }


}
