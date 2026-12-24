<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\Work;
use App\Support\Visits;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public const RANGES = [7 => '7 days', 30 => '30 days', 90 => '90 days'];

    public function __invoke(Request $request): View
    {
        $days = array_key_exists($range = (int) $request->query('days'), self::RANGES) ? $range : 30;
        $today = now()->displayTz()->startOfDay();
        $from = $today->copy()->subDays($days - 1);

        $byDay = DB::table('page_views')->where('kind', Visits::SOURCE)->where('day', '>=', $from->toDateString())
            ->groupBy('day')->selectRaw('day, sum(views) as n')->pluck('n', 'day')
            ->mapWithKeys(fn ($n, $day) => [substr($day, 0, 10) => (int) $n]);
        $visits = collect(CarbonPeriod::create($from, $today))
            ->mapWithKeys(fn ($day) => [$day->toDateString() => $byDay[$day->toDateString()] ?? 0]);

        $pages = $this->totals(Visits::PAGE, $from->toDateString());
        $names = Work::pluck('name', 'slug')->mapWithKeys(fn ($name, $slug) => ["/work/{$slug}" => $name]);
        $leads = Lead::where('created_at', '>=', $from->copy()->utc())->get(['status', 'source_page', 'came_from']);

        return view('admin.report', [
            'days' => $days,
            'visits' => $visits,
            'projects' => $names->map(fn ($name, $path) => $pages[$path] ?? 0)->sortDesc()->mapWithKeys(fn ($n, $path) => [$names[$path] => $n]),
            'pages' => $pages->reject(fn ($n, $path) => $names->has($path))->take(10)->mapWithKeys(fn ($n, $path) => [$path === '/' ? 'Home' : $path => $n]),
            'sources' => $this->totals(Visits::SOURCE, $from->toDateString())->take(8),
            'leads' => $leads,
            'leadPages' => $leads->countBy(fn (Lead $lead) => $lead->source_page ?? ($lead->came_from ? 'Straight to the contact page' : 'Not recorded'))->sortDesc()->mapWithKeys(fn ($n, $path) => [$path === '/' ? 'Home' : ($names[$path] ?? $path) => $n]),
            'leadSources' => $leads->countBy(fn (Lead $lead) => $lead->came_from ?? 'Not recorded')->sortDesc(),
            'stages' => collect(Lead::STAGES)->mapWithKeys(fn ($name, $stage) => [$name => $leads->where('status', $stage)->count()]),
        ]);
    }

    /** @return Collection<string, int> name => views, most viewed first */
    private function totals(string $kind, string $from): Collection
    {
        return DB::table('page_views')->where('kind', $kind)->where('day', '>=', $from)
            ->groupBy('name')->selectRaw('name, sum(views) as n')->orderByDesc('n')->pluck('n', 'name')->map(fn ($n) => (int) $n);
    }
}
