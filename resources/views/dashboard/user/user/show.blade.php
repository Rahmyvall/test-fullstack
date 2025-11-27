@extends('layouts.app')

@section('content')
    <style>
        /* Print style */
        @media print {
            body * {
                visibility: hidden;
            }

            #printableArea,
            #printableArea * {
                visibility: visible;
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
                border-collapse: collapse;
            }

            th,
            td {
                border: 1px solid #ddd;
                padding: 8px;
            }

            th {
                background-color: #f3f3f3;
                text-align: left;
            }
        }
    </style>

    <div class="card shadow-sm">
        <!-- Header -->
        <div class="card-header d-flex justify-content-between align-items-center">
            <h1 class="page-title mb-0">{{ $title }}</h1>
            <div class="d-flex gap-2">
                <!-- Edit Icon Button -->
                <a href="{{ route('user.users.index') }}" class="btn btn-outline-secondary btn-sm" title="Back">
                    <i class="bi bi-arrow-left"></i>
                </a>

                <!-- Print Icon Button -->
                <button onclick="window.print()" class="btn btn-outline-success btn-sm" title="Print">
                    <i class="bi bi-printer"></i>
                </button>
            </div>
        </div>

        <!-- Body -->
        <div class="card-body" id="printableArea">
            <div class="row mb-3">
                <div class="col-md-3 text-center">
                    <img src="{{ $user->avatar_url }}" alt="Avatar" class="rounded-circle mb-3" width="250"
                        height="250">
                </div>
                <div class="col-md-9">
                    <table class="table table-borderless">
                        <tr>
                            <th>Name</th>
                            <td>{{ $user->name }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $user->email }}</td>
                        </tr>
                        <tr>
                            <th>Role</th>
                            <td>{{ $user->role->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <span class="badge {{ $user->status == 'active' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ ucfirst($user->status) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Created At</th>
                            <td>{{ $user->created_at->format('d M Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Updated At</th>
                            <td>{{ $user->updated_at->format('d M Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
