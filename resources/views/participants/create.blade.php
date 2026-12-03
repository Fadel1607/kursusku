@extends('layouts.app')

@section('title', 'Tambah Participant')

@section('content')
<div class="container py-4" style="max-width: 640px">
    <h1 class="h3 mb-3">Tambah Participant</h1>

    <form method="POST" action="{{ route('participants.store') }}"
          enctype="multipart/form-data" class="card card-body" novalidate>
        @include('participants._form', ['participant' => null])
    </form>
</div>
@endsection
