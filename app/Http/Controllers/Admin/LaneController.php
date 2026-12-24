<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Work;
use App\Support\Lane;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** The order of the shops on the home page, and what their shutters say. */
class LaneController extends Controller
{
    public function edit(): View
    {
        return view('admin.work.lane', [
            'works' => Work::ordered()->get(),
            'shutters' => array_map(Lane::shutter(...), array_combine($keys = array_keys(Lane::shutters()), $keys)),
            'hours' => config('lane.hours'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $hex = ['required', 'regex:/^#[0-9a-fA-F]{6}$/'];

        $data = $request->validate([
            'order' => ['array'],
            'order.*' => ['integer', 'distinct', Rule::exists('works', 'id')],
            'shutters' => ['array:'.implode(',', array_keys(Lane::shutters()))],
            'shutters.*.words' => ['nullable', 'string', 'max:200', function (string $attribute, string $value, \Closure $fail) {
                $lines = self::lines($value);
                if (count($lines) > 4 || max([0, ...array_map('mb_strlen', $lines)]) > 24) {
                    $fail('A shutter fits four lines of up to 24 letters.');
                }
            }],
            'shutters.*.color' => $hex,
            'shutters.*.ink' => $hex,
        ]);

        foreach ($data['order'] ?? [] as $position => $id) {
            Work::whereKey($id)->update(['sort_order' => $position]);
        }

        foreach ($data['shutters'] ?? [] as $shop => $shutter) {
            $original = Lane::shutters()[$shop];
            $edited = [
                'paint' => self::lines($shutter['words'] ?? '') ?: $original['paint'],
                'sh' => [strtolower($shutter['color']), strtolower($shutter['ink'])],
            ];
            // Only real edits are kept, so a shutter left alone follows the code.
            $same = $edited['paint'] === $original['paint'] && $edited['sh'] === $original['sh'];
            $settings["shutter_{$shop}"] = $same ? null : json_encode($edited, JSON_UNESCAPED_UNICODE);
        }
        Setting::setMany($settings ?? [], 'lane');

        return back()->with('admin_success', 'The lane is saved.');
    }

    /** @return list<string> painted in capitals, like every shutter */
    private static function lines(string $words): array
    {
        return array_values(array_filter(array_map(fn (string $line) => mb_strtoupper(trim($line)), preg_split('/\R/', $words))));
    }
}
