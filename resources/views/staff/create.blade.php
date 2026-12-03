@extends('layouts.app')

@section('title', 'Tambah Akun Staff')

@section('content')
<div class="container py-4" style="max-width: 640px">
    <h1 class="h3 mb-3">Tambah Akun Staff</h1>

    <form method="POST" action="{{ route('staff.store') }}" class="card card-body" novalidate>
        @include('staff._form', ['staff' => null])
    </form>
</div>
@endsection
