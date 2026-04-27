@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Appointments</h2>
        <p class="text-muted mb-0">Manage bookings and schedules</p>
    </div>
    <button class="btn-primary-custom btn" data-bs-toggle="modal" data-bs-target="#addAppointmentModal">
        <i class="fas fa-plus"></i> Book Appointment
    </button>
</div>

{{-- Summary Cards --}}
<div class="row g-3 mb-4">
    @php
        $pending   = $appointments->where('status', 'Pending')->count();
        $confirmed = $appointments->where('status', 'Confirmed')->count();
        $completed = $appointments->where('status', 'Completed')->count();
        $cancelled = $appointments->where('status', 'Cancelled')->count();
    @endphp
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <p class="text-muted small mb-1">Total</p>
            <h4 class="fw-bold mb-0">{{ $appointments->count() }}</h4>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <p class="text-muted small mb-1">Pending</p>
            <h4 class="fw-bold mb-0 text-warning">{{ $pending }}</h4>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <p class="text-muted small mb-1">Confirmed</p>
            <h4 class="fw-bold mb-0 text-info">{{ $confirmed }}</h4>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <p class="text-muted small mb-1">Completed</p>
            <h4 class="fw-bold mb-0 text-success">{{ $completed }}</h4>
        </div>
    </div>
</div>

{{-- Table --}}
<div class="card border-0 shadow-sm rounded-4">
    <div class="p-3 border-bottom">
        <div class="position-relative" style="width:260px;">
            <i class="fas fa-search position-absolute top-50 translate-middle-y ms-3 text-muted"></i>
            <input type="text" id="searchInput" class="form-control ps-5 rounded-pill" placeholder="Search appointments...">
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-custom align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">#</th>
                    <th>Customer</th>
                    <th>Contact</th>
                    <th>Service</th>
                    <th>Date & Time</th>
                    <th class="text-end">Price</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Payment</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody id="aptTableBody">
                @forelse($appointments as $apt)
                @php
                    $sc = match($apt->status) {
                        'Pending'   => 'bg-warning bg-opacity-10 text-warning',
                        'Confirmed' => 'bg-info bg-opacity-10 text-info',
                        'Completed' => 'bg-success bg-opacity-10 text-success',
                        'Cancelled' => 'bg-danger bg-opacity-10 text-danger',
                        default     => 'bg-secondary bg-opacity-10 text-secondary',
                    };
                @endphp
                <tr class="apt-row" data-name="{{ strtolower($apt->customer->full_name ?? '') }} {{ strtolower($apt->service->service_name ?? '') }}">
                    <td class="ps-4 text-muted small">{{ $apt->appointment_id }}</td>
                    <td class="fw-semibold">{{ $apt->customer->full_name ?? '—' }}</td>
                    <td class="text-muted small">{{ $apt->customer->contact ?? '—' }}</td>
                    <td>{{ $apt->service->service_name ?? '—' }}</td>
                    <td>
                        <div class="small">{{ \Carbon\Carbon::parse($apt->appointment_date)->format('M d, Y') }}</div>
                        <small class="text-muted">{{ \Carbon\Carbon::parse($apt->appointment_time)->format('h:i A') }}</small>
                    </td>
                    <td class="text-end fw-semibold" style="color:var(--accent)">
                        ₱{{ number_format($apt->service->price ?? 0, 2) }}
                    </td>
                    <td class="text-center">
                        <span class="px-2 py-1 rounded-2 small fw-medium {{ $sc }}">{{ $apt->status }}</span>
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
                    <td class="text-end pe-4">
                        <button class="btn btn-sm btn-outline-secondary me-1"
                                data-bs-toggle="modal" data-bs-target="#editAppointmentModal"
                                data-apt-id="{{ $apt->appointment_id }}"
                                data-service-id="{{ $apt->service_id }}"
                                data-date="{{ $apt->appointment_date }}"
                                data-time="{{ $apt->appointment_time }}"
                                data-status="{{ $apt->status }}"
                                data-notes="{{ $apt->notes }}"
                                title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger"
                                data-bs-toggle="modal" data-bs-target="#deleteAptModal"
                                data-apt-id="{{ $apt->appointment_id }}"
                                data-customer="{{ $apt->customer->full_name ?? '' }}"
                                title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-5 text-muted">
                        <i class="fas fa-calendar fa-2x mb-2 d-block"></i>No appointments yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div id="noResults" class="text-center py-5 text-muted d-none">
        <i class="fas fa-search fa-2x mb-2 d-block"></i>No appointments match your search.
    </div>
</div>

