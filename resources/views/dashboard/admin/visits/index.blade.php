@extends('layouts.app')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h1 class="page-title mb-0">{{ $title ?? 'Visits' }}</h1>
            <a href="{{ route('admin.visits.create') }}" class="btn btn-primary">Add Visit +</a>
        </div>

        <div class="card-body">
            <!-- Search -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <form class="d-flex" method="GET" action="{{ route('admin.visits.index') }}">
                        <input type="text" class="form-control me-2" name="search"
                            placeholder="Search note / patient name..." value="{{ request('search') }}">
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
                            <th>Patient Name</th>
                            <th>Note</th>
                            <th>Created At</th>
                            <th>Updated At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($visits as $index => $visit)
                            <tr>
                                <td>{{ $index + 1 + (($visits->currentPage() - 1) * $visits->perPage() ?? 0) }}</td>
                                <td>{{ $visit->patient_id }}</td>
                                <td>{{ $visit->note ?? '-' }}</td>
                                <td>{{ optional($visit->created_at)->format('d M Y H:i') }}</td>
                                <td>{{ optional($visit->updated_at)->format('d M Y H:i') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <!-- Edit -->
                                        <a href="{{ route('admin.visits.edit', $visit->id) }}"
                                            class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <!-- Delete -->
                                        <form action="{{ route('admin.visits.destroy', $visit->id) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete this visit?')">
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
                                <td colspan="6" class="text-center text-muted">No visits found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if (method_exists($visits, 'links'))
                <div class="d-flex justify-content-end mt-3">
                    {{ $visits->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
@endsection
