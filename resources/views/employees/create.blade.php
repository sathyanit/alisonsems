@extends('layouts.app')

@section('title', 'Add employee')

@section('content')
    <div class="page-heading">
        <div><p class="eyebrow">People directory</p><h1>Add an employee</h1><p>Add a new person to your team records.</p></div>
    </div>
    @if ($departments->isEmpty())
        <div class="alert error">Create a department before adding an employee.</div>
        <a class="button" href="{{ route('departments.create') }}">Add department</a>
    @else
        <form class="card" method="POST" action="{{ route('employees.store') }}" enctype="multipart/form-data">
            @csrf
            @include('employees._form')
            <div class="actions" style="margin-top: 24px">
                <button type="submit">Save employee</button>
                <a class="button secondary" href="{{ route('employees.index') }}">Cancel</a>
            </div>
        </form>
    @endif
@endsection
