@extends('layouts.app')

@section('title', 'Edit department')

@section('content')
    <div class="page-heading">
        <div><p class="eyebrow">Organization</p><h1>Edit department</h1><p>Rename {{ $department->name }}.</p></div>
    </div>
    <form class="card" method="POST" action="{{ route('departments.update', $department) }}" style="max-width: 680px">
        @csrf
        @method('PUT')
        @include('departments._form')
        <div class="actions" style="margin-top: 22px">
            <button type="submit">Save changes</button>
            <a class="button secondary" href="{{ route('departments.index') }}">Cancel</a>
        </div>
    </form>
@endsection
