@extends('layouts.app')

@section('title', 'Edit employee')

@section('content')
    <div class="page-heading">
        <div><p class="eyebrow">People directory</p><h1>Edit employee</h1><p>Update {{ $employee->name }}'s details.</p></div>
    </div>
    <form class="card" method="POST" action="{{ route('employees.update', $employee) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('employees._form')
        <div class="actions" style="margin-top: 22px">
            <button type="submit">Save changes</button>
            <a class="button secondary" href="{{ route('employees.show', $employee) }}">Cancel</a>
        </div>
    </form>
@endsection
