@extends('layouts.app')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h1 class="page-title mb-0">{{ $title }}</h1>
        </div>

        <div class="card-body">

            @if (!isset($visit))
                <div class="alert alert-warning">Visit not found.</div>
            @else
                <form action="{{ route('admin.visits.update', $visit->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Patient -->
                    <div class="mb-3">
                        <label class="form-label">Patient</label>
                        <select name="patient_id" class="form-control @error('patient_id') is-invalid @enderror" required>
                            <option value="">-- Select Patient --</option>
                            @foreach ($patients as $patient)
                                <option value="{{ $patient->id }}"
                                    {{ old('patient_id', $visit->patient_id) == $patient->id ? 'selected' : '' }}>
                                    {{ $patient->name }} (RM: {{ $patient->medical_record_no }})
                                </option>
                            @endforeach
                        </select>
                        @error('patient_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Note -->
                    <div class="mb-3">
                        <label class="form-label">Note (optional)</label>
                        <textarea name="note" class="form-control @error('note') is-invalid @enderror" rows="3">{{ old('note', $visit->note) }}</textarea>
                        @error('note')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Update Visit</button>
                    <a href="{{ route('admin.visits.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            @endif

        </div>
    </div>
@endsection
