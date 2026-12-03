@extends('layouts.app')

@section('title', 'Edit Participant')

@section('content')
<div class="container py-4" style="max-width: 640px">
    <h1 class="h3 mb-3">Edit Participant</h1>

    <form method="POST" action="{{ route('participants.update', $participant) }}"
          enctype="multipart/form-data" class="card card-body" novalidate>
        @method('PUT')
        @include('participants._form', ['participant' => $participant])
    </form>
</div>
@endsection
