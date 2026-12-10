<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EnrollmentController extends Controller
{
    /**
     * Laporan enrollment (hanya staff)
     */
    public function index(Request $request)
    {
        $filters = [
            'q'         => trim((string) $request->query('q')),
            'course_id' => trim((string) $request->query('course_id')),
            'status'    => trim((string) $request->query('status')),
            'from'      => trim((string) $request->query('from')),
            'to'        => trim((string) $request->query('to')),
        ];

        $enrollments = Enrollment::with(['participant', 'course'])
            ->filter($filters)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $courses = Course::orderBy('name')->get(['id', 'code', 'name']);

        return view('enrollments.index', compact('enrollments', 'courses', 'filters'));
    }

    /**
     * Form enrollment untuk staff (pilih participant yang sudah ada)
     */
    public function create()
    {
        $participants = Participant::orderBy('name')->get();

        $courses = Course::where('status', 'open')
            ->orderBy('name')
            ->get();

        return view('enrollments.create', compact('participants', 'courses'));
    }

    /**
     * Simpan enrollment dari staff
     */
    public function store(Request $request)
    {
        $data = $request->validate(
            [
                'participant_id' => ['required', 'exists:participants,id'],
                'course_id' => [
                    'required',
                    'exists:courses,id',
                    Rule::unique('enrollments')->where(
                        fn ($query) => $query->where(
                            'participant_id', $request->participant_id
                        )
                    ),
                ],
            ],
            [
                'course_id.unique' => 'Participant ini sudah terdaftar pada course tersebut.',
            ]
        );

        $data['status'] = 'registered';
        Enrollment::create($data);

        return redirect()->route('enrollments.index')
            ->with('success', 'Enrollment berhasil disimpan.');
    }

    /**
     * Hapus data enrollment (khusus admin)
     */
    public function destroy(Enrollment $enrollment)
    {
        $enrollment->load(['participant', 'course']);
        $enrollment->delete();

        return redirect()->route('enrollments.index')
            ->with('success', 'Data enrollment berhasil dihapus.');
    }

    /**
     * Form pendaftaran publik (tanpa login)
     */
    public function publicForm()
    {
        $courses = Course::where('status', 'open')
            ->orderBy('name')
            ->get();

        return view('enrollments.public-form', compact('courses'));
    }

    /**
     * Proses pendaftaran publik
     */
    public function publicStore(Request $request)
    {
        $data = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'name'      => ['required', 'string', 'max:100'],
            'email'     => ['required', 'email', 'max:120'],
            'phone'     => ['nullable', 'string', 'max:20'],
            'photo'     => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max'   => 'Ukuran foto maksimal 2MB.',
        ]);

        $course = Course::findOrFail($data['course_id']);
        if ($course->status !== 'open') {
            return back()
                ->withInput()
                ->withErrors(['course_id' => 'Course ini sudah ditutup atau belum dibuka.']);
        }

        $participant = Participant::firstOrCreate(
            ['email' => $data['email']],
            [
                'name'  => $data['name'],
                'phone' => $data['phone'] ?? null,
            ]
        );

        $participant->update([
            'name'  => $data['name'],
            'phone' => $data['phone'] ?? $participant->phone,
        ]);

        if ($request->hasFile('photo')) {
            if ($participant->photo && file_exists(public_path('storage/' . $participant->photo))) {
                unlink(public_path('storage/' . $participant->photo));
            }

            $path = $request->file('photo')->store('participants', 'public');
            $participant->update(['photo' => $path]);
        }

        $alreadyEnrolled = Enrollment::where('participant_id', $participant->id)
            ->where('course_id', $course->id)
            ->exists();

        if ($alreadyEnrolled) {
            return back()
                ->withInput()
                ->withErrors(['course_id' => 'Anda sudah terdaftar pada course ini.']);
        }

        Enrollment::create([
            'participant_id' => $participant->id,
            'course_id'      => $course->id,
            'status'         => 'registered',
        ]);

        return redirect()->route('registration.form')
            ->with('success', 'Pendaftaran berhasil! Terima kasih telah mendaftar.');
    }
}