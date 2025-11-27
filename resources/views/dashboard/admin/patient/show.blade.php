@extends('layouts.app')

@section('content')
    <style>
        /* ====== PRINT STYLE ====== */
        @media print {
            body * {
                visibility: hidden;
            }

            #printableArea,
            #printableArea * {
                visibility: visible !important;
            }

            #printableArea {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }

            .btn,
            .card-header {
                display: none !important;
            }

            table {
                width: 100%;
                border-collapse: collapse !important;
            }

            th,
            td {
                border: 1px solid #ccc !important;
                padding: 8px !important;
            }

            th {
                background: #f7f7f7 !important;
            }
        }
    </style>

    <div class="card shadow-sm">

        <!-- Header -->
        <div class="card-header d-flex justify-content-between align-items-center bg-white">
            <h4 class="mb-0 fw-bold">
                <i class="bi bi-person-lines-fill me-1"></i> {{ $title }}
            </h4>

            <div class="d-flex gap-2">

                <!-- Edit -->
                <a href="{{ route('admin.patients.edit', $patient->id) }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-pencil"></i> Edit
                </a>

                <!-- Print -->
                <button onclick="window.print()" class="btn btn-outline-success btn-sm">
                    <i class="bi bi-printer"></i> Print
                </button>

                <!-- Back -->
                <a href="{{ route('admin.patients.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i> Back
                </a>

            </div>
        </div>

        <!-- Body -->
        <div class="card-body" id="printableArea">

            <h5 class="fw-bold mb-3">Patient Information</h5>

            <table class="table info-table">

                <tr>
                    <th>Medical Record No</th>
                    <td>{{ $patient->medical_record_no ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Name</th>
                    <td>{{ $patient->name ?? '-' }}</td>
                </tr>

                <tr>
                    <th>NIK</th>
                    <td>{{ $patient->nik ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td>{{ $patient->email ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Phone</th>
                    <td>{{ $patient->phone ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Total Visits</th>
                    <td>{{ $patient->visit_count ?? 0 }}</td>
                </tr>

                <tr>
                    <th>Created At</th>
                    <td>{{ optional($patient->created_at)->format('d M Y H:i') }}</td>
                </tr>

                <tr>
                    <th>Updated At</th>
                    <td>{{ optional($patient->updated_at)->format('d M Y H:i') }}</td>
                </tr>

            </table>

        </div>
    </div>
@endsection
