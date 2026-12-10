<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Course;
use App\Models\Enrollment;
use App\Support\CsvExporter;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    /**
     * Export laporan enrollment ke CSV.
     */
    public function enrollmentsCsv(Request $request)
    {
        $filters = $this->enrollmentFilters($request);
        $enrollments = Enrollment::with(['participant', 'course'])
            ->filter($filters)
            ->latest()
            ->get();

        AuditLog::record(
            'export',
            'Export laporan enrollment ke format CSV (' . $enrollments->count() . ' baris)'
        );

        return CsvExporter::stream(
            'laporan-enrollment-' . now()->format('Ymd-His') . '.csv',
            ['ID', 'Nama Participant', 'Email', 'No. HP', 'Kode Kursus', 'Nama Kursus', 'Biaya', 'Tanggal Mulai', 'Status', 'Tanggal Daftar'],
            $enrollments,
            fn (Enrollment $enrollment) => [
                $enrollment->id,
                $enrollment->participant?->name ?? '-',
                $enrollment->participant?->email ?? '-',
                $enrollment->participant?->phone ?? '-',
                $enrollment->course?->code ?? '-',
                $enrollment->course?->name ?? '-',
                $enrollment->course?->fee ?? 0,
                $enrollment->course?->start_date?->format('Y-m-d') ?? '-',
                $enrollment->status,
                $enrollment->created_at?->format('Y-m-d H:i:s') ?? '-',
            ]
        );
    }

    /**
     * Export laporan enrollment ke PDF.
     */
    public function enrollmentsPdf(Request $request)
    {
        $filters = $this->enrollmentFilters($request);
        $enrollments = Enrollment::with(['participant', 'course'])
            ->filter($filters)
            ->latest()
            ->get();

        AuditLog::record(
            'export',
            'Export laporan enrollment ke format PDF (' . $enrollments->count() . ' baris)'
        );

        $totalFee = $enrollments->sum(fn (Enrollment $e) => (int) ($e->course?->fee ?? 0));

        $pdf = Pdf::loadView('exports.enrollments-pdf', [
            'enrollments' => $enrollments,
            'filters'     => $filters,
            'totalFee'    => $totalFee,
            'generatedAt' => now(),
            'generatedBy' => auth()->user()?->name ?? 'Staff',
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-enrollment-' . now()->format('Ymd-His') . '.pdf');
    }

    /**
     * Export daftar kursus ke CSV.
     */
    public function coursesCsv(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $status = trim((string) $request->query('status'));

        $courses = Course::query()
            ->filter($search, $status)
            ->withCount('enrollments')
            ->orderBy('name')
            ->get();

        AuditLog::record(
            'export',
            'Export data kursus ke format CSV (' . $courses->count() . ' baris)'
        );

        return CsvExporter::stream(
            'daftar-kursus-' . now()->format('Ymd-His') . '.csv',
            ['Kode', 'Nama Kursus', 'Biaya (Rp)', 'Kuota', 'Terdaftar', 'Sisa Kuota', 'Tanggal Mulai', 'Status'],
            $courses,
            fn (Course $course) => [
                $course->code,
                $course->name,
                $course->fee,
                $course->quota,
                $course->enrollments_count,
                max(0, $course->quota - $course->enrollments_count),
                $course->start_date?->format('Y-m-d') ?? '-',
                ucfirst($course->status),
            ]
        );
    }

    /**
     * Export daftar kursus ke PDF.
     */
    public function coursesPdf(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $status = trim((string) $request->query('status'));

        $courses = Course::query()
            ->filter($search, $status)
            ->withCount('enrollments')
            ->orderBy('name')
            ->get();

        AuditLog::record(
            'export',
            'Export data kursus ke format PDF (' . $courses->count() . ' baris)'
        );

        $pdf = Pdf::loadView('exports.courses-pdf', [
            'courses'     => $courses,
            'search'      => $search,
            'status'      => $status,
            'generatedAt' => now(),
            'generatedBy' => auth()->user()?->name ?? 'Staff',
        ])->setPaper('a4', 'landscape');

        return $pdf->download('daftar-kursus-' . now()->format('Ymd-His') . '.pdf');
    }

    /**
     * Export audit log aktivitas admin ke CSV.
     */
    public function auditLogsCsv(Request $request)
    {
        $filters = $this->auditLogFilters($request);
        $logs = AuditLog::with('user')
            ->filter($filters)
            ->latest('id')
            ->get();

        AuditLog::record(
            'export',
            'Export Audit Log ke format CSV (' . $logs->count() . ' baris)'
        );

        return CsvExporter::stream(
            'audit-logs-' . now()->format('Ymd-His') . '.csv',
            ['ID', 'Waktu', 'User', 'Role', 'Aksi', 'Entitas', 'ID Entitas', 'Deskripsi', 'IP Address'],
            $logs,
            fn (AuditLog $log) => [
                $log->id,
                $log->created_at?->format('Y-m-d H:i:s'),
                $log->user?->name ?? 'System / Guest',
                $log->user?->role ?? '-',
                strtoupper($log->action),
                $log->entity_type ?? '-',
                $log->entity_id ?? '-',
                $log->description,
                $log->ip_address ?? '-',
            ]
        );
    }

    /**
     * Export audit log aktivitas admin ke PDF.
     */
    public function auditLogsPdf(Request $request)
    {
        $filters = $this->auditLogFilters($request);
        $logs = AuditLog::with('user')
            ->filter($filters)
            ->latest('id')
            ->limit(500)
            ->get();

        AuditLog::record(
            'export',
            'Export Audit Log ke format PDF (' . $logs->count() . ' baris)'
        );

        $pdf = Pdf::loadView('exports.audit-logs-pdf', [
            'logs'        => $logs,
            'filters'     => $filters,
            'generatedAt' => now(),
            'generatedBy' => auth()->user()?->name ?? 'Admin',
        ])->setPaper('a4', 'landscape');

        return $pdf->download('audit-logs-' . now()->format('Ymd-His') . '.pdf');
    }

    /**
     * @return array{q: string, course_id: string, status: string, from: string, to: string}
     */
    private function enrollmentFilters(Request $request): array
    {
        return [
            'q'         => trim((string) $request->query('q')),
            'course_id' => trim((string) $request->query('course_id')),
            'status'    => trim((string) $request->query('status')),
            'from'      => trim((string) $request->query('from')),
            'to'        => trim((string) $request->query('to')),
        ];
    }

    /**
     * @return array{q: string, action: string, entity_type: string, user_id: string, from: string, to: string}
     */
    private function auditLogFilters(Request $request): array
    {
        return [
            'q'           => trim((string) $request->query('q')),
            'action'      => trim((string) $request->query('action')),
            'entity_type' => trim((string) $request->query('entity_type')),
            'user_id'     => trim((string) $request->query('user_id')),
            'from'        => trim((string) $request->query('from')),
            'to'          => trim((string) $request->query('to')),
        ];
    }
}
