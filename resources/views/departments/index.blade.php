@extends('layouts.app')

@section('title', 'Departments')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">Organization</p>
            <h1>Departments</h1>
            <p>Keep teams tidy and connected to their people.</p>
        </div>
        <a class="button" href="{{ route('departments.create') }}"><span aria-hidden="true">＋</span> Add department</a>
    </div>
    <section class="card table-wrap">
        <table>
            <thead><tr><th>Department</th><th>Employees</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse ($departments as $department)
                <tr>
                    <td>{{ $department->name }}</td>
                    <td>{{ $department->employees_count }}</td>
                    <td class="actions">
                        <a class="action-link" href="{{ route('departments.edit', $department) }}">Edit</a>
                        <form method="POST" action="{{ route('departments.destroy', $department) }}" onsubmit="return confirm('Delete this department?')">
                            @csrf
                            @method('DELETE')
                            <button class="danger" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="muted">No departments yet.</td></tr>
            @endforelse
            </tbody>
        </table>
        <div class="pagination" style="margin-top: 18px">{{ $departments->links() }}</div>
    </section>
@endsection
