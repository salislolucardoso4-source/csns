<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class AppearanceController extends Controller
{
    public const SECTIONS = [
        'themes' => 'Themes',
        'menus' => 'Menus',
        'widgets' => 'Widgets',
        'theme-options' => 'Theme Options',
        'custom-css' => 'Custom CSS',
        'custom-js' => 'Custom JS',
        'custom-html' => 'Custom HTML',
        'robots-txt' => 'Robots.Txt Editor',
    ];

    public function show(string $section = 'themes'): View
    {
        abort_unless(isset(self::SECTIONS[$section]), 404);

        $title = self::SECTIONS[$section];
        $settings = Setting::pluck('value', 'key')->all();
        $robotsPath = public_path('robots.txt');
        $robotsContent = File::exists($robotsPath) ? File::get($robotsPath) : "User-agent: *\nDisallow:\n";

        return view('admin.appearance.section', compact('section', 'title', 'settings', 'robotsContent'));
    }

    public function update(Request $request, string $section): RedirectResponse
    {
        abort_unless(isset(self::SECTIONS[$section]), 404);

        switch ($section) {
            case 'themes':
                $data = $request->validate(['active_theme' => ['required', 'in:cyber-tech,corporate-slate,ocean-blue']]);
                Setting::setValue('active_theme', $data['active_theme'], 'appearance');
                break;

            case 'menus':
                $data = $request->validate(['public_menu_json' => ['nullable', 'string']]);
                Setting::setValue('public_menu_json', $data['public_menu_json'] ?? '', 'appearance');
                break;

            case 'widgets':
                Setting::setValue('widget_hero_metrics', $request->boolean('widget_hero_metrics') ? '1' : '0', 'appearance');
                Setting::setValue('widget_featured_products', $request->boolean('widget_featured_products') ? '1' : '0', 'appearance');
                Setting::setValue('widget_portfolio_testimonials', $request->boolean('widget_portfolio_testimonials') ? '1' : '0', 'appearance');
                Setting::setValue('widget_whatsapp_float', $request->boolean('widget_whatsapp_float') ? '1' : '0', 'appearance');
                break;

            case 'theme-options':
                $data = $request->validate([
                    'theme_primary_color' => ['nullable', 'string', 'max:20'],
                    'theme_accent_color' => ['nullable', 'string', 'max:20'],
                    'footer_copyright' => ['nullable', 'string', 'max:255'],
                ]);
                foreach ($data as $k => $v) {
                    Setting::setValue($k, $v, 'appearance');
                }
                break;

            case 'custom-css':
                Setting::setValue('custom_css', (string) $request->input('custom_css', ''), 'appearance');
                break;

            case 'custom-js':
                Setting::setValue('custom_js', (string) $request->input('custom_js', ''), 'appearance');
                break;

            case 'custom-html':
                Setting::setValue('custom_html_head', (string) $request->input('custom_html_head', ''), 'appearance');
                Setting::setValue('custom_html_body', (string) $request->input('custom_html_body', ''), 'appearance');
                break;

            case 'robots-txt':
                File::put(public_path('robots.txt'), (string) $request->input('robots_txt', ''));
                break;
        }

        return back()->with('success', self::SECTIONS[$section] . ' berhasil disimpan.');
    }
}
