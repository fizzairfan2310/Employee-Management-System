@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold text-white mb-1">Employee Dashboard</h3>
    <p class="text-white-50">Overview of organization workforce.</p>
</div>

<div class="row mb-4">
    <div class="col-md-4 mb-2">
        <div class="glass-card p-3 border-start border-info border-4">
            <div class="text-white-50 small fw-bold text-uppercase">Total Staff</div>
            <div class="h4 fw-bold mb-0 text-white">{{ $employees->count() }}</div>
        </div>
    </div>
    <div class="col-md-4 mb-2">
        <div class="glass-card p-3 border-start border-success border-4">
            <div class="text-white-50 small fw-bold text-uppercase">Monthly Budget</div>
            <div class="h4 fw-bold mb-0 text-white">Rs. {{ number_format($employees->sum('salary')) }}</div>
        </div>
    </div>
    <div class="col-md-4 mb-2">
        <div class="glass-card p-3 border-start border-warning border-4">
            <div class="text-white-50 small fw-bold text-uppercase">Departments</div>
            <div class="h4 fw-bold mb-0 text-white">{{ $employees->unique('department')->count() }}</div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="text-white fw-bold mb-0">Employee List</h5>
    <a href="{{ route('employees.create') }}" class="btn btn-glass btn-sm px-4">+ Register New</a>
</div>

<div class="glass-card overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Employee Details</th>
                    <th>Role & Dept</th>
                    <th>Compensation</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $emp)
                <tr>
                    <td class="ps-4">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle bg-info text-dark d-flex align-items-center justify-content-center fw-bold me-3" style="width: 35px; height: 35px; font-size: 0.8rem;">
                                {{ substr($emp->name, 0, 1) }}
                            </div>
                            <div>
                                <div class="fw-bold text-white">{{ $emp->name }}</div>
                                <div class="small text-white-50" style="font-size: 0.75rem;">{{ $emp->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="text-white small fw-bold">{{ $emp->department }}</div>
                        <span class="badge rounded-pill bg-secondary" style="font-size: 0.65rem;">{{ $emp->gender }}</span>
                    </td>
                    <td class="fw-bold text-info">Rs. {{ number_format($emp->salary) }}</td>
                    <td class="text-end pe-4">
                        <a href="{{ route('employees.edit', $emp) }}" class="btn btn-sm text-white border-0" style="background: rgba(255,255,255,0.1)">Edit</a>
                        <form action="{{ route('employees.destroy', $emp) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm text-danger border-0" style="background: rgba(255,75,75,0.1)">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center py-5 text-white-50">No records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection