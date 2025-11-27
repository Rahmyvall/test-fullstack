@extends('layouts.app')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h1 class="page-title mb-0">{{ $title }}</h1>
            <a href="{{ route('admin.patients.create') }}" class="btn btn-primary">Add Patient +</a>
        </div>

        <div class="card-body">
            <!-- Search -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <form class="d-flex" method="GET" action="{{ route('admin.patients.index') }}">
                        <input type="text" class="form-control me-2" name="search"
                            placeholder="Search patient name / RM..." value="{{ request('search') }}">
                        <button type="submit" class="btn btn-secondary">Filter</button>
                    </form>
                </div>
            </div>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>RM Number</th>
                            <th>Name</th>
                            <th>NIK</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Visit Count</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($patients as $patient)
                            <tr>
                                <td>{{ $loop->iteration + ($patients->currentPage() - 1) * $patients->perPage() }}</td>
                                <td>{{ $patient->medical_record_no }}</td>
                                <td>{{ $patient->name }}</td>
                                <td>{{ $patient->nik ?? '-' }}</td>
                                <td>{{ $patient->email ?? '-' }}</td>
                                <td>{{ $patient->phone ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-info">{{ $patient->visit_count }}</span>
                                </td>
                                <td>{{ optional($patient->created_at)->format('d M Y') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <!-- View -->
                                        <a href="{{ route('admin.patients.show', $patient->id) }}"
                                            class="btn btn-sm btn-outline-info" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        <!-- Edit -->
                                        <a href="{{ route('admin.patients.edit', $patient->id) }}"
                                            class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <!-- Add Visit / Buat Kunjungan -->
                                        <form action="{{ route('admin.patients.incrementVisit', $patient->id) }}"
                                            method="POST" class="d-inline" title="Add Visit">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-success">
                                                <i class="bi bi-plus"></i>
                                            </button>
                                        </form>

                                        <!-- Delete -->
                                        <form action="{{ route('admin.patients.destroy', $patient->id) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete this patient?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted">No patients found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-end mt-3">
                {{ $patients->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection
