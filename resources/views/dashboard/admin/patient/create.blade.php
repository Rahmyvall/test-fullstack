@extends('layouts.app')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h1 class="page-title mb-0">{{ $title ?? 'Create Patient' }}</h1>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.patients.store') }}" method="POST">
                @csrf

                <!-- Medical Record No (auto generated) -->
                <div class="mb-3">
                    <label class="form-label">Medical Record No</label>
                    <input type="text" class="form-control" value="Auto Generated" readonly>
                </div>

                <!-- Name -->
                <div class="mb-3">
                    <label class="form-label">Patient Name</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- NIK -->
                <div class="mb-3">
                    <label class="form-label">NIK</label>
                    <input type="text" name="nik" class="form-control @error('nik') is-invalid @enderror"
                        value="{{ old('nik') }}">
                    @error('nik')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label">Email (optional)</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email') }}">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Phone -->
                <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                        value="{{ old('phone') }}">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Visit Count -->
                <div class="mb-3">
                    <label class="form-label">Visit Count</label>
                    <input type="number" name="visit_count" class="form-control @error('visit_count') is-invalid @enderror"
                        value="{{ old('visit_count', 1) }}" min="1" required>
                    @error('visit_count')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>


                <!-- Buttons -->
                <button type="submit" class="btn btn-primary">Create Patient</button>
                <a href="{{ route('admin.patients.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
@endsection
