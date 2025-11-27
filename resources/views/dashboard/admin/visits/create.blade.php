@extends('layouts.app')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h1 class="page-title mb-0">{{ $title ?? 'Create Visit' }}</h1>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.visits.store') }}" method="POST">
                @csrf

                <!-- Patient -->
                <div class="mb-3">
                    <label class="form-label">Patient</label>
                    <select name="patient_id" class="form-control @error('patient_id') is-invalid @enderror" required>
                        <option value="">-- Select Patient --</option>
                        @foreach ($patients as $patient)
                            <option value="{{ $patient->id }}" {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                                {{ $patient->name }} (RM: {{ $patient->medical_record_no }})
                            </option>
                        @endforeach
                    </select>
                    @error('patient_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Note -->
                <div class="mb-3">
                    <label class="form-label">Note (optional)</label>
                    <textarea name="note" class="form-control @error('note') is-invalid @enderror" rows="3">{{ old('note') }}</textarea>
                    @error('note')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Buttons -->
                <button type="submit" class="btn btn-primary">Create Visit</button>
                <a href="{{ route('admin.visits.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
@endsection
