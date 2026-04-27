@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Payments</h2>
        <p class="text-muted mb-0">Track and process payment transactions</p>
    </div>
</div>

{{-- Summary Cards --}}
@php
    $totalRevenue = $payments->where('status', 'Paid')->sum('amount');
    $unpaidCount  = $payments->where('status', 'Unpaid')->count();
    $paidCount    = $payments->where('status', 'Paid')->count();
@endphp
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <p class="text-muted small mb-1">Total Revenue</p>
            <h4 class="fw-bold mb-0" style="color:var(--accent)">₱{{ number_format($totalRevenue, 2) }}</h4>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <p class="text-muted small mb-1">Paid</p>
            <h4 class="fw-bold mb-0 text-success">{{ $paidCount }}</h4>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <p class="text-muted small mb-1">Unpaid</p>
            <h4 class="fw-bold mb-0 text-danger">{{ $unpaidCount }}</h4>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <p class="text-muted small mb-1">Total Records</p>
            <h4 class="fw-bold mb-0">{{ $payments->count() }}</h4>
        </div>
    </div>
</div>

{{-- Table --}}
<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-custom align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">#</th>
                    <th>Customer</th>
                    <th>Service</th>
                    <th>Date</th>
                    <th class="text-end">Amount</th>
                    <th class="text-center">Method</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Paid At</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                <tr>
                    <td class="ps-4 text-muted small">{{ $payment->payment_id }}</td>
                    <td class="fw-semibold">{{ $payment->appointment->customer->full_name ?? '—' }}</td>
                    <td>{{ $payment->appointment->service->service_name ?? '—' }}</td>
                    <td class="small">
                        {{ \Carbon\Carbon::parse($payment->appointment->appointment_date ?? now())->format('M d, Y') }}
                    </td>
                    <td class="text-end fw-semibold" style="color:var(--accent)">
                        ₱{{ number_format($payment->amount, 2) }}
                    </td>
                    <td class="text-center">
                        <span class="badge bg-secondary bg-opacity-10 text-secondary fw-normal">
                            {{ $payment->payment_method }}
                        </span>
                    </td>
                    <td class="text-center">
                        <span class="px-2 py-1 rounded-2 small fw-medium
                            {{ $payment->status === 'Paid'
                                ? 'bg-success bg-opacity-10 text-success'
                                : 'bg-danger bg-opacity-10 text-danger' }}">
                            {{ $payment->status }}
                        </span>
                    </td>
                    <td class="text-center small">
                        @if($payment->paid_at)
                            {{ \Carbon\Carbon::parse($payment->paid_at)->format('M d, Y h:i A') }}
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td class="text-end pe-4">
                        <button class="btn btn-sm btn-outline-secondary"
                                data-bs-toggle="modal" data-bs-target="#processPaymentModal"
                                data-payment-id="{{ $payment->payment_id }}"
                                data-status="{{ $payment->status }}"
                                data-method="{{ $payment->payment_method }}"
                                data-customer="{{ $payment->appointment->customer->full_name ?? '' }}"
                                data-amount="{{ number_format($payment->amount, 2) }}"
                                title="Process Payment">
                            <i class="fas fa-credit-card"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-5 text-muted">
                        <i class="fas fa-credit-card fa-2x mb-2 d-block"></i>No payment records yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Process Payment Modal --}}
<div class="modal fade" id="processPaymentModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="processPaymentForm" action="" method="POST" class="modal-content rounded-4 border-0 shadow">
            @csrf @method('PATCH')
            <div class="modal-header border-0">
                <h5 class="fw-bold"><i class="fas fa-credit-card me-2"></i>Process Payment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="p-3 rounded-3 mb-3" style="background:#fdf2f8;">
                    <p class="mb-0 small text-muted">Customer</p>
                    <p class="fw-bold mb-1" id="payCustomerName"></p>
                    <p class="mb-0 small text-muted">Amount Due</p>
                    <p class="fw-bold mb-0" style="color:var(--accent); font-size:1.25rem;" id="payAmount"></p>
                </div>
                <div class="mb-3">
                    <label class="form-label">Payment Method</label>
                    <select name="payment_method" id="payMethod" class="form-select" required>
                        <option value="Cash">Cash</option>
                        <option value="GCash">GCash</option>
                        <option value="Card">Card</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label">Payment Status</label>
                    <select name="status" id="payStatus" class="form-select" required>
                        <option value="Unpaid">Unpaid</option>
                        <option value="Paid">Paid</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary-custom flex-grow-1">Confirm Payment</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('processPaymentModal').addEventListener('show.bs.modal', function(e) {
        const btn = e.relatedTarget;
        document.getElementById('payCustomerName').textContent = btn.dataset.customer;
        document.getElementById('payAmount').textContent       = '₱' + btn.dataset.amount;
        document.getElementById('payMethod').value             = btn.dataset.method;
        document.getElementById('payStatus').value             = btn.dataset.status;
        document.getElementById('processPaymentForm').action   = `/payments/${btn.dataset.paymentId}`;
    });
</script>
@endpush
@endsection