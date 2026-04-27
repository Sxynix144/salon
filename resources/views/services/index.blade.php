@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Services</h2>
        <p class="text-muted mb-0">Manage salon and nail services</p>
    </div>
    <button class="btn-primary-custom btn" data-bs-toggle="modal" data-bs-target="#addServiceModal">
        <i class="fas fa-plus"></i> Add Service
    </button>
</div>

{{-- Summary --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <p class="text-muted small mb-1">Total Services</p>
            <h4 class="fw-bold mb-0">{{ $services->count() }}</h4>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <p class="text-muted small mb-1">Avg. Price</p>
            <h4 class="fw-bold mb-0" style="color:var(--accent)">
                ₱{{ $services->count() ? number_format($services->avg('price'), 2) : '0.00' }}
            </h4>
        </div>
    </div>
</div>

{{-- Table --}}
<div class="card border-0 shadow-sm rounded-4">
    <div class="p-3 border-bottom">
        <div class="position-relative" style="width:260px;">
            <i class="fas fa-search position-absolute top-50 translate-middle-y ms-3 text-muted"></i>
            <input type="text" id="searchInput" class="form-control ps-5 rounded-pill" placeholder="Search services...">
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-custom align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">#</th>
                    <th>Service Name</th>
                    <th>Duration</th>
                    <th class="text-end">Price</th>
                    <th>Description</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody id="serviceTableBody">
                @forelse($services as $service)
                <tr class="service-row" data-name="{{ strtolower($service->service_name) }}">
                    <td class="ps-4 text-muted small">{{ $service->service_id }}</td>
                    <td class="fw-semibold">{{ $service->service_name }}</td>
                    <td>
                        <span class="badge bg-secondary bg-opacity-10 text-secondary fw-normal">
                            <i class="fas fa-clock me-1"></i>{{ $service->duration }}
                        </span>
                    </td>
                    <td class="text-end fw-semibold" style="color:var(--accent)">
                        ₱{{ number_format($service->price, 2) }}
                    </td>
                    <td class="text-muted small">{{ $service->description ?? '—' }}</td>
                    <td class="text-end pe-4">
                        <button class="btn btn-sm btn-outline-secondary me-1"
                                data-bs-toggle="modal" data-bs-target="#editServiceModal"
                                data-service-id="{{ $service->service_id }}"
                                data-service-name="{{ $service->service_name }}"
                                data-price="{{ $service->price }}"
                                data-duration="{{ $service->duration }}"
                                data-description="{{ $service->description }}"
                                title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger"
                                data-bs-toggle="modal" data-bs-target="#deleteServiceModal"
                                data-service-id="{{ $service->service_id }}"
                                data-service-name="{{ $service->service_name }}"
                                title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="fas fa-hand-sparkles fa-2x mb-2 d-block"></i>
                        No services yet. Add one to get started.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div id="noResults" class="text-center py-5 text-muted d-none">
        <i class="fas fa-search fa-2x mb-2 d-block"></i>No services match your search.
    </div>
</div>

{{-- Add Service Modal --}}
<div class="modal fade" id="addServiceModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('services.store') }}" method="POST" class="modal-content rounded-4 border-0 shadow">
            @csrf
            <div class="modal-header border-0">
                <h5 class="fw-bold"><i class="fas fa-plus me-2"></i>Add Service</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Service Name</label>
                    <input type="text" name="service_name" class="form-control" placeholder="e.g. Manicure, Gel Polish" required>
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label">Price</label>
                        <div class="input-group">
                            <span class="input-group-text">₱</span>
                            <input type="number" name="price" step="0.01" min="0" class="form-control" placeholder="0.00" required>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label">Duration</label>
                        <input type="text" name="duration" class="form-control" placeholder="e.g. 30 mins, 1 hour" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Optional description..."></textarea>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary-custom flex-grow-1">Add Service</button>
            </div>
        </form>
    </div>
</div>

{{-- Edit Service Modal --}}
<div class="modal fade" id="editServiceModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="editServiceForm" action="" method="POST" class="modal-content rounded-4 border-0 shadow">
            @csrf @method('PATCH')
            <div class="modal-header border-0">
                <h5 class="fw-bold"><i class="fas fa-edit me-2"></i>Edit Service</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Service Name</label>
                    <input type="text" name="service_name" id="editServiceName" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label">Price</label>
                        <div class="input-group">
                            <span class="input-group-text">₱</span>
                            <input type="number" name="price" id="editPrice" step="0.01" min="0" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label">Duration</label>
                        <input type="text" name="duration" id="editDuration" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" id="editDescription" class="form-control" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary-custom flex-grow-1">Save Changes</button>
            </div>
        </form>
    </div>
</div>

{{-- Delete Service Modal --}}
<div class="modal fade" id="deleteServiceModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <form id="deleteServiceForm" action="" method="POST" class="modal-content rounded-4 border-0 shadow">
            @csrf @method('DELETE')
            <div class="modal-header border-0">
                <h5 class="fw-bold text-danger"><i class="fas fa-trash me-2"></i>Delete Service</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <p class="mb-1">Are you sure you want to delete</p>
                <p class="fw-bold" id="deleteServiceName"></p>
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
    document.getElementById('editServiceModal').addEventListener('show.bs.modal', function(e) {
        const btn = e.relatedTarget;
        document.getElementById('editServiceName').value    = btn.dataset.serviceName;
        document.getElementById('editPrice').value          = btn.dataset.price;
        document.getElementById('editDuration').value       = btn.dataset.duration;
        document.getElementById('editDescription').value    = btn.dataset.description;
        document.getElementById('editServiceForm').action   = `/services/${btn.dataset.serviceId}`;
    });

    document.getElementById('deleteServiceModal').addEventListener('show.bs.modal', function(e) {
        const btn = e.relatedTarget;
        document.getElementById('deleteServiceName').textContent = btn.dataset.serviceName;
        document.getElementById('deleteServiceForm').action = `/services/${btn.dataset.serviceId}`;
    });

    const searchInput = document.getElementById('searchInput');
    searchInput.addEventListener('input', function() {
        const q = this.value.toLowerCase();
        let visible = 0;
        document.querySelectorAll('.service-row').forEach(row => {
            const match = row.dataset.name.includes(q);
            row.style.display = match ? '' : 'none';
            if (match) visible++;
        });
        document.getElementById('noResults').classList.toggle('d-none', visible > 0);
    });
</script>
@endpush
@endsection