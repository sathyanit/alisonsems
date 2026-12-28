@extends('layouts.app')

@section('title', 'Add department')

@section('content')
    <div class="page-heading">
        <div><p class="eyebrow">Organization</p><h1>Add a department</h1><p>Create a team for your employee directory.</p></div>
    </div>
    <form class="card" method="POST" action="{{ route('departments.store') }}" style="max-width: 680px">
        @csrf
        @include('departments._form')
        <div class="actions" style="margin-top: 22px">
            <button type="submit">Save department</button>
            <a class="button secondary" href="{{ route('departments.index') }}">Cancel</a>
        </div>
    </form>
@endsection
