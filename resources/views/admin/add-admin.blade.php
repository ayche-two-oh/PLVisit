@extends('admin.layout')

@section('title', 'Manage Admin Accounts')

@section('content')
@php
    $officeDirectory = $offices
        ->groupBy('building')
        ->map(function ($buildingGroup) {
            return $buildingGroup->groupBy('floor_level')
                ->map(function ($floorGroup) {
                    return $floorGroup->map(function ($office) {
                        return [
                            'code' => $office->assigned_office,
                            'name' => $office->office_name,
                        ];
                    })->values();
                });
        });

    $allBuildingChoices = collect($buildingChoices)
        ->merge($offices->pluck('building'))
        ->filter()
        ->unique()
        ->values();

    $oldEditAdmin = null;

    if (old('form_source') === 'edit_admin' && old('email')) {
        $oldEditAdminRecord = $admins->firstWhere('email', old('email'));
        $oldEditOfficeRecord = $oldEditAdminRecord
            ? $officesByCode->get(old('existing_office', $oldEditAdminRecord->assigned_office))
            : null;

        $resolvedOldBuilding = old('building', $oldEditOfficeRecord->building ?? '');
        $resolvedOldBuildingMode = old('building_mode', 'existing');

        $oldEditAdmin = [
            'id' => $oldEditAdminRecord->id ?? '',
            'name' => old('name'),
            'email' => old('email'),
            'visitation_enabled' => old('visitation_enabled', $oldEditAdminRecord->visitation_enabled ?? 1),
            'building' => $resolvedOldBuilding,
            'buildingMode' => $resolvedOldBuildingMode,
            'newBuildingName' => old('new_building_name', $resolvedOldBuildingMode === 'new' ? $resolvedOldBuilding : ''),
            'floor' => old('floor_level', $oldEditOfficeRecord->floor_level ?? ''),
            'officeCode' => old('existing_office', $oldEditAdminRecord->assigned_office ?? ''),
            'officeMode' => old('office_mode', 'existing'),
            'newOfficeName' => old('new_office_name', ''),
        ];
    }
@endphp

