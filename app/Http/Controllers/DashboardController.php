<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $months = in_array((int) $request->query('months', 6), [3, 6, 12], true)
            ? (int) $request->query('months', 6)
            : 6;

        $totalCourses = Course::count();
        $openCourses = Course::where('status', 'open')->count();
        $closedCourses = Course::where('status', 'closed')->count();
        $draftCourses = Course::where('status', 'draft')->count();

        $totalParticipants = Participant::count();
        $totalEnrollments = Enrollment::count();

        $startOfMonth = now()->startOfMonth();
        $enrollmentsThisMonth = Enrollment::where('created_at', '>=', $startOfMonth)->count();
        $participantsThisMonth = Participant::where('created_at', '>=', $startOfMonth)->count();

        $estimatedRevenue = (int) Enrollment::query()
            ->join('courses', 'enrollments.course_id', '=', 'courses.id')
            ->sum('courses.fee');

        $allCourses = Course::withCount('enrollments')->get();
        $totalQuota = (int) $allCourses->sum('quota');
        $occupancyRate = $totalQuota > 0
            ? round(($totalEnrollments / $totalQuota) * 100, 1)
            : 0.0;

        $avgEnrollmentPerCourse = $totalCourses > 0
            ? round($totalEnrollments / $totalCourses, 1)
            : 0.0;

        $mostPopularCourse = $allCourses->sortByDesc('enrollments_count')->first();

        $stats = [
            'courses'                    => $totalCourses,
            'open_courses'               => $openCourses,
            'closed_courses'             => $closedCourses,
            'draft_courses'              => $draftCourses,
            'participants'               => $totalParticipants,
            'enrollments'                => $totalEnrollments,
            'enrollments_this_month'     => $enrollmentsThisMonth,
            'participants_this_month'    => $participantsThisMonth,
            'estimated_revenue'          => $estimatedRevenue,
            'total_quota'                => $totalQuota,
            'occupancy_rate'             => $occupancyRate,
            'avg_enrollment_per_course'  => $avgEnrollmentPerCourse,
            'top_course_name'            => $mostPopularCourse?->name ?? '-',
            'top_course_enrollments'     => (int) ($mostPopularCourse?->enrollments_count ?? 0),
        ];

        // Tren pendaftaran N bulan terakhir (DB-agnostic untuk MySQL & SQLite)
        $rangeStart = now()->subMonths($months - 1)->startOfMonth();
        $recentEnrollments = Enrollment::where('created_at', '>=', $rangeStart)
            ->get(['id', 'created_at']);

        $groupedByMonth = $recentEnrollments->groupBy(
            fn (Enrollment $item) => $item->created_at?->format('Y-m')
        );

        $trendLabels = [];
        $trendValues = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $monthDate = Carbon::now()->subMonths($i);
            $key = $monthDate->format('Y-m');
            $trendLabels[] = $monthDate->translatedFormat('M Y');
            $trendValues[] = $groupedByMonth->get($key)?->count() ?? 0;
        }

        // Top kursus berdasarkan jumlah pendaftar (untuk Grafik 1: Enrollment per Course & Okupansi)
        $topCourses = $allCourses
            ->sortByDesc('enrollments_count')
            ->take(8)
            ->values()
            ->map(function (Course $course) {
                $enrolled = (int) $course->enrollments_count;
                $quota = (int) $course->quota;
                $course->occupancy_percent = $quota > 0 ? min(100, round(($enrolled / $quota) * 100, 1)) : 0;
                $course->estimated_revenue = $enrolled * (int) $course->fee;
                return $course;
            });

        // Course open dengan keterisian minimal 80%
        $nearlyFullCourses = $allCourses
            ->where('status', 'open')
            ->filter(fn (Course $c) => $c->quota > 0 && (($c->enrollments_count / $c->quota) * 100) >= 80)
            ->map(function (Course $course) {
                $course->occupancy_percent = min(100, round(($course->enrollments_count / $course->quota) * 100, 1));
                return $course;
            })
            ->sortByDesc('occupancy_percent')
            ->values();

        // Top kursus berdasarkan estimasi pendapatan
        $topRevenueCourses = $allCourses
            ->map(function (Course $course) {
                $course->estimated_revenue = (int) $course->enrollments_count * (int) $course->fee;
                return $course;
            })
            ->sortByDesc('estimated_revenue')
            ->take(6)
            ->values();

        $charts = [
            'monthlyTrend' => [
                'labels' => $trendLabels,
                'data'   => $trendValues,
            ],
            'enrollmentPerCourse' => [
                'labels' => $topCourses->pluck('name')->all(),
                'data'   => $topCourses->pluck('enrollments_count')->all(),
            ],
            'courseOccupancy' => [
                'labels'    => $topCourses->take(6)->map(fn (Course $c) => $c->code . ' - ' . $c->name)->all(),
                'enrolled'  => $topCourses->take(6)->pluck('enrollments_count')->all(),
                'remaining' => $topCourses->take(6)->map(fn (Course $c) => max(0, (int) $c->quota - (int) $c->enrollments_count))->all(),
            ],
            'courseStatus' => [
                'labels' => ['Open', 'Closed', 'Draft'],
                'data'   => [$openCourses, $closedCourses, $draftCourses],
            ],
            'revenueByCourse' => [
                'labels' => $topRevenueCourses->map(fn (Course $c) => $c->code)->all(),
                'data'   => $topRevenueCourses->pluck('estimated_revenue')->all(),
            ],
        ];

        $recentLogs = auth()->user()?->isAdmin()
            ? AuditLog::with('user')->latest('id')->limit(6)->get()
            : collect();

        return view('dashboard', compact('stats', 'charts', 'topCourses', 'nearlyFullCourses', 'recentLogs', 'months'));
    }
}
