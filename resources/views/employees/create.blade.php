@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card glass-card p-4">
            <h2 class="text-white mb-4 fw-bold">Register Employee</h2>
            
            <form method="POST" action="{{ route('employees.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label text-white">Full Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label text-white d-block">Gender Selection</label>
                    <div class="gender-toggle">
                        <input type="radio" name="gender" id="male" value="Male" {{ old('gender')=='Male'?'checked':'' }} required>
                        <label for="male">Male</label>

                        <input type="radio" name="gender" id="female" value="Female" {{ old('gender')=='Female'?'checked':'' }}>
                        <label for="female">Female</label>

                        <input type="radio" name="gender" id="other" value="Other" {{ old('gender')=='Other'?'checked':'' }}>
                        <label for="other">Other</label>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label text-white">Email Address</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-white">Department</label>
                        <input type="text" name="department" class="form-control" value="{{ old('department') }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-white">Salary (PKR)</label>
                        <input type="number" name="salary" class="form-control" value="{{ old('salary') }}" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-glass w-100 py-3 mt-3 fw-bold">Register Now</button>
                <a href="{{ route('employees.index') }}" class="btn btn-link w-100 text-white-50 mt-2">Back to List</a>
            </form>
        </div>
    </div>
</div>
@endsection