<div class="create-admin-page-container">
    <div class="create-admin-page-header">
        <div>
            <h1 class="create-admin-page-title">Manage Admins</h1>
            <p class="create-admin-page-subtitle">Provision and manage admin accounts for campus offices and departments.</p>
        </div>
    </div>

    <div class="create-admin-stats-grid">
        <div class="create-admin-stat-card">
            <div class="create-admin-stat-icon is-blue">
                <i class="fas fa-users-cog"></i>
            </div>
            <div class="create-admin-stat-meta">
                <span>Total Admins</span>
                <strong>{{ $totalAdmins ?? 0 }}</strong>
            </div>
        </div>

        <div class="create-admin-stat-card">
            <div class="create-admin-stat-icon is-green">
                <i class="fas fa-circle-check"></i>
            </div>
            <div class="create-admin-stat-meta">
                <span>Active Accounts</span>
                <strong>{{ $activeAccounts ?? 0 }}</strong>
            </div>
        </div>

        <div class="create-admin-stat-card">
            <div class="create-admin-stat-icon is-purple">
                <i class="fas fa-building"></i>
            </div>
            <div class="create-admin-stat-meta">
                <span>Buildings Covered</span>
                <strong>{{ $buildingsCovered ?? 0 }}</strong>
            </div>
        </div>
    </div>

    <div class="create-admin-toolbar">
        <button type="button" class="create-admin-open-btn" id="openCreateAdminModal">
            <i class="fas fa-plus"></i> Create Admin
        </button>
    </div>

    <div class="create-admin-table-card">
        <div class="create-admin-table-wrap">
            <table class="create-admin-table">
                <thead>
                    <tr>
                        <th>Email Address</th>
                        <th>Building</th>
                        <th>Office / Floor</th>
                        <th>Date Created</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($admins as $admin)
                        @php
                            $officeRecord = $officesByCode->get($admin->assigned_office);
                        @endphp
                        <tr>
                            <td><strong>{{ $admin->email }}</strong></td>
                            <td>{{ $officeRecord->building ?? 'N/A' }}</td>
                            <td>
                                <div class="create-admin-office-cell">
                                    <strong>{{ $officeRecord->office_name ?? 'N/A' }}</strong>
                                    <span>{{ $officeRecord->floor_level ?? 'N/A' }}</span>
                                </div>
                            </td>
                            <td>{{ optional($admin->created_at)->format('Y-m-d') }}</td>
                            <td>
                                @if($admin->visitation_enabled)
                                    <span class="create-admin-status-badge is-active">
                                        <i class="fas fa-circle-check"></i> Active
                                    </span>
                                @else
                                    <span class="create-admin-status-badge is-inactive">
                                        <i class="fas fa-circle-minus"></i> Inactive
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="create-admin-actions-cell">
                                    <button
                                        type="button"
                                        class="create-admin-action-btn edit"
                                        title="Edit"
                                        data-admin-id="{{ $admin->id }}"
                                        data-admin-name="{{ $admin->name }}"
                                        data-admin-email="{{ $admin->email }}"
                                        data-admin-status="{{ $admin->visitation_enabled ? '1' : '0' }}"
                                        data-admin-building="{{ $officeRecord->building ?? '' }}"
                                        data-admin-floor="{{ $officeRecord->floor_level ?? '' }}"
                                        data-admin-office-code="{{ $admin->assigned_office ?? '' }}"
                                        data-update-url="{{ route('admin.superadmin.admins.update', $admin->id) }}"
                                    >
                                        <i class="fas fa-pencil-alt"></i>
                                    </button>

                                    <form
                                        action="{{ route('admin.superadmin.admins.delete', $admin->id) }}"
                                        method="POST"
                                        class="create-admin-inline-form delete-admin-form"
                                        data-admin-email="{{ $admin->email }}"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="create-admin-action-btn delete" title="Delete">
                                            <i class="far fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="create-admin-empty-state">
                                    <i class="fas fa-users-slash"></i>
                                    <p>No admin accounts yet.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($admins->hasPages())
            <div class="admin-manage-admin-pagination-wrapper">
                {{ $admins->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>

{{-- CREATE MODAL --}}
<div class="create-admin-modal-backdrop" id="createAdminModal">
    <div class="create-admin-modal">
        <div class="create-admin-modal-header">
            <h2>Create Admin Account</h2>
            <button type="button" class="create-admin-modal-close" id="closeCreateAdminModal">&times;</button>
        </div>

        <div class="create-admin-modal-body">
            <form id="createAdminForm" action="{{ route('admin.superadmin.admins.store') }}" method="POST" novalidate>
                @csrf
                <input type="hidden" name="form_source" value="create_admin">

                <h3 class="create-admin-section-title">Account Credentials</h3>
                
                <div class="create-admin-form-group">
                    <label for="name">Admin Name</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="create-admin-input"
                        placeholder="e.g. Registrar Admin"
                        value="{{ old('form_source') === 'create_admin' ? old('name') : '' }}"
                        required
                    >
                    @error('name')
                        @if(old('form_source') === 'create_admin')
                            <span class="create-admin-error">{{ $message }}</span>
                        @endif
                    @enderror
                </div>
                <div class="create-admin-form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="create-admin-input" placeholder="admin.dept@plv.edu" value="{{ old('form_source') === 'create_admin' ? old('email') : '' }}" required>
                    @error('email')
                        @if(old('form_source') === 'create_admin') <span class="create-admin-error">{{ $message }}</span> @endif
                    @enderror
                </div>

                <div class="create-admin-grid-2-col">
                    <div class="create-admin-form-group">
                        <label for="password">Password</label>
                        <div class="create-admin-password-field">
                            <input type="password" id="password" name="password" class="create-admin-input" placeholder="••••••••" required>
                            <button type="button" class="create-admin-toggle-password"><i class="fas fa-eye"></i></button>
                        </div>
                        @error('password')
                            @if(old('form_source') === 'create_admin') <span class="create-admin-error">{{ $message }}</span> @endif
                        @enderror
                    </div>

                    <div class="create-admin-form-group">
                        <label for="password_confirmation">Confirm Password</label>
                        <div class="create-admin-password-field">
                            <input type="password" id="password_confirmation" name="password_confirmation" class="create-admin-input" placeholder="••••••••" required>
                            <button type="button" class="create-admin-toggle-password"><i class="fas fa-eye"></i></button>
                        </div>
                    </div>
                </div>

                <hr class="create-admin-divider">

                <h3 class="create-admin-section-title">Assignment Details</h3>

                <div class="create-admin-grid-2-col">
                    <div class="create-admin-form-group">
                        <div class="create-admin-label-flex">
                            <label>Building</label>
                            <div class="create-admin-segmented-control">
                                <label>
                                    <input type="radio" name="building_mode" value="existing" {{ old('form_source') !== 'create_admin' || old('building_mode', 'existing') === 'existing' ? 'checked' : '' }}>
                                    <span>Existing</span>
                                </label>
                                <label>
                                    <input type="radio" name="building_mode" value="new" {{ old('form_source') === 'create_admin' && old('building_mode') === 'new' ? 'checked' : '' }}>
                                    <span>New</span>
                                </label>
                            </div>
                        </div>

                        <div id="existingBuildingGroup">
                            <select id="building" name="building" class="create-admin-input">
                                <option value="" disabled {{ old('form_source') === 'create_admin' && old('building') ? '' : 'selected' }}>Select Building...</option>
                                @foreach($allBuildingChoices as $building)
                                    <option value="{{ $building }}" {{ old('form_source') === 'create_admin' && old('building') == $building ? 'selected' : '' }}>{{ $building }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div id="newBuildingGroup" style="display:none;">
                            <input type="text" id="new_building_name" name="new_building_name" class="create-admin-input" placeholder="e.g. New Science Building" value="{{ old('form_source') === 'create_admin' ? old('new_building_name') : '' }}">
                        </div>

                        @error('building_mode') @if(old('form_source') === 'create_admin') <span class="create-admin-error">{{ $message }}</span> @endif @enderror
                        @error('building') @if(old('form_source') === 'create_admin') <span class="create-admin-error">{{ $message }}</span> @endif @enderror
                        @error('new_building_name') @if(old('form_source') === 'create_admin') <span class="create-admin-error">{{ $message }}</span> @endif @enderror
                    </div>

                    <div class="create-admin-form-group">
                        <label for="floor_level">Floor / Level</label>
                        <select id="floor_level" name="floor_level" class="create-admin-input" required>
                            <option value="" disabled {{ old('form_source') === 'create_admin' && old('floor_level') ? '' : 'selected' }}>Select Floor...</option>
                            @foreach($floorChoices as $floor)
                                <option value="{{ $floor }}" {{ old('form_source') === 'create_admin' && old('floor_level') == $floor ? 'selected' : '' }}>{{ $floor }}</option>
                            @endforeach
                        </select>
                        @error('floor_level') @if(old('form_source') === 'create_admin') <span class="create-admin-error">{{ $message }}</span> @endif @enderror
                    </div>

                    <div class="create-admin-form-group">
                        <div class="create-admin-label-flex">
                            <label>Office / Room</label>
                            <div class="create-admin-segmented-control">
                                <label>
                                    <input type="radio" name="office_mode" value="existing" {{ old('form_source') !== 'create_admin' || old('office_mode', 'existing') === 'existing' ? 'checked' : '' }}>
                                    <span>Existing</span>
                                </label>
                                <label>
                                    <input type="radio" name="office_mode" value="new" {{ old('form_source') === 'create_admin' && old('office_mode') === 'new' ? 'checked' : '' }}>
                                    <span>New</span>
                                </label>
                            </div>
                        </div>

                        <div id="existingOfficeGroup">
                            <select id="existing_office" name="existing_office" class="create-admin-input">
                                <option value="">Select an existing office...</option>
                            </select>
                        </div>

                        <div id="newOfficeGroup" style="display:none;">
                            <input type="text" id="new_office_name" name="new_office_name" class="create-admin-input" placeholder="e.g. Dean's Office" value="{{ old('form_source') === 'create_admin' ? old('new_office_name') : '' }}">
                        </div>

                        @error('office_mode') @if(old('form_source') === 'create_admin') <span class="create-admin-error">{{ $message }}</span> @endif @enderror
                        @error('existing_office') @if(old('form_source') === 'create_admin') <span class="create-admin-error">{{ $message }}</span> @endif @enderror
                        @error('new_office_name') @if(old('form_source') === 'create_admin') <span class="create-admin-error">{{ $message }}</span> @endif @enderror
                    </div>

                    <div class="create-admin-form-group">
                        <label for="visitation_enabled">Account Status</label>
                        <select id="visitation_enabled" name="visitation_enabled" class="create-admin-input" required>
                            <option value="1" {{ old('form_source') === 'create_admin' && old('visitation_enabled') == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('form_source') === 'create_admin' && old('visitation_enabled') == '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="create-admin-form-actions">
                    <button type="button" class="create-admin-btn create-admin-btn-cancel" id="cancelCreateAdminModal">Cancel</button>
                    <button type="submit" class="create-admin-btn create-admin-btn-submit"><i class="fas fa-save"></i> Create Admin</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- EDIT MODAL --}}
<div class="create-admin-modal-backdrop" id="editAdminModal">
    <div class="create-admin-modal">
        <div class="create-admin-modal-header">
            <h2>Edit Admin Account</h2>
            <button type="button" class="create-admin-modal-close" id="closeEditAdminModal">&times;</button>
        </div>

        <div class="create-admin-modal-body">
            <form id="editAdminForm" method="POST" novalidate>
                @csrf
                @method('PATCH')
                <input type="hidden" name="form_source" value="edit_admin">

                <h3 class="create-admin-section-title">Account Credentials</h3>

                <div class="create-admin-grid-2-col">
                    <div class="create-admin-form-group">
                        <label for="edit_name">Admin Name</label>
                        <input type="text" id="edit_name" name="name" class="create-admin-input" value="{{ old('form_source') === 'edit_admin' ? old('name') : '' }}" required>
                        @error('name') @if(old('form_source') === 'edit_admin') <span class="create-admin-error">{{ $message }}</span> @endif @enderror
                    </div>
                    <div class="create-admin-form-group">
                        <label for="edit_email">Email Address</label>
                        <input type="email" id="edit_email" name="email" class="create-admin-input" value="{{ old('form_source') === 'edit_admin' ? old('email') : '' }}" required>
                        @error('email') @if(old('form_source') === 'edit_admin') <span class="create-admin-error">{{ $message }}</span> @endif @enderror
                    </div>
                </div>

                <hr class="create-admin-divider">

                <h3 class="create-admin-section-title">Assignment Details</h3>

                <div class="create-admin-grid-2-col">
                    <div class="create-admin-form-group">
                        <div class="create-admin-label-flex">
                            <label>Building</label>
                            <div class="create-admin-segmented-control">
                                <label>
                                    <input type="radio" name="building_mode" value="existing" id="edit_building_mode_existing" checked>
                                    <span>Existing</span>
                                </label>
                                <label>
                                    <input type="radio" name="building_mode" value="new" id="edit_building_mode_new">
                                    <span>New</span>
                                </label>
                            </div>
                        </div>

                        <div id="editExistingBuildingGroup">
                            <select id="edit_building" name="building" class="create-admin-input">
                                <option value="" disabled>Select Building...</option>
                                @foreach($allBuildingChoices as $building)
                                    <option value="{{ $building }}">{{ $building }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div id="editNewBuildingGroup" style="display:none;">
                            <input type="text" id="edit_new_building_name" name="new_building_name" class="create-admin-input" placeholder="e.g. New Science Building" value="{{ old('form_source') === 'edit_admin' ? old('new_building_name') : '' }}">
                        </div>
                        
                        @error('building') @if(old('form_source') === 'edit_admin') <span class="create-admin-error">{{ $message }}</span> @endif @enderror
                    </div>

                    <div class="create-admin-form-group">
                        <label for="edit_floor_level">Floor / Level</label>
                        <select id="edit_floor_level" name="floor_level" class="create-admin-input" required>
                            <option value="" disabled>Select Floor...</option>
                            @foreach($floorChoices as $floor)
                                <option value="{{ $floor }}">{{ $floor }}</option>
                            @endforeach
                        </select>
                        @error('floor_level') @if(old('form_source') === 'edit_admin') <span class="create-admin-error">{{ $message }}</span> @endif @enderror
                    </div>

                    <div class="create-admin-form-group">
                        <div class="create-admin-label-flex">
                            <label>Office / Room</label>
                            <div class="create-admin-segmented-control">
                                <label>
                                    <input type="radio" name="office_mode" value="existing" id="edit_office_mode_existing" checked>
                                    <span>Existing</span>
                                </label>
                                <label>
                                    <input type="radio" name="office_mode" value="new" id="edit_office_mode_new">
                                    <span>New</span>
                                </label>
                            </div>
                        </div>

                        <div id="editExistingOfficeGroup">
                            <select id="edit_existing_office" name="existing_office" class="create-admin-input">
                                <option value="">Select an existing office...</option>
                            </select>
                        </div>

                        <div id="editNewOfficeGroup" style="display:none;">
                            <input type="text" id="edit_new_office_name" name="new_office_name" class="create-admin-input" placeholder="e.g. Dean's Office" value="{{ old('form_source') === 'edit_admin' ? old('new_office_name') : '' }}">
                        </div>

                        @error('existing_office') @if(old('form_source') === 'edit_admin') <span class="create-admin-error">{{ $message }}</span> @endif @enderror
                    </div>

                    <div class="create-admin-form-group">
                        <label for="edit_visitation_enabled">Account Status</label>
                        <select id="edit_visitation_enabled" name="visitation_enabled" class="create-admin-input" required>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="create-admin-form-actions">
                    <button type="button" class="create-admin-btn create-admin-btn-cancel" id="cancelEditAdminModal">Cancel</button>
                    <button type="submit" class="create-admin-btn create-admin-btn-submit"><i class="fas fa-save"></i> Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const officeDirectory = @json($officeDirectory);
    const oldExistingOffice = @json(old('existing_office'));
    const oldFormSource = @json(old('form_source'));
    const oldEditAdmin = @json($oldEditAdmin);

    const createModal = document.getElementById('createAdminModal');
    const editModal = document.getElementById('editAdminModal');

    const openCreateBtn = document.getElementById('openCreateAdminModal');
    const closeCreateBtn = document.getElementById('closeCreateAdminModal');
    const cancelCreateBtn = document.getElementById('cancelCreateAdminModal');

    const closeEditBtn = document.getElementById('closeEditAdminModal');
    const cancelEditBtn = document.getElementById('cancelEditAdminModal');

    const createAdminForm = document.getElementById('createAdminForm');
    const editForm = document.getElementById('editAdminForm');

    const buildingSelect = document.getElementById('building');
    const floorSelect = document.getElementById('floor_level');
    const existingBuildingGroup = document.getElementById('existingBuildingGroup');
    const newBuildingGroup = document.getElementById('newBuildingGroup');
    const newBuildingInput = document.getElementById('new_building_name');

    const existingOfficeSelect = document.getElementById('existing_office');
    const existingOfficeGroup = document.getElementById('existingOfficeGroup');
    const newOfficeGroup = document.getElementById('newOfficeGroup');

    const editBuildingSelect = document.getElementById('edit_building');
    const editFloorSelect = document.getElementById('edit_floor_level');
    const editExistingBuildingGroup = document.getElementById('editExistingBuildingGroup');
    const editNewBuildingGroup = document.getElementById('editNewBuildingGroup');
    const editNewBuildingInput = document.getElementById('edit_new_building_name');

    const editExistingOfficeSelect = document.getElementById('edit_existing_office');
    const editExistingOfficeGroup = document.getElementById('editExistingOfficeGroup');
    const editNewOfficeGroup = document.getElementById('editNewOfficeGroup');

    function lockBody() {
        document.body.classList.add('create-admin-modal-open');
    }

    function unlockBody() {
        const createShown = createModal && createModal.classList.contains('show');
        const editShown = editModal && editModal.classList.contains('show');

        if (!createShown && !editShown) {
            document.body.classList.remove('create-admin-modal-open');
        }
    }

    function openCreateModal() {
        if (!createModal) return;
        createModal.classList.add('show');
        lockBody();
    }

    function closeCreateModal() {
        if (!createModal) return;
        createModal.classList.remove('show');
        unlockBody();
    }

    function openEditModal() {
        if (!editModal) return;
        editModal.classList.add('show');
        lockBody();
    }

    function closeEditModal() {
        if (!editModal) return;
        editModal.classList.remove('show');
        unlockBody();
    }

    function getCreateBuildingValue() {
        const buildingMode = document.querySelector('#createAdminForm input[name="building_mode"]:checked')?.value;
        return buildingMode === 'new'
            ? (newBuildingInput?.value || '').trim()
            : (buildingSelect?.value || '').trim();
    }

    function getEditBuildingValue() {
        const buildingMode = document.querySelector('#editAdminForm input[name="building_mode"]:checked')?.value;
        return buildingMode === 'new'
            ? (editNewBuildingInput?.value || '').trim()
            : (editBuildingSelect?.value || '').trim();
    }

    function populateExistingOffices(selectedOffice = '') {
        if (!existingOfficeSelect || !floorSelect) return;

        const building = getCreateBuildingValue();
        const floor = floorSelect.value;

        existingOfficeSelect.innerHTML = `<option value="">Select an existing office...</option>`;

        if (!building || !floor || !officeDirectory[building] || !officeDirectory[building][floor]) {
            return;
        }

        officeDirectory[building][floor].forEach((office) => {
            const option = document.createElement('option');
            option.value = office.code;
            option.textContent = office.name;

            if (selectedOffice === office.code) {
                option.selected = true;
            }

            existingOfficeSelect.appendChild(option);
        });
    }

    function populateEditExistingOffices(selectedOffice = '') {
        if (!editExistingOfficeSelect || !editFloorSelect) return;

        const building = getEditBuildingValue();
        const floor = editFloorSelect.value;

        editExistingOfficeSelect.innerHTML = `<option value="">Select an existing office...</option>`;

        if (!building || !floor || !officeDirectory[building] || !officeDirectory[building][floor]) {
            return;
        }

        officeDirectory[building][floor].forEach((office) => {
            const option = document.createElement('option');
            option.value = office.code;
            option.textContent = office.name;

            if (selectedOffice === office.code) {
                option.selected = true;
            }

            editExistingOfficeSelect.appendChild(option);
        });
    }

    function toggleBuildingMode() {
        const selectedMode = document.querySelector('#createAdminForm input[name="building_mode"]:checked')?.value;

        if (selectedMode === 'existing') {
            existingBuildingGroup.style.display = 'block';
            newBuildingGroup.style.display = 'none';
        } else {
            existingBuildingGroup.style.display = 'none';
            newBuildingGroup.style.display = 'block';
        }

        populateExistingOffices(existingOfficeSelect?.value || '');
    }

    function toggleEditBuildingMode() {
        const selectedMode = document.querySelector('#editAdminForm input[name="building_mode"]:checked')?.value;

        if (selectedMode === 'existing') {
            editExistingBuildingGroup.style.display = 'block';
            editNewBuildingGroup.style.display = 'none';
        } else {
            editExistingBuildingGroup.style.display = 'none';
            editNewBuildingGroup.style.display = 'block';
        }

        populateEditExistingOffices(editExistingOfficeSelect?.value || '');
    }

    function toggleOfficeMode() {
        const selectedMode = document.querySelector('#createAdminForm input[name="office_mode"]:checked')?.value;

        if (selectedMode === 'existing') {
            existingOfficeGroup.style.display = 'block';
            newOfficeGroup.style.display = 'none';
        } else {
            existingOfficeGroup.style.display = 'none';
            newOfficeGroup.style.display = 'block';
        }
    }

    function toggleEditOfficeMode() {
        const selectedMode = document.querySelector('#editAdminForm input[name="office_mode"]:checked')?.value;

        if (selectedMode === 'existing') {
            editExistingOfficeGroup.style.display = 'block';
            editNewOfficeGroup.style.display = 'none';
        } else {
            editExistingOfficeGroup.style.display = 'none';
            editNewOfficeGroup.style.display = 'block';
        }
    }

    function openEditAdminModal(admin) {
        document.getElementById('edit_name').value = admin.name || '';
        document.getElementById('edit_email').value = admin.email || '';
        document.getElementById('edit_visitation_enabled').value = String(admin.visitation_enabled ?? 1);

        const buildingMode = admin.buildingMode || 'existing';
        document.getElementById('edit_building_mode_existing').checked = buildingMode === 'existing';
        document.getElementById('edit_building_mode_new').checked = buildingMode === 'new';

        editBuildingSelect.value = buildingMode === 'existing' ? (admin.building || '') : '';
        document.getElementById('edit_new_building_name').value = buildingMode === 'new' ? (admin.newBuildingName || '') : '';
        editFloorSelect.value = admin.floor || '';

        const officeMode = admin.officeMode || 'existing';
        document.getElementById('edit_office_mode_existing').checked = officeMode === 'existing';
        document.getElementById('edit_office_mode_new').checked = officeMode === 'new';

        toggleEditBuildingMode();
        toggleEditOfficeMode();
        populateEditExistingOffices(admin.officeCode || '');

        document.getElementById('edit_new_office_name').value = admin.newOfficeName || '';
        editForm.action = admin.updateUrl || '';

        openEditModal();
    }

    function showConfirmSwal({ title, text, icon = 'question', confirmButtonText = 'Yes, proceed', onConfirm, onCancel = null }) {
        Swal.fire({
            title,
            text,
            icon,
            showCancelButton: true,
            confirmButtonText,
            cancelButtonText: 'Cancel',
            reverseButtons: true,
            allowOutsideClick: false,
            allowEscapeKey: true,
            customClass: window.swalTheme
        }).then((result) => {
            if (result.isConfirmed) {
                onConfirm();
            } else if (typeof onCancel === 'function') {
                onCancel();
            }
        });
    }

    function bindEditButtons() {
        document.querySelectorAll('.create-admin-action-btn.edit').forEach((button) => {
            button.addEventListener('click', function () {
                openEditAdminModal({
                    id: this.dataset.adminId,
                    name: this.dataset.adminName,
                    email: this.dataset.adminEmail,
                    visitation_enabled: this.dataset.adminStatus,
                    building: this.dataset.adminBuilding,
                    buildingMode: 'existing',
                    newBuildingName: '',
                    floor: this.dataset.adminFloor,
                    officeCode: this.dataset.adminOfficeCode,
                    officeMode: 'existing',
                    newOfficeName: '',
                    updateUrl: this.dataset.updateUrl
                });
            });
        });
    }

    function bindDeleteForms() {
        document.querySelectorAll('.delete-admin-form').forEach((form) => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();

                const adminEmail = this.dataset.adminEmail || 'this admin';

                showConfirmSwal({
                    title: 'Delete admin account?',
                    text: `You are about to delete ${adminEmail}. This action cannot be undone.`,
                    icon: 'warning',
                    confirmButtonText: 'Yes, delete it',
                    onConfirm: () => this.submit()
                });
            });
        });
    }

    function bindCreateForm() {
        if (!createAdminForm) return;

        createAdminForm.addEventListener('submit', function (e) {
            e.preventDefault();

            closeCreateModal();

            showConfirmSwal({
                title: 'Create admin account?',
                text: 'This will create a new admin account for the selected office.',
                icon: 'question',
                confirmButtonText: 'Yes, create it',
                onConfirm: () => this.submit(),
                onCancel: () => openCreateModal()
            });
        });
    }

    function bindEditForm() {
        if (!editForm) return;

        editForm.addEventListener('submit', function (e) {
            e.preventDefault();

            closeEditModal();

            showConfirmSwal({
                title: 'Save changes?',
                text: 'This will update the selected admin account.',
                icon: 'question',
                confirmButtonText: 'Yes, save changes',
                onConfirm: () => this.submit(),
                onCancel: () => openEditModal()
            });
        });
    }

    function bindPasswordToggles() {
        document.querySelectorAll('.create-admin-toggle-password').forEach((button) => {
            button.addEventListener('click', function () {
                const input = this.previousElementSibling;
                const icon = this.querySelector('i');

                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    input.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            });
        });
    }

    function bindModeToggles() {
        document.querySelectorAll('#createAdminForm input[name="building_mode"]').forEach((radio) => {
            radio.addEventListener('change', toggleBuildingMode);
        });

        document.querySelectorAll('#editAdminForm input[name="building_mode"]').forEach((radio) => {
            radio.addEventListener('change', toggleEditBuildingMode);
        });

        document.querySelectorAll('#createAdminForm input[name="office_mode"]').forEach((radio) => {
            radio.addEventListener('change', toggleOfficeMode);
        });

        document.querySelectorAll('#editAdminForm input[name="office_mode"]').forEach((radio) => {
            radio.addEventListener('change', toggleEditOfficeMode);
        });
    }

    function bindOfficeFilters() {
        if (buildingSelect) {
            buildingSelect.addEventListener('change', function () {
                populateExistingOffices();
            });
        }

        if (newBuildingInput) {
            newBuildingInput.addEventListener('input', function () {
                populateExistingOffices();
            });
        }

        if (floorSelect) {
            floorSelect.addEventListener('change', function () {
                populateExistingOffices();
            });
        }

        if (editBuildingSelect) {
            editBuildingSelect.addEventListener('change', function () {
                populateEditExistingOffices();
            });
        }

        if (editNewBuildingInput) {
            editNewBuildingInput.addEventListener('input', function () {
                populateEditExistingOffices();
            });
        }

        if (editFloorSelect) {
            editFloorSelect.addEventListener('change', function () {
                populateEditExistingOffices();
            });
        }
    }

    function bindModalButtons() {
        if (openCreateBtn) openCreateBtn.addEventListener('click', openCreateModal);
        if (closeCreateBtn) closeCreateBtn.addEventListener('click', closeCreateModal);
        if (cancelCreateBtn) cancelCreateBtn.addEventListener('click', closeCreateModal);

        if (closeEditBtn) closeEditBtn.addEventListener('click', closeEditModal);
        if (cancelEditBtn) cancelEditBtn.addEventListener('click', closeEditModal);

        if (createModal) {
            createModal.addEventListener('click', function (e) {
                if (e.target === createModal) {
                    closeCreateModal();
                }
            });
        }

        if (editModal) {
            editModal.addEventListener('click', function (e) {
                if (e.target === editModal) {
                    closeEditModal();
                }
            });
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        toggleBuildingMode();
        toggleEditBuildingMode();
        toggleOfficeMode();
        toggleEditOfficeMode();

        populateExistingOffices(oldExistingOffice);

        bindEditButtons();
        bindDeleteForms();
        bindCreateForm();
        bindEditForm();
        bindPasswordToggles();
        bindModeToggles();
        bindOfficeFilters();
        bindModalButtons();

        if (oldFormSource === 'create_admin') {
            toggleBuildingMode();
            toggleOfficeMode();
            populateExistingOffices(oldExistingOffice);
            openCreateModal();
        }

        if (oldFormSource === 'edit_admin' && oldEditAdmin && oldEditAdmin.id) {
            oldEditAdmin.updateUrl = `{{ url('/admin/add-admin/admins') }}/${oldEditAdmin.id}`;
            openEditAdminModal(oldEditAdmin);
        }
    });
</script>
@endsection