<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use App\Support\ParticipantPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class ParticipantController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));

        $participants = Participant::withCount('enrollments')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('participants.index', compact('participants', 'search'));
    }

    public function create()
    {
        return view('participants.create');
    }

    public function store(Request $request)
    {
        $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);

        $data = $request->validate($this->rules(), $this->messages());

        $participant = new Participant(Arr::except($data, ['photo']));

        if ($request->hasFile('photo')) {
            $participant->photo = ParticipantPhoto::store($request->file('photo'));
        }

        $participant->save();

        return to_route('participants.index')
            ->with('success', 'Participant berhasil ditambahkan.');
    }

    public function edit(Participant $participant)
    {
        return view('participants.edit', compact('participant'));
    }

    public function update(Request $request, Participant $participant)
    {
        $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);

        $data = $request->validate($this->rules($participant), $this->messages());

        $participant->fill(Arr::except($data, ['photo']));

        if ($request->hasFile('photo')) {
            // Foto diganti: hapus file lama, simpan yang baru
            ParticipantPhoto::delete($participant->photo);
            $participant->photo = ParticipantPhoto::store($request->file('photo'));
        }

        $participant->save();

        return to_route('participants.index')
            ->with('success', 'Participant berhasil diperbarui.');
    }

    public function destroy(Participant $participant)
    {
        ParticipantPhoto::delete($participant->photo);
        $participant->delete(); // enrollment ikut terhapus (cascade)

        return to_route('participants.index')
            ->with('success', 'Participant berhasil dihapus.');
    }

    private function rules(?Participant $participant = null): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => [
                'required', 'email', 'max:120',
                Rule::unique('participants', 'email')->ignore($participant),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    private function messages(): array
    {
        return [
            'email.unique' => 'Email sudah dipakai participant lain.',
            'photo.image' => 'Foto harus berupa gambar JPG, JPEG, PNG, atau WEBP.',
            'photo.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}
