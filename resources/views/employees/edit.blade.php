@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card glass-card p-4">
            <h2 class="text-white-header mb-4 text-warning">Edit Employee</h2>
            
            <form method="POST" action="{{ route('employees.update', $employee) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label text-white-body">Full Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $employee->name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label text-white-body d-block">Gender</label>
                    <div class="gender-toggle">
                        <input type="radio" name="gender" id="edit_male" value="Male" {{ old('gender', $employee->gender)=='Male'?'checked':'' }} required>
                        <label for="edit_male">Male</label>

                        <input type="radio" name="gender" id="edit_female" value="Female" {{ old('gender', $employee->gender)=='Female'?'checked':'' }}>
                        <label for="edit_female">Female</label>

                        <input type="radio" name="gender" id="edit_other" value="Other" {{ old('gender', $employee->gender)=='Other'?'checked':'' }}>
                        <label for="edit_other">Other</label>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label text-white-body">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $employee->email) }}" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-white-body">Department</label>
                        <input type="text" name="department" class="form-control" value="{{ old('department', $employee->department) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-white-body">Salary (PKR)</label>
                        <input type="number" name="salary" class="form-control" value="{{ old('salary', $employee->salary) }}" required>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-glass flex-grow-1 py-3 fw-bold">Update Profile</button>
                    <a href="{{ route('employees.index') }}" class="btn btn-outline-light py-3 px-4">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection