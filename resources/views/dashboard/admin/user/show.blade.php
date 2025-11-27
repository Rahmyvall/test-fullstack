@extends('layouts.app')

@section('content')
    <style>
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
                <!-- Edit Button -->
                <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-outline-primary btn-sm" title="Edit">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-pencil" viewBox="0 0 16 16">
                        <path
                            d="M12.146.854a.5.5 0 0 1 .708 0l2.292 2.292a.5.5 0 0 1 0 .708l-9.792 9.792a.5.5 0 0 1-.168.11l-4 1.5a.5.5 0 0 1-.65-.65l1.5-4a.5.5 0 0 1 .11-.168l9.792-9.792zM11.207 2L3 10.207V13h2.793L14 4.793 11.207 2z" />
                    </svg>
                </a>

                <!-- Print Button -->
                <button onclick="window.print()" class="btn btn-outline-success btn-sm" title="Print">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-printer" viewBox="0 0 16 16">
                        <path d="M2 7a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v4h1V7a2 2 0 0 0-2-2H2a2 2 0 0 0-2 2v4h1V7z" />
                        <path
                            d="M0 12a2 2 0 0 0 2 2h1v-3H2a1 1 0 0 0-1 1v0zM14 14h-1v-3h1a1 1 0 0 1 1 1v2a0 0 0 0 1-0 0z" />
                        <path d="M5 10h6v4H5v-4z" />
                    </svg>
                </button>

                <!-- Back Button -->
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm" title="Back">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-arrow-left" viewBox="0 0 16 16">
                        <path fill-rule="evenodd"
                            d="M5.854 4.146a.5.5 0 0 0-.708.708L8.293 8l-3.147 3.146a.5.5 0 0 0 .708.708l3.5-3.5a.5.5 0 0 0 0-.708l-3.5-3.5z" />
                    </svg>
                </a>
            </div>
        </div>

        <!-- Body -->
        <div class="card-body" id="printableArea">
            <div class="row mb-3">
                <div class="col-md-3 text-center">
                    <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('default-avatar.png') }}"
                        alt="Avatar" class="rounded-circle mb-3" width="250" height="250">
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
