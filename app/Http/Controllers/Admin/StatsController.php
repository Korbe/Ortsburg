<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageEvent;
use App\Models\Reservation;
use App\Services\VisitorStats;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Inertia\Inertia;
use Inertia\Response;

class StatsController extends Controller
{
    private const PERIODS = ['heute' => 1, '7' => 7, '30' => 30, '365' => 365];

    public function __invoke(Request $request, VisitorStats $stats): Response
    {
        $period = (string) $request->query('zeitraum', '30');
        $period = isset(self::PERIODS[$period]) ? $period : '30';
        $from = CarbonImmutable::today()->subDays(self::PERIODS[$period] - 1);

        $events = fn (?string $type = null): Builder => PageEvent::query()
            ->where('occurred_at', '>=', $from)
            ->when($type, fn ($q) => $q->where('type', $type));

        return Inertia::render('Admin/Stats', [
            'period' => $period,
            'ownBrowserOptedOut' => $stats->hasOptedOut($request),
            'totals' => [
                'visitors' => $events()->distinct()->count('visitor'),
                'views' => $events('view')->count(),
                'clicks' => $events('click')->count(),
                'reservations' => Reservation::where('source', 'web')->where('created_at', '>=', $from)->count(),
            ],
            'series' => $this->series($events, $from, $period),
            'pages' => $this->targets($events('view'), config('statistik.pages')),
            'sections' => $this->targets($events('section'), config('statistik.sections')),
            'clicks' => $this->targets($events('click'), config('statistik.clicks')),
            'sources' => $this->sources($events),
            'devices' => $this->breakdown($events(), 'device'),
            'browsers' => $this->breakdown($events(), 'browser'),
            'languages' => $this->breakdown($events()->whereNotNull('language'), 'language'),
            'recent' => $this->recent($events),
        ]);
    }

    /** Verlauf: heute nach Stunden, ein Jahr nach Monaten, sonst nach Tagen. */
    private function series(callable $events, CarbonImmutable $from, string $period): array
    {
        [$length, $format, $step] = match ($period) {
            'heute' => [13, 'Y-m-d H', 'addHour'],
            '365' => [7, 'Y-m', 'addMonthNoOverflow'],
            default => [10, 'Y-m-d', 'addDay'],
        };

        $rows = $events()
            ->selectRaw("substr(occurred_at, 1, {$length}) as bucket")
            ->selectRaw('count(distinct visitor) as visitors')
            ->selectRaw("sum(case when type = 'view' then 1 else 0 end) as views")
            ->selectRaw("sum(case when type = 'click' then 1 else 0 end) as clicks")
            ->groupBy('bucket')
            ->toBase()->get()->keyBy('bucket');

        $series = [];
        $start = $period === '365' ? $from->startOfMonth() : $from;
        for ($d = $start; $d->lte(now()); $d = $d->{$step}()) {
            $row = $rows->get($d->format($format));
            $series[] = [
                'bucket' => $d->format('Y-m-d\TH:i'),
                'visitors' => (int) ($row->visitors ?? 0),
                'views' => (int) ($row->views ?? 0),
                'clicks' => (int) ($row->clicks ?? 0),
            ];
        }

        return $series;
    }

    private function targets(Builder $query, array $labels): Collection
    {
        return $query->selectRaw('target, count(*) as total, count(distinct visitor) as visitors')
            ->groupBy('target')->orderByDesc('total')->orderBy('target')
            ->toBase()->get()
            ->map(fn ($r) => ['label' => $labels[$r->target] ?? $r->target, 'total' => (int) $r->total, 'visitors' => (int) $r->visitors]);
    }

    private function breakdown(Builder $query, string $column): Collection
    {
        return $query->selectRaw("{$column} as label, count(distinct visitor) as total")
            ->groupBy($column)->orderByDesc('total')->orderBy($column)->limit(8)
            ->toBase()->get()
            ->map(fn ($r) => ['label' => $r->label, 'total' => (int) $r->total]);
    }

    /** Woher die Besucher kommen; ohne Verweis-Header gilt der Besuch als „direkt“. */
    private function sources(callable $events): Collection
    {
        $sources = $this->breakdown($events('view')->whereNotNull('referrer'), 'referrer');
        $direct = $events()->distinct()->count('visitor')
            - $events('view')->whereNotNull('referrer')->distinct()->count('visitor');

        return $sources
            ->when($direct > 0, fn ($c) => $c->push(['label' => null, 'total' => $direct]))
            ->sortByDesc('total')->values();
    }

    /** Die letzten Besuche mit allem, was dabei angesehen und angeklickt wurde. */
    private function recent(callable $events): Collection
    {
        $visitors = $events()->selectRaw('visitor, max(id) as last_id')
            ->groupBy('visitor')->orderByDesc('last_id')->limit(25)
            ->toBase()->pluck('visitor');

        $grouped = $events()->whereIn('visitor', $visitors)->orderBy('id')->get()->groupBy('visitor');

        $labels = fn (Collection $rows, string $type, string $config) => $rows->where('type', $type)
            ->countBy('target')
            ->map(fn ($count, $target) => ['label' => config("statistik.{$config}")[$target] ?? $target, 'count' => $count])
            ->values();

        return $visitors->map(function ($visitor) use ($grouped, $labels) {
            $rows = $grouped->get($visitor);
            $first = $rows->first();

            return [
                'id' => $visitor,
                'at' => $first->occurred_at->format('Y-m-d\TH:i'),
                'device' => $first->device,
                'browser' => $first->browser,
                'os' => $first->os,
                'language' => $first->language,
                'referrer' => $rows->pluck('referrer')->filter()->first(),
                'pages' => $labels($rows, 'view', 'pages'),
                'sections' => $labels($rows, 'section', 'sections'),
                'clicks' => $labels($rows, 'click', 'clicks'),
            ];
        });
    }
}
