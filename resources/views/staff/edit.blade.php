@extends('layouts.app')

@section('title', 'Edit Akun Staff')

@section('content')
<div class="container py-4" style="max-width: 640px">
    <h1 class="h3 mb-3">Edit Akun Staff</h1>

    <form method="POST" action="{{ route('staff.update', $staff) }}" class="card card-body" novalidate>
        @method('PUT')
        @include('staff._form', ['staff' => $staff])
    </form>
</div>
@endsection