{{-- Add Appointment Modal --}}
<div class="modal fade" id="addAppointmentModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('appointments.store') }}" method="POST" class="modal-content rounded-4 border-0 shadow">
            @csrf
            <div class="modal-header border-0">
                <h5 class="fw-bold"><i class="fas fa-calendar-plus me-2"></i>Book Appointment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small fw-semibold mb-3">CUSTOMER DETAILS</p>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label">First Name</label>
                        <input type="text" name="first_name" class="form-control" placeholder="First name" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label">Last Name</label>
                        <input type="text" name="last_name" class="form-control" placeholder="Last name" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label">Contact Number</label>
                        <input type="text" name="contact" class="form-control" placeholder="09xxxxxxxxx" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label">Email <span class="text-muted">(optional)</span></label>
                        <input type="email" name="email" class="form-control" placeholder="email@example.com">
                    </div>
                </div>
                <hr>
                <p class="text-muted small fw-semibold mb-3">APPOINTMENT DETAILS</p>
                <div class="row">
                    <div class="col-12 mb-3">
                        <label class="form-label">Service</label>
                        <select name="service_id" class="form-select" required>
                            <option value="">Select Service</option>
                            @foreach($services as $service)
                                <option value="{{ $service->service_id }}">
                                    {{ $service->service_name }} — ₱{{ number_format($service->price, 2) }} ({{ $service->duration }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" name="appointment_date" class="form-control"
                               min="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label">Time</label>
                        <input type="time" name="appointment_time" class="form-control" required>
                    </div>
                    <div class="col-12 mb-2">
                        <label class="form-label">Notes <span class="text-muted">(optional)</span></label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Any special requests..."></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary-custom flex-grow-1">Book Appointment</button>
            </div>
        </form>
    </div>
</div>

{{-- Edit Appointment Modal --}}
<div class="modal fade" id="editAppointmentModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="editAptForm" action="" method="POST" class="modal-content rounded-4 border-0 shadow">
            @csrf @method('PATCH')
            <div class="modal-header border-0">
                <h5 class="fw-bold"><i class="fas fa-edit me-2"></i>Edit Appointment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Service</label>
                    <select name="service_id" id="editAptService" class="form-select" required>
                        @foreach($services as $service)
                            <option value="{{ $service->service_id }}">
                                {{ $service->service_name }} — ₱{{ number_format($service->price, 2) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" name="appointment_date" id="editAptDate" class="form-control" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label">Time</label>
                        <input type="time" name="appointment_time" id="editAptTime" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" id="editAptStatus" class="form-select" required>
                        <option value="Pending">Pending</option>
                        <option value="Confirmed">Confirmed</option>
                        <option value="Completed">Completed</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" id="editAptNotes" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary-custom flex-grow-1">Save Changes</button>
            </div>
        </form>
    </div>
</div>

{{-- Delete Modal --}}
<div class="modal fade" id="deleteAptModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <form id="deleteAptForm" action="" method="POST" class="modal-content rounded-4 border-0 shadow">
            @csrf @method('DELETE')
            <div class="modal-header border-0">
                <h5 class="fw-bold text-danger"><i class="fas fa-trash me-2"></i>Delete Appointment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <p class="mb-1">Delete appointment for</p>
                <p class="fw-bold" id="deleteAptCustomer"></p>
                <small class="text-muted">This cannot be undone.</small>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary flex-grow-1" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger flex-grow-1">Delete</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('editAppointmentModal').addEventListener('show.bs.modal', function(e) {
        const btn = e.relatedTarget;
        document.getElementById('editAptService').value = btn.dataset.serviceId;
        document.getElementById('editAptDate').value    = btn.dataset.date;
        document.getElementById('editAptTime').value    = btn.dataset.time;
        document.getElementById('editAptStatus').value  = btn.dataset.status;
        document.getElementById('editAptNotes').value   = btn.dataset.notes;
        document.getElementById('editAptForm').action   = `/appointments/${btn.dataset.aptId}`;
    });

    document.getElementById('deleteAptModal').addEventListener('show.bs.modal', function(e) {
        const btn = e.relatedTarget;
        document.getElementById('deleteAptCustomer').textContent = btn.dataset.customer;
        document.getElementById('deleteAptForm').action = `/appointments/${btn.dataset.aptId}`;
    });

    const searchInput = document.getElementById('searchInput');
    searchInput.addEventListener('input', function() {
        const q = this.value.toLowerCase();
        let visible = 0;
        document.querySelectorAll('.apt-row').forEach(row => {
            const match = row.dataset.name.includes(q);
            row.style.display = match ? '' : 'none';
            if (match) visible++;
        });
        document.getElementById('noResults').classList.toggle('d-none', visible > 0);
    });
</script>
@endpush
@endsection