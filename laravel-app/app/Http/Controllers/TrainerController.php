<?php

namespace App\Http\Controllers;

use App\Models\ClassSchedule;
use App\Models\Coach;
use App\Models\Gym;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrainerController extends Controller
{
    public function index(Request $request): View
    {
        $coaches = Coach::with(['gym', 'schedules.course', 'schedules.gym'])
            ->orderBy('sort_order')
            ->get();

        $spotlightSlug = $request->query('coach');
        $spotlight = $spotlightSlug
            ? $coaches->firstWhere('slug', $spotlightSlug) ?? $coaches->first()
            : $coaches->first();

        $stats = [
            'coaches_count' => $coaches->count(),
            'gyms_count' => Gym::count(),
            'schedules_count' => ClassSchedule::where('is_active', true)->count(),
        ];

        $coachesPayload = $coaches->mapWithKeys(function (Coach $coach) {
            $gymLabel = $coach->gym
                ? trim($coach->gym->name . ($coach->gym->city ? ', ' . $coach->gym->city : ''))
                : 'BJJ India Associates';

            $schedules = $coach->schedules->map(function ($sched) {
                return [
                    'day' => $sched->day_of_week,
                    'time' => trim($sched->start_time . ($sched->end_time ? ' - ' . $sched->end_time : '')),
                    'course' => $sched->course?->title ?? 'Open Mat / Coaching Session',
                    'room' => $sched->room_or_mat ?: ($sched->gym?->name ?? 'Main Tatami'),
                ];
            })->values()->all();

            $achievements = is_array($coach->achievements) ? array_values($coach->achievements) : [];

            return [
                $coach->slug => [
                    'slug' => $coach->slug,
                    'name' => $coach->name,
                    'title' => $coach->title,
                    'belt_rank' => $coach->belt_rank,
                    'lineage' => $coach->lineage ?: 'IBJJF Certified Black Belt',
                    'bio' => $coach->bio,
                    'image_url' => asset($coach->image_path ?: 'assets/images/coach1.jpg'),
                    'image_class' => str_contains((string) $coach->image_path, 'ananya') ? 'bjj-trainer-img--ananya' : '',
                    'gym_name' => $coach->gym?->name ?? 'BJJ India Associates',
                    'gym_city' => $coach->gym?->city ?? 'India',
                    'gym_region' => strtolower((string) ($coach->gym?->region ?? 'all')),
                    'gym_label' => $gymLabel,
                    'achievements' => $achievements,
                    'schedules' => $schedules,
                    'metrics' => [
                        ['num' => $this->extractRankShort($coach->belt_rank), 'lbl' => 'IBJJF Belt Rank'],
                        ['num' => (string) max(count($schedules), 1), 'lbl' => count($schedules) === 1 ? 'Weekly Mat Class' : 'Weekly Mat Classes'],
                        ['num' => (string) count($achievements), 'lbl' => 'Verified Honors'],
                    ],
                ],
            ];
        })->all();

        return view('pages.trainers', compact('coaches', 'spotlight', 'stats', 'coachesPayload'));
    }

    private function extractRankShort(?string $beltRank): string
    {
        if (! $beltRank) {
            return 'Black Belt';
        }

        if (preg_match('/^(\d+(?:st|nd|rd|th))/i', $beltRank, $matches)) {
            return $matches[1] . ' Deg.';
        }

        return 'Black Belt';
    }
}
