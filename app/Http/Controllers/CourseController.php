<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use App\Support\CourseMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class CourseController extends Controller
{
    /**
     * Daftar kursus dengan search (q), filter status, dan pagination 10 item.
     * Satu query dipakai untuk halaman penuh dan untuk partial Ajax (?partial=1).
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $status = trim((string) $request->query('status'));

        $courses = Course::query()
            ->filter($search, $status)
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        if ($request->boolean('partial')) {
            return view('courses._results', compact('courses'));
        }

        return view('courses.index', compact('courses', 'search', 'status'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(StoreCourseRequest $request)
    {
        $data = $this->prepareCoursePayload($request, $request->validated());
        Course::create($data);

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil ditambahkan.');
    }

    public function show(Course $course)
    {
        $course->loadCount('enrollments');

        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    public function update(UpdateCourseRequest $request, Course $course)
    {
        $data = $this->prepareCoursePayload($request, $request->validated(), $course);
        $course->update($data);

        return to_route('courses.show', $course)
            ->with('success', 'Kursus berhasil diperbarui.');
    }

    public function destroy(Course $course)
    {
        CourseMedia::delete($course->cover_path);
        CourseMedia::delete($course->icon_path);
        CourseMedia::delete($course->video_path);

        $course->delete();

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil dihapus.');
    }

    /**
     * Proses upload/hapus cover, icon, dan video singkat kursus.
     *
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function prepareCoursePayload(Request $request, array $validated, ?Course $course = null): array
    {
        $payload = Arr::except($validated, [
            'cover', 'icon', 'video', 'remove_cover', 'remove_icon', 'remove_video',
        ]);

        $mediaMap = [
            'cover' => ['column' => 'cover_path', 'remove' => 'remove_cover', 'store' => [CourseMedia::class, 'storeCover']],
            'icon'  => ['column' => 'icon_path',  'remove' => 'remove_icon',  'store' => [CourseMedia::class, 'storeIcon']],
            'video' => ['column' => 'video_path', 'remove' => 'remove_video', 'store' => [CourseMedia::class, 'storeVideo']],
        ];

        foreach ($mediaMap as $input => $config) {
            $column = $config['column'];
            $currentPath = $course?->{$column};

            if ($request->boolean($config['remove']) && ! $request->hasFile($input)) {
                CourseMedia::delete($currentPath);
                $payload[$column] = null;
                continue;
            }

            if ($request->hasFile($input)) {
                CourseMedia::delete($currentPath);
                $payload[$column] = ($config['store'])($request->file($input));
            }
        }

        return $payload;
    }
}
