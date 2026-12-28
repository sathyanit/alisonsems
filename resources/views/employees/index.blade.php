@extends('layouts.app')

@section('title', 'Employees')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">People directory</p>
            <h1>Employees</h1>
            <p>Get to know the people behind the work.</p>
        </div>
        <a class="button" href="{{ route('employees.create') }}"><span aria-hidden="true">＋</span> Add employee</a>
    </div>
    <section class="card">
        <form method="GET" action="{{ route('employees.index') }}" class="toolbar" style="justify-content: flex-start; margin-bottom: 18px">
            <input type="search" name="search" value="{{ $search }}" placeholder="Search by name, phone, email or team..." aria-label="Search employees" style="max-width: 410px">
            <button type="submit">Search</button>
            @if ($search !== '')
                <a class="button secondary" href="{{ route('employees.index') }}">Clear</a>
            @endif
        </form>
        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>Employee</th>
                    <th>Phone</th>
                    <th>Age</th>
                    <th>Date of Birth</th>
                    <th>Team</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($employees as $employee)
                    <tr>
                        <td>
                            <a class="employee-cell" href="{{ route('employees.show', $employee) }}">
                                <span class="avatar">{{ str($employee->name)->substr(0, 1)->upper() }}</span>
                                <span><span class="employee-name">{{ $employee->name }}</span><span class="employee-email">{{ $employee->email }}</span></span>
                            </a>
                        </td>
                        <td>{{ $employee->phone_number }}</td>
                        <td>{{ $employee->age }}</td>
                        <td>{{ $employee->date_of_birth->format('M j, Y') }}</td>
                        <td><span class="department-tag">{{ $employee->department->name }}</span></td>
                        <td class="actions">
                            <a class="action-link" href="{{ route('employees.edit', $employee) }}">Edit</a>
                            <form method="POST" action="{{ route('employees.destroy', $employee) }}" onsubmit="return confirm('Delete this employee?')">
                                @csrf
                                @method('DELETE')
                                <button class="danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="muted">No employees found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination" style="margin-top: 18px">{{ $employees->links() }}</div>
    </section>
@endsection
