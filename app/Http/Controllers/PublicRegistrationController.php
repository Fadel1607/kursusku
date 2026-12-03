<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Support\ParticipantPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PublicRegistrationController extends Controller
{
    public function create()
    {
        // Course open dan closed ditampilkan (closed untuk menunjukkan penolakan);
        // draft tidak ditampilkan ke publik.
        $courses = Course::whereIn('status', ['open', 'closed'])
            ->orderBy('name')
            ->get();

        return view('registration.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        $data = $request->validate([
            'course_id' => [
                'required',
                Rule::exists('courses', 'id')->where('status', 'open'),
            ],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['required', 'string', 'max:20'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'course_id.required' => 'Pilih course terlebih dahulu.',
            'course_id.exists' => 'Course ini tidak menerima pendaftaran (hanya course berstatus open).',
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'phone.required' => 'No. HP wajib diisi.',
            'photo.image' => 'Foto harus berupa gambar JPG, JPEG, PNG, atau WEBP.',
            'photo.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        // Email sudah ada? Pakai participant lama, jangan buat baru.
        $participant = Participant::where('email', $data['email'])->first();
        $isExisting = $participant !== null;

        // Tolak pendaftaran ganda pada course yang sama
        if ($isExisting && Enrollment::where('participant_id', $participant->id)
                ->where('course_id', $data['course_id'])->exists()) {
            return back()
                ->withErrors(['course_id' => 'Email ini sudah terdaftar pada course tersebut.'])
                ->withInput();
        }

        DB::transaction(function () use (&$participant, $data, $request, $isExisting) {
            if (! $isExisting) {
                $participant = new Participant([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'],
                ]);

                if ($request->hasFile('photo')) {
                    $participant->photo = ParticipantPhoto::store($request->file('photo'));
                }

                $participant->save();
            } elseif (! $participant->photo && $request->hasFile('photo')) {
                // Participant lama belum punya foto: isi fotonya.
                // Foto yang sudah ada tidak boleh ditimpa dari form publik.
                $participant->photo = ParticipantPhoto::store($request->file('photo'));
                $participant->save();
            }

            Enrollment::create([
                'participant_id' => $participant->id,
                'course_id' => $data['course_id'],
                'status' => 'registered',
            ]);
        });

        $message = $isExisting
            ? 'Pendaftaran berhasil. Email sudah terdaftar, data peserta lama digunakan.'
            : 'Pendaftaran berhasil. Terima kasih, ' . $participant->name . '!';

        return redirect()->route('registration.create')->with('success', $message);
    }
}
