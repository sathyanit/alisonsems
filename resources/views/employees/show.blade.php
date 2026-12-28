@extends('layouts.app')

@section('title', $employee->name)

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">People directory / Profile</p>
            <h1>{{ $employee->name }}</h1>
            <p>{{ $employee->department->name }}</p>
        </div>
        <div class="actions">
            <a class="button" href="{{ route('employees.edit', $employee) }}">Edit employee</a>
            <a class="button secondary" href="{{ route('employees.index') }}">Back to list</a>
        </div>
    </div>
    <section class="card profile-card">
        @if ($employee->profile_photo_path)
            <img class="profile-photo" src="{{ asset('storage/'.$employee->profile_photo_path) }}" alt="Profile photo of {{ $employee->name }}">
        @else
            <div class="profile-placeholder">{{ str($employee->name)->substr(0, 1)->upper() }}</div>
        @endif
        <dl class="profile-details">
            <div><dt>Email</dt><dd>{{ $employee->email }}</dd></div>
            <div><dt>Phone number</dt><dd>{{ $employee->phone_number }}</dd></div>
            <div><dt>Date of birth</dt><dd>{{ $employee->date_of_birth->format('F j, Y') }} · {{ $employee->age }} years old</dd></div>
            <div><dt>Gender</dt><dd>{{ str($employee->gender)->replace('-', ' ')->title() }}</dd></div>
            <div><dt>Department</dt><dd>{{ $employee->department->name }}</dd></div>
            <div><dt>Address</dt><dd>{{ $employee->address }}</dd></div>
        </dl>
    </section>
@endsection
