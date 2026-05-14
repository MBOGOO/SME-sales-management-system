@extends('layouts.app')
@section('title', 'Roles & Permissions')
@section('page-title', 'Roles & Permissions Matrix')

@push('styles')
<style>
    .perm-table-wrapper {
        overflow-x: auto;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,.07);
    }

    #permMatrix {
        border-collapse: separate;
        border-spacing: 0;
        min-width: 100%;
        font-size: 13px;
    }

    #permMatrix thead th {
        position: sticky;
        top: 0;
        z-index: 10;
        background: #1e2a3a;
        color: #fff;
        white-space: nowrap;
        padding: 14px 18px;
        text-align: center;
        border-right: 1px solid #2d3f54;
    }

    #permMatrix thead th:first-child {
        text-align: left;
        position: sticky;
        left: 0;
        z-index: 20;
        background: #151e2b;
        min-width: 240px;
    }

    .module-header td {
        background: #f0f4ff;
        font-weight: 700;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .8px;
        color: #3b4dab;
        padding: 8px 16px;
        border-bottom: 1px solid #d9e2ff;
        border-top: 2px solid #c5d0f7;
    }

    .module-header td:first-child {
        position: sticky;
        left: 0;
        z-index: 5;
        background: #f0f4ff;
    }

    #permMatrix tbody tr.perm-row:hover {
        background: #f8faff;
    }

    #permMatrix tbody td:first-child {
        position: sticky;
        left: 0;
        background: #fff;
        z-index: 4;
        border-right: 2px solid #e9ecef;
        padding: 10px 16px;
        font-weight: 500;
        min-width: 240px;
    }

    #permMatrix tbody tr.perm-row:hover td:first-child {
        background: #f8faff;
    }

    #permMatrix tbody td.checkbox-cell {
        text-align: center;
        padding: 8px 20px;
        border-right: 1px solid #f0f2f5;
        vertical-align: middle;
    }

    .perm-check {
        width: 20px;
        height: 20px;
        cursor: pointer;
        accent-color: #0d6efd;
        border-radius: 4px;
    }

    .perm-check:disabled {
        opacity: .5;
        cursor: not-allowed;
    }

    .role-header-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .3px;
    }

    .saving-dot {
        display: inline-block;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #ffc107;
        margin-left: 6px;
        animation: pulse 1s infinite;
    }

    @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.3} }

    .role-admin { background: #dc3545; }
    .role-manager { background: #0d6efd; }
    .role-cashier { background: #198754; }
    .role-inventory { background: #fd7e14; }

    .mod-icon { font-size: 14px; margin-right: 6px; }

    #saveBar {
        position: fixed; bottom: 0; left: 260px; right: 0;
        background: #fff; border-top: 2px solid #0d6efd;
        padding: 12px 24px;
        display: flex; align-items: center; justify-content: space-between;
        z-index: 999;
        box-shadow: 0 -4px 20px rgba(0,0,0,.1);
        transform: translateY(100%);
        transition: transform .3s;
    }

    #saveBar.visible { transform: translateY(0); }
</style>
@endpush

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-start mb-4 gap-3">
    <div>
        <p class="text-muted mb-0">
            Control exactly what each role can do.
            <span class="badge bg-info text-dark ms-1">{{ $permissions->count() }} permissions</span>
        </p>
    </div>

    <div class="d-flex gap-2 flex-wrap">
        <button class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#copyModal">
            <i class="bi bi-clipboard me-1"></i>Copy Role
        </button>
        <button class="btn btn-outline-warning btn-sm" data-bs-toggle="modal" data-bs-target="#resetModal">
            <i class="bi bi-arrow-counterclockwise me-1"></i>Reset Defaults
        </button>
        <button class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#addPermModal">
            <i class="bi bi-plus-circle me-1"></i>Add Permission
        </button>
    </div>
</div>

<div class="row g-3 mb-4">
    @php
        $roleColors = [
            'admin' => ['bg'=>'danger', 'icon'=>'bi-shield-fill-check'],
            'manager' => ['bg'=>'primary', 'icon'=>'bi-person-badge'],
            'cashier' => ['bg'=>'success', 'icon'=>'bi-cash-coin'],
            'inventory_staff' => ['bg'=>'warning', 'icon'=>'bi-boxes'],
        ];
        $totalPerms = $permissions->count();
    @endphp

    @foreach($roles as $roleKey => $roleLabel)
    @php
        $count = count($assigned[$roleKey] ?? []);
        $pct = $totalPerms > 0 ? round(($count / $totalPerms) * 100) : 0;
        $color = $roleColors[$roleKey];
    @endphp
    <div class="col-6 col-md-3">
        <div class="card text-center py-3">
            <div class="stat-icon bg-{{ $color['bg'] }} bg-opacity-10 text-{{ $color['bg'] }} mx-auto mb-2">
                <i class="bi {{ $color['icon'] }}"></i>
            </div>
            <div class="fw-bold">{{ $roleLabel }}</div>
            <div class="fs-3 fw-bold text-{{ $color['bg'] }}" id="count-{{ $roleKey }}">{{ $count }}</div>
            <div class="text-muted small">of {{ $totalPerms }} permissions</div>
            <div class="progress mt-2" style="height:5px;">
                <div class="progress-bar bg-{{ $color['bg'] }}" id="bar-{{ $roleKey }}" style="width:{{ $pct }}%"></div>
            </div>
            <div class="text-muted small mt-1" id="pct-{{ $roleKey }}">{{ $pct }}%</div>
        </div>
    </div>
    @endforeach
</div>

<div class="d-flex gap-3 mb-3 align-items-center flex-wrap">
    <span class="text-muted small fw-semibold">LEGEND:</span>
    <span><input type="checkbox" checked disabled class="perm-check me-1">Granted</span>
    <span><input type="checkbox" disabled class="perm-check me-1">Not Granted</span>
    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle px-2">
        <i class="bi bi-lock me-1"></i>Admin (locked – always all)
    </span>
    <div class="ms-auto d-flex gap-2 align-items-center">
        <input type="text" id="permSearch" class="form-control form-control-sm" placeholder="🔍 Filter permissions..." style="width:200px;">
        <button class="btn btn-sm btn-outline-primary" onclick="checkAll()">Check All</button>
        <button class="btn btn-sm btn-outline-danger" onclick="uncheckAll()">Uncheck All</button>
    </div>
</div>

<div class="perm-table-wrapper">
    <table id="permMatrix">
        <thead>
            <tr>
                <th><i class="bi bi-shield-lock me-2"></i>Permission</th>
                @foreach($roles as $roleKey => $roleLabel)
                <th>
                    <div class="role-header-badge role-{{ $roleKey === 'inventory_staff' ? 'inventory' : $roleKey }}">
                        <i class="bi {{ $roleColors[$roleKey]['icon'] }} me-1"></i>{{ $roleLabel }}
                    </div>
                    @if($roleKey === 'admin')
                    <div class="text-warning-emphasis small mt-1" style="font-size:10px;opacity:.8;">
                        <i class="bi bi-lock-fill me-1"></i>Locked
                    </div>
                    @endif
                </th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($grouped as $module => $permissions)
            <tr class="module-header">
                <td colspan="{{ count($roles) + 1 }}">
                    <i class="bi bi-folder mod-icon"></i>{{ $module }}
                    <span class="ms-2 text-primary" style="font-weight:400;font-size:10px;">
                        {{ $permissions->count() }} permissions
                    </span>
                </td>
            </tr>
            @foreach($permissions as $perm)
            <tr class="perm-row" data-perm-name="{{ strtolower($perm->name) }}">
                <td>
                    <div>
                        <div>{{ $perm->name }}</div>
                        <code style="font-size:10px;color:#6c757d;">{{ $perm->slug }}</code>
                    </div>
                </td>
                @foreach($roles as $roleKey => $roleLabel)
                @php
                    $isGranted = in_array($perm->id, $assigned[$roleKey] ?? []);
                    $isAdmin = ($roleKey === 'admin');
                @endphp
                <td class="checkbox-cell">
                    <div class="d-flex flex-column align-items-center gap-1">
                        <input type="checkbox" class="perm-check" data-role="{{ $roleKey }}" 
                               data-perm-id="{{ $perm->id }}" data-perm-name="{{ $perm->name }}"
                               {{ $isGranted ? 'checked' : '' }} {{ $isAdmin ? 'disabled' : '' }}
                               onchange="togglePermission(this)">
                        <div class="saving-dot d-none" id="dot-{{ $roleKey }}-{{ $perm->id }}"></div>
                    </div>
                </td>
                @endforeach
            </tr>
            @endforeach
            @endforeach
        </tbody>
    </table>
</div>

<div id="saveBar">
    <div class="d-flex align-items-center gap-3">
        <div class="saving-dot"></div>
        <span id="pendingCount" class="fw-semibold text-warning">0 unsaved changes</span>
        <span class="text-muted small">Changes are auto-saved via AJAX</span>
    </div>
    <button class="btn btn-sm btn-outline-secondary" onclick="hideSaveBar()">Dismiss</button>
</div>

{{-- MODALS --}}
<div class="modal fade" id="copyModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title"><i class="bi bi-clipboard me-2"></i>Copy Role Permissions</h6>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('roles.copy') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Copy FROM</label>
                        <select name="from_role" class="form-select">
                            @foreach($roles as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Copy TO</label>
                        <select name="to_role" class="form-select">
                            @foreach($roles as $key => $label)
                            @if($key !== 'admin')
                            <option value="{{ $key }}">{{ $label }}</option>
                            @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="alert alert-warning py-2 small">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        This will replace all current permissions of the target role.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-sm btn-primary">Copy</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="resetModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title"><i class="bi bi-arrow-counterclockwise me-2"></i>Reset to Defaults</h6>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('roles.reset') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Select Role</label>
                        <select name="role" class="form-select">
                            @foreach($roles as $key => $label)
                            @if($key !== 'admin')
                            <option value="{{ $key }}">{{ $label }}</option>
                            @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="alert alert-danger py-2 small">
                        This will overwrite any custom changes for this role.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-sm btn-warning">Reset</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="addPermModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Add New Permission</h6>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Permission Name</label>
                        <input type="text" id="newPermName" class="form-control" placeholder="e.g. Export Customers">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Slug (auto-generated)</label>
                        <input type="text" id="newPermSlug" class="form-control bg-light" readonly>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Module</label>
                        <select id="newPermModule" class="form-select">
                            <option value="">Select Module</option>
                            @foreach($modules as $mod)
                                <option value="{{ $mod }}">{{ $mod }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Description (optional)</label>
                        <textarea id="newPermDesc" class="form-control" rows="2"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-sm btn-success" onclick="addPermission()">Add Permission</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
const CSRF = document.querySelector('meta[name="csrf-token"]').content;
let pendingChanges = 0;

function togglePermission(checkbox) {
    const role = checkbox.dataset.role;
    const permId = checkbox.dataset.permId;
    const name = checkbox.dataset.permName;
    const dot = document.getElementById(`dot-${role}-${permId}`);

    dot.classList.remove('d-none');
    checkbox.disabled = true;
    pendingChanges++;
    updateSaveBar();

    fetch('{{ route("roles.toggle") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
        body: JSON.stringify({ role: role, permission_id: parseInt(permId), granted: checkbox.checked })
    })
    .then(r => r.json())
    .then(data => {
        dot.classList.add('d-none');
        checkbox.disabled = false;
        if (data.success) {
            updateRoleCount(role, checkbox.checked ? 1 : -1);
            showToast(checkbox.checked ? `✅ "${name}" granted to ${role}` : `🚫 "${name}" revoked from ${role}`, 'success');
        } else {
            checkbox.checked = !checkbox.checked;
            showToast('Error: ' + (data.message || 'Unknown error'), 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        dot.classList.add('d-none');
        checkbox.disabled = false;
        checkbox.checked = !checkbox.checked;
        showToast('Network error: ' + error.message, 'error');
    })
    .finally(() => {
        pendingChanges = Math.max(0, pendingChanges - 1);
        updateSaveBar();
    });
}

function updateRoleCount(role, delta) {
    const el = document.getElementById('count-' + role);
    const bar = document.getElementById('bar-' + role);
    const pct = document.getElementById('pct-' + role);
    const total = {{ $permissions->count() }};
    if (!el) return;
    const newCount = parseInt(el.textContent) + delta;
    el.textContent = newCount;
    const newPct = Math.round((newCount / total) * 100);
    bar.style.width = newPct + '%';
    pct.textContent = newPct + '%';
}

function updateSaveBar() {
    const bar = document.getElementById('saveBar');
    if (pendingChanges > 0) {
        bar.classList.add('visible');
        document.getElementById('pendingCount').textContent = pendingChanges + ' saving...';
    } else {
        document.getElementById('pendingCount').textContent = '✅ All changes saved';
        setTimeout(() => bar.classList.remove('visible'), 2000);
    }
}

function hideSaveBar() {
    document.getElementById('saveBar').classList.remove('visible');
}

function checkAll() {
    if (!confirm('Grant ALL permissions to all non-admin roles?')) return;
    document.querySelectorAll('.perm-check:not(:disabled)').forEach(cb => {
        if (!cb.checked) { cb.checked = true; togglePermission(cb); }
    });
}

function uncheckAll() {
    if (!confirm('Revoke ALL permissions from non-admin roles?')) return;
    document.querySelectorAll('.perm-check:not(:disabled)').forEach(cb => {
        if (cb.checked) { cb.checked = false; togglePermission(cb); }
    });
}

document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('permSearch');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const q = this.value.toLowerCase();
            document.querySelectorAll('.perm-row').forEach(row => {
                const permName = row.dataset.permName;
                row.style.display = permName && permName.includes(q) ? '' : 'none';
            });
            document.querySelectorAll('.module-header').forEach(header => {
                let next = header.nextElementSibling;
                let hasVisible = false;
                while (next && !next.classList.contains('module-header')) {
                    if (next.style.display !== 'none') hasVisible = true;
                    next = next.nextElementSibling;
                }
                header.style.display = hasVisible ? '' : 'none';
            });
        });
    }

    const nameInput = document.getElementById('newPermName');
    if (nameInput) {
        nameInput.addEventListener('input', function() {
            const slug = this.value.toLowerCase().replace(/[^a-z0-9]+/g, '_').replace(/^_|_$/g, '');
            const slugInput = document.getElementById('newPermSlug');
            if (slugInput) slugInput.value = slug;
        });
    }
});

function addPermission() {
    const name = document.getElementById('newPermName').value.trim();
    const slug = document.getElementById('newPermSlug').value.trim();
    const module = document.getElementById('newPermModule').value;
    const desc = document.getElementById('newPermDesc').value.trim();

    if (!name) { showToast('Permission name is required', 'error'); return; }
    if (!slug) { showToast('Invalid permission name', 'error'); return; }
    if (!module) { showToast('Please select a module', 'error'); return; }

    const btn = event.target;
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = 'Adding...';

    fetch('{{ route("roles.add-permission") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
        body: JSON.stringify({ name: name, slug: slug, module: module, description: desc })
    })
    .then(r => r.json())
    .then(data => {
        btn.disabled = false;
        btn.innerHTML = originalText;
        if (data.success) {
            showToast('Permission added! Refreshing...', 'success');
            setTimeout(() => location.reload(), 1500);
        } else {
            showToast(data.message || 'Error adding permission', 'error');
        }
    })
    .catch(err => {
        console.error('Error:', err);
        btn.disabled = false;
        btn.innerHTML = originalText;
        showToast('Network error: ' + err.message, 'error');
    });
}

function showToast(msg, type = 'success') {
    const id = 'toast_' + Date.now();
    const bgColor = type === 'error' ? 'danger' : 'success';
    const div = document.createElement('div');
    div.innerHTML = `<div id="${id}" class="toast align-items-center text-bg-${bgColor} border-0 show mb-2" 
        role="alert" style="min-width:280px; position:fixed; top:70px; right:20px; z-index:9999;">
        <div class="d-flex">
            <div class="toast-body">${msg}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" 
                onclick="document.getElementById('${id}').remove()"></button>
        </div>
    </div>`;
    document.body.appendChild(div);
    setTimeout(() => { const el = document.getElementById(id); if(el) el.remove(); }, 4000);
}
</script>
@endpush