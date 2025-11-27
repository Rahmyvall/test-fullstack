@extends('layouts.app')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h1 class="page-title mb-0">{{ $title }}</h1>
        </div>

        <div class="card-body">

            @if (!isset($patient))
                <div class="alert alert-warning">Patient not found.</div>
            @else
                <form action="{{ route('admin.patients.update', $patient->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Medical Record Number -->
                    <div class="mb-3">
                        <label class="form-label">Medical Record No</label>
                        <input type="text" name="medical_record_no" class="form-control"
                            value="{{ old('medical_record_no', $patient->medical_record_no ?? '') }}" required>
                        @error('medical_record_no')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Name -->
                    <div class="mb-3">
                        <label class="form-label">Patient Name</label>
                        <input type="text" name="name" class="form-control"
                            value="{{ old('name', $patient->name ?? '') }}" required>
                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- NIK -->
                    <div class="mb-3">
                        <label class="form-label">NIK</label>
                        <input type="text" name="nik" class="form-control"
                            value="{{ old('nik', optional($patient)->nik ?? '') }}">
                        @error('nik')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label class="form-label">Email (optional)</label>
                        <input type="email" name="email" class="form-control"
                            value="{{ old('email', optional($patient)->email ?? '') }}">
                        @error('email')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control"
                            value="{{ old('phone', optional($patient)->phone ?? '') }}">
                        @error('phone')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Visit Count -->
                    <div class="mb-3">
                        <label class="form-label">Visit Count</label>
                        <input type="number" name="visit_count" class="form-control"
                            value="{{ old('visit_count', $patient->visit_count ?? 0) }}" min="0">
                        @error('visit_count')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Update Patient</button>
                    <a href="{{ route('admin.patients.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            @endif

        </div>
    </div>
@endsection
