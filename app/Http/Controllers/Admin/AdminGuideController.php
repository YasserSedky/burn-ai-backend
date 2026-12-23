<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FirstAidGuide;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminGuideController extends Controller
{
    public function index(): View
    {
        $guides = FirstAidGuide::orderBy('sort_order')->get();

        return view('admin.guides.index', compact('guides'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'burn_type' => ['required', 'string', 'max:60'],
            'short_description' => ['required', 'string', 'max:500'],
            'color_hex' => ['nullable', 'string', 'max:15'],
            'emergency_threshold' => ['nullable', 'string', 'max:500'],
            'steps_text' => ['required', 'string'],
            'do_not_text' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $steps = $this->parseLinesToSteps($validated['steps_text']);
        $doNot = $this->parseLinesToArray($validated['do_not_text'] ?? '');

        FirstAidGuide::create([
            'slug' => Str::slug($validated['title'].'-'.Str::random(4)),
            'title' => $validated['title'],
            'burn_type' => $validated['burn_type'],
            'short_description' => $validated['short_description'],
            'icon_name' => 'medical_services',
            'color_hex' => $validated['color_hex'] ?: '#005F6A',
            'steps' => $steps,
            'do_not_list' => $doNot,
            'emergency_threshold' => $validated['emergency_threshold'] ?? null,
            'is_published' => $request->boolean('is_published', true),
            'sort_order' => $validated['sort_order'] ?? 10,
        ]);

        return back()->with('success', 'تم إضافة دليل الإسعافات الأولية بنجاح.');
    }

    public function update(Request $request, FirstAidGuide $firstAidGuide): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'burn_type' => ['required', 'string', 'max:60'],
            'short_description' => ['required', 'string', 'max:500'],
            'emergency_threshold' => ['nullable', 'string', 'max:500'],
            'steps_text' => ['required', 'string'],
            'do_not_text' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $firstAidGuide->update([
            'title' => $validated['title'],
            'burn_type' => $validated['burn_type'],
            'short_description' => $validated['short_description'],
            'emergency_threshold' => $validated['emergency_threshold'] ?? null,
            'steps' => $this->parseLinesToSteps($validated['steps_text']),
            'do_not_list' => $this->parseLinesToArray($validated['do_not_text'] ?? ''),
            'is_published' => $request->boolean('is_published'),
            'sort_order' => $validated['sort_order'] ?? $firstAidGuide->sort_order,
        ]);

        return back()->with('success', 'تم تحديث دليل الإسعافات بنجاح.');
    }

    public function destroy(FirstAidGuide $firstAidGuide): RedirectResponse
    {
        $firstAidGuide->delete();

        return back()->with('success', 'تم حذف الدليل.');
    }

    /**
     * @return list<array{step: int, title: string, desc: string}>
     */
    private function parseLinesToSteps(string $text): array
    {
        $lines = $this->parseLinesToArray($text);
        $steps = [];
        foreach ($lines as $i => $line) {
            $parts = explode(':', $line, 2);
            $steps[] = [
                'step' => $i + 1,
                'title' => count($parts) === 2 ? trim($parts[0]).':' : 'الخطوة '.($i + 1).':',
                'desc' => count($parts) === 2 ? trim($parts[1]) : $line,
            ];
        }

        return $steps;
    }

    /**
     * @return list<string>
     */
    private function parseLinesToArray(string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $text) ?: [])));
    }
}
