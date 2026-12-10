<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UasProjectFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private function createStaffUser(string $role = 'admin'): User
    {
        return User::factory()->create([
            'role' => $role,
        ]);
    }

    public function test_login_and_logout_record_audit_logs(): void
    {
        $admin = User::factory()->create([
            'email'    => 'admin@kursusku.test',
            'password' => bcrypt('secret123'),
            'role'     => 'admin',
        ]);

        $this->post('/login', [
            'email'    => 'admin@kursusku.test',
            'password' => 'secret123',
        ])->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('audit_logs', [
            'user_id'     => $admin->id,
            'action'      => 'login',
            'entity_type' => 'User',
            'entity_id'   => $admin->id,
        ]);

        $this->post('/logout')->assertRedirect(route('home'));

        $this->assertDatabaseHas('audit_logs', [
            'user_id'     => $admin->id,
            'action'      => 'logout',
            'entity_type' => 'User',
            'entity_id'   => $admin->id,
        ]);
    }

    public function test_course_crud_records_audit_logs(): void
    {
        $admin = $this->createStaffUser('admin');
        $this->actingAs($admin);

        $this->post(route('courses.store'), [
            'code'        => 'UAS-01',
            'name'        => 'Laravel Analytics',
            'description' => 'Belajar analytics',
            'fee'         => 500000,
            'quota'       => 25,
            'start_date'  => now()->addDays(10)->toDateString(),
            'status'      => 'open',
        ])->assertRedirect(route('courses.index'));

        $course = Course::where('code', 'UAS-01')->firstOrFail();

        $this->assertDatabaseHas('audit_logs', [
            'user_id'     => $admin->id,
            'action'      => 'create',
            'entity_type' => 'Course',
            'entity_id'   => $course->id,
        ]);

        $this->put(route('courses.update', $course), [
            'code'        => 'UAS-01',
            'name'        => 'Laravel Analytics Pro',
            'description' => 'Updated desc',
            'fee'         => 600000,
            'quota'       => 30,
            'start_date'  => now()->addDays(10)->toDateString(),
            'status'      => 'closed',
        ])->assertRedirect(route('courses.show', $course));

        $this->assertDatabaseHas('audit_logs', [
            'user_id'     => $admin->id,
            'action'      => 'update',
            'entity_type' => 'Course',
            'entity_id'   => $course->id,
        ]);

        $this->delete(route('courses.destroy', $course))
            ->assertRedirect(route('courses.index'));

        $this->assertDatabaseHas('audit_logs', [
            'user_id'     => $admin->id,
            'action'      => 'delete',
            'entity_type' => 'Course',
            'entity_id'   => $course->id,
        ]);
    }

    public function test_only_admin_can_access_audit_logs_and_export_them(): void
    {
        $operator = $this->createStaffUser('operator');
        $admin = $this->createStaffUser('admin');

        $this->actingAs($operator)
            ->get(route('audit-logs.index'))
            ->assertForbidden();

        AuditLog::record('create', 'Sample audit entry', null, $admin->id);

        $this->actingAs($admin)
            ->get(route('audit-logs.index'))
            ->assertOk()
            ->assertSee('Sample audit entry');

        $csvResponse = $this->actingAs($admin)
            ->get(route('audit-logs.export.csv'));

        $csvResponse->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csvResponse->headers->get('content-type'));
        $this->assertStringContainsString('Sample audit entry', $csvResponse->streamedContent());

        $pdfResponse = $this->actingAs($admin)
            ->get(route('audit-logs.export.pdf'));

        $pdfResponse->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF-', $pdfResponse->getContent());
    }

    public function test_enrollments_and_courses_can_be_exported_as_csv_and_pdf(): void
    {
        $operator = $this->createStaffUser('operator');

        $course = Course::create([
            'code'       => 'EXP-01',
            'name'       => 'Export Mastery',
            'fee'        => 350000,
            'quota'      => 20,
            'start_date' => now()->addWeek()->toDateString(),
            'status'     => 'open',
        ]);

        $participant = Participant::create([
            'name'  => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '081234567890',
        ]);

        Enrollment::create([
            'participant_id' => $participant->id,
            'course_id'      => $course->id,
            'status'         => 'registered',
        ]);

        $this->actingAs($operator);

        // Enrollment CSV
        $enrollCsv = $this->get(route('enrollments.export.csv'));
        $enrollCsv->assertOk();
        $this->assertStringContainsString('text/csv', (string) $enrollCsv->headers->get('content-type'));
        $this->assertStringContainsString('Budi Santoso', $enrollCsv->streamedContent());

        // Enrollment PDF
        $enrollPdf = $this->get(route('enrollments.export.pdf'));
        $enrollPdf->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $enrollPdf->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF-', $enrollPdf->getContent());

        // Course CSV
        $courseCsv = $this->get(route('courses.export.csv'));
        $courseCsv->assertOk();
        $this->assertStringContainsString('Export Mastery', $courseCsv->streamedContent());

        // Course PDF
        $coursePdf = $this->get(route('courses.export.pdf'));
        $coursePdf->assertOk();
        $this->assertStringStartsWith('%PDF-', $coursePdf->getContent());

        $this->assertEquals(4, AuditLog::where('action', 'export')->count());
    }

    public function test_analytics_dashboard_renders_metrics_and_chart_data(): void
    {
        $admin = $this->createStaffUser('admin');

        $course = Course::create([
            'code'       => 'ANL-01',
            'name'       => 'Data Analytics',
            'fee'        => 750000,
            'quota'      => 10,
            'start_date' => now()->addDays(5)->toDateString(),
            'status'     => 'open',
        ]);

        $participant = Participant::create([
            'name'  => 'Siti Aminah',
            'email' => 'siti@example.com',
        ]);

        Enrollment::create([
            'participant_id' => $participant->id,
            'course_id'      => $course->id,
            'status'         => 'registered',
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard', ['months' => 12]));

        $response->assertOk()
            ->assertSee('Advanced Analytics Dashboard')
            ->assertSee('Rp 750.000')
            ->assertSee('ANL-01')
            ->assertSee('Aktivitas Admin Terbaru')
            ->assertViewHas('charts', function (array $charts) {
                return count($charts['monthlyTrend']['labels']) === 12
                    && $charts['courseStatus']['data'][0] === 1;
            });
    }

    public function test_enrollment_staff_and_public_registration_record_audit_logs(): void
    {
        $admin = $this->createStaffUser('admin');
        $course = Course::create([
            'code'       => 'ENR-01',
            'name'       => 'Web Dasar',
            'fee'        => 250000,
            'quota'      => 15,
            'start_date' => now()->addDays(7)->toDateString(),
            'status'     => 'open',
        ]);

        // Public registration
        $this->post(route('registration.store'), [
            'course_id' => $course->id,
            'name'      => 'Andi Publik',
            'email'     => 'andi@example.com',
            'phone'     => '0811111111',
        ])->assertRedirect(route('registration.form'));

        $this->assertDatabaseHas('audit_logs', [
            'user_id'     => null,
            'action'      => 'create',
            'entity_type' => 'Enrollment',
        ]);

        // Staff enrollment & delete
        $participant = Participant::create([
            'name'  => 'Rina Staff',
            'email' => 'rina@example.com',
        ]);

        $this->actingAs($admin)
            ->post(route('enrollments.store'), [
                'participant_id' => $participant->id,
                'course_id'      => $course->id,
            ])->assertRedirect(route('enrollments.index'));

        $enrollment = Enrollment::where('participant_id', $participant->id)->firstOrFail();

        $this->assertDatabaseHas('audit_logs', [
            'user_id'     => $admin->id,
            'action'      => 'create',
            'entity_type' => 'Enrollment',
            'entity_id'   => $enrollment->id,
        ]);

        $this->delete(route('enrollments.destroy', $enrollment))
            ->assertRedirect(route('enrollments.index'));

        $this->assertDatabaseHas('audit_logs', [
            'user_id'     => $admin->id,
            'action'      => 'delete',
            'entity_type' => 'Enrollment',
            'entity_id'   => $enrollment->id,
        ]);
    }

    public function test_course_can_upload_cover_icon_and_video_and_show_detail(): void
    {
        Storage::fake('public');

        $operator = $this->createStaffUser('operator');
        $this->actingAs($operator);

        $cover = UploadedFile::fake()->image('cover.png', 800, 450);
        $icon = UploadedFile::fake()->image('icon.png', 128, 128);
        $video = UploadedFile::fake()->create('materi.mp4', 500, 'video/mp4');

        $this->post(route('courses.store'), [
            'code'        => 'MED-01',
            'name'        => 'Kursus Multimedia',
            'description' => 'Deskripsi detail kursus multimedia.',
            'fee'         => 450000,
            'quota'       => 20,
            'start_date'  => now()->addDays(14)->toDateString(),
            'status'      => 'open',
            'cover'       => $cover,
            'icon'        => $icon,
            'video'       => $video,
        ])->assertRedirect(route('courses.index'));

        $course = Course::where('code', 'MED-01')->firstOrFail();

        $this->assertNotNull($course->cover_path);
        $this->assertNotNull($course->icon_path);
        $this->assertNotNull($course->video_path);

        Storage::disk('public')->assertExists($course->cover_path);
        Storage::disk('public')->assertExists($course->icon_path);
        Storage::disk('public')->assertExists($course->video_path);

        $this->get(route('courses.show', $course))
            ->assertOk()
            ->assertSee('Kursus Multimedia')
            ->assertSee('Deskripsi detail kursus multimedia.')
            ->assertSee($course->cover_path)
            ->assertSee($course->video_path);

        $this->get(route('courses.index'))
            ->assertOk()
            ->assertSee($course->icon_path);
    }

    public function test_participant_update_and_audit_module_filter(): void
    {
        $admin = $this->createStaffUser('admin');
        $participant = Participant::create([
            'name'  => 'Dina Lama',
            'email' => 'dina@example.com',
        ]);

        $this->actingAs($admin)
            ->put(route('participants.update', $participant), [
                'name'  => 'Dina Baru',
                'email' => 'dina@example.com',
                'phone' => '08123456789',
            ])->assertRedirect(route('participants.index'));

        $this->assertDatabaseHas('audit_logs', [
            'user_id'     => $admin->id,
            'action'      => 'update',
            'entity_type' => 'Participant',
            'entity_id'   => $participant->id,
        ]);

        $this->actingAs($admin)
            ->get(route('audit-logs.index', ['entity_type' => 'Participant', 'action' => 'update']))
            ->assertOk()
            ->assertSee('Dina Baru');
    }
}
