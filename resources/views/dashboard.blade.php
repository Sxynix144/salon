@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Dashboard</h2>
        <p class="text-muted mb-0">Welcome back! Here's today's overview.</p>
    </div>
</div>

{{-- Summary Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <p class="text-muted small mb-1">Total Appointments</p>
            <h4 class="fw-bold mb-0">{{ $totalAppointments }}</h4>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <p class="text-muted small mb-1">Pending</p>
            <h4 class="fw-bold mb-0 text-warning">{{ $pendingCount }}</h4>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <p class="text-muted small mb-1">Completed</p>
            <h4 class="fw-bold mb-0 text-success">{{ $completedCount }}</h4>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <p class="text-muted small mb-1">Total Revenue</p>
            <h4 class="fw-bold mb-0" style="color:var(--accent)">₱{{ number_format($totalRevenue, 2) }}</h4>
        </div>
    </div>
</div>

{{-- Recent Appointments --}}
<div class="card border-0 shadow-sm rounded-4">
    <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0">Recent Appointments</h6>
        <a href="{{ route('appointments.index') }}" class="btn-outline-custom btn btn-sm">View All</a>
    </div>
    <div class="table-responsive">
        <table class="table table-custom align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Customer</th>
                    <th>Service</th>
                    <th>Date & Time</th>
                    <th>Price</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Payment</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentAppointments as $apt)
                <tr>
                    <td class="ps-4 fw-semibold">{{ $apt->customer->full_name ?? '—' }}</td>
                    <td>{{ $apt->service->service_name ?? '—' }}</td>
                    <td>
                        <div class="small">{{ \Carbon\Carbon::parse($apt->appointment_date)->format('M d, Y') }}</div>
                        <small class="text-muted">{{ \Carbon\Carbon::parse($apt->appointment_time)->format('h:i A') }}</small>
                    </td>
                    <td>₱{{ number_format($apt->service->price ?? 0, 2) }}</td>
                    <td class="text-center">
                        @php
                            $sc = match($apt->status) {
                                'Pending'   => 'bg-warning',
                                'Confirmed' => 'bg-info',
                                'Completed' => 'bg-success',
                                'Cancelled' => 'bg-danger',
                                default     => 'bg-secondary',
                            };
                        @endphp
                        <span class="badge {{ $sc }} bg-opacity-75">{{ $apt->status }}</span>
                    </td>
                    <td class="text-center">
                        @if($apt->payment)
                            <span class="badge {{ $apt->payment->status === 'Paid' ? 'bg-success' : 'bg-danger' }} bg-opacity-75">
                                {{ $apt->payment->status }}
                            </span>
                        @else
                            <span class="text-muted small">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="fas fa-calendar fa-2x mb-2 d-block"></i>No appointments yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection