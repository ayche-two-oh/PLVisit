@extends('admin.layout')

@section('title', 'Manage Emergency Routes')

@section('content')
<div class="admin-er-page-container">

    <section class="admin-er-page-header">
        <h1 class="admin-er-page-title">Manage Emergency Routes</h1>
        <p class="admin-er-page-subtitle">Upload and manage emergency evacuation route maps for campus buildings.</p>
    </section>

    <div class="admin-er-stats-grid">
        <div class="admin-er-stat-card">
            <div class="admin-er-stat-icon is-blue"><i class="fas fa-map-marked-alt"></i></div>
            <div class="admin-er-stat-meta">
                <span>Total Routes</span>
                <strong>{{ $totalRoutes }}</strong>
            </div>
        </div>
        <div class="admin-er-stat-card">
            <div class="admin-er-stat-icon is-green"><i class="fas fa-building"></i></div>
            <div class="admin-er-stat-meta">
                <span>Buildings Covered</span>
                <strong>{{ $buildingsCovered }}</strong>
            </div>
        </div>
        <div class="admin-er-stat-card">
            <div class="admin-er-stat-icon is-purple"><i class="fas fa-layer-group"></i></div>
            <div class="admin-er-stat-meta">
                <span>Floors Mapped</span>
                <strong>{{ $floorsMapped }}</strong>
            </div>
        </div>
    </div>

    <div class="admin-er-toolbar">
        <div class="admin-er-search-box">
            <i class="fas fa-search"></i>
            <input type="text" id="adminEmergencySearch" placeholder="Search by building or floor...">
        </div>

        <button type="button" class="admin-er-btn admin-er-btn-primary" id="openAddRouteModal">
            <i class="fas fa-plus"></i> Add Route
        </button>
    </div>

    <div class="admin-er-card">
        @if($routes->isEmpty())
            <div class="admin-er-empty-state">
                <i class="fas fa-route"></i>
                <p>No emergency routes have been added yet.</p>
            </div>
        @else
            <div class="admin-er-table-wrapper">
                <table class="admin-er-table">
                    <thead>
                        <tr>
                            <th>Building</th>
                            <th>Floor</th>
                            <th>Date Uploaded</th>
                            <th>Status</th>
                            <th style="text-align: center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="adminEmergencyTableBody">
                        @foreach($routes as $route)
                            <tr data-building="{{ strtolower($route->building) }}" data-floor="{{ strtolower($route->floor) }}">
                                <td><strong>{{ $route->building }}</strong></td>
                                <td>{{ $route->floor }}</td>
                                <td>{{ optional($route->created_at)->format('Y-m-d') ?? 'N/A' }}</td>
                                <td>
                                    <span class="admin-er-status-badge is-active">
                                        <i class="fas fa-circle"></i> Active
                                    </span>
                                </td>
                                <td style="text-align: center;">
                                    <div class="admin-er-actions-cell">
                                        <button
                                            type="button"
                                            class="admin-er-action-btn edit-btn open-edit-route-modal"
                                            title="Edit Route"
                                            data-id="{{ $route->id }}"
                                            data-building="{{ $route->building }}"
                                            data-floor="{{ $route->floor }}"
                                            data-image="{{ $route->image ? asset('storage/' . $route->image) : '' }}"
                                        >
                                            <i class="fas fa-pencil-alt"></i>
                                        </button>

                                        <form action="{{ route('superadmin.emergency.delete', $route->id) }}" method="POST" class="admin-er-delete-form js-er-delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="admin-er-action-btn delete-btn" title="Delete Route">
                                                <i class="far fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($routes->hasPages())
                <div class="admin-emergency-pagination-wrapper">
                    {{ $routes->links('pagination::bootstrap-5') }}
                </div>
            @endif
        @endif
    </div>
</div>

{{-- ADD MODAL --}}
<div class="admin-er-modal-backdrop" id="addRouteModal">
    <div class="admin-er-modal">
        <div class="admin-er-modal-header">
            <h2>Add Emergency Route</h2>
            <button type="button" class="admin-er-modal-close" id="closeAddRouteModal">&times;</button>
        </div>

        <div class="admin-er-modal-body">
            <form action="{{ route('superadmin.emergency.store') }}" method="POST" enctype="multipart/form-data" id="addEmergencyRouteForm">
                @csrf

                <div class="admin-er-form-group">
                    <div class="admin-er-label-flex">
                        <label>Building</label>
                        <div class="admin-er-segmented-control">
                            <label>
                                <input type="radio" name="building_mode" value="existing" checked>
                                <span>Existing</span>
                            </label>
                            <label>
                                <input type="radio" name="building_mode" value="new">
                                <span>New</span>
                            </label>
                        </div>
                    </div>

                    <div id="existingBuildingGroup">
                        <select name="building" id="existing_building" class="admin-er-input" required>
                            <option value="" disabled selected>Select Building...</option>
                            @foreach($existingBuildings as $building)
                                <option value="{{ $building }}">{{ $building }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div id="newBuildingGroup" style="display:none;">
                        <input type="text" name="new_building" id="new_building" class="admin-er-input" placeholder="e.g. College of IT" disabled>
                    </div>
                </div>

                <div class="admin-er-form-group">
                    <div class="admin-er-label-flex">
                        <label>Floor / Level</label>
                        <div class="admin-er-segmented-control">
                            <label>
                                <input type="radio" name="floor_mode" value="existing" checked>
                                <span>Existing</span>
                            </label>
                            <label>
                                <input type="radio" name="floor_mode" value="new">
                                <span>New</span>
                            </label>
                        </div>
                    </div>

                    <div id="existingFloorGroup">
                        <select name="floor" id="existing_floor" class="admin-er-input" required>
                            <option value="" disabled selected>Select Floor...</option>
                            @foreach($defaultFloors as $floor)
                                <option value="{{ $floor }}">{{ $floor }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div id="newFloorGroup" style="display:none;">
                        <input type="text" name="new_floor" id="new_floor" class="admin-er-input" placeholder="e.g. Basement" disabled>
                    </div>
                </div>

                <div class="admin-er-form-group" style="margin-top: 24px;">
                    <label for="image">Route Image Map</label>
                    <div class="admin-er-file-upload-wrapper">
                        <input type="file" id="image" name="image" class="admin-er-file-input" accept=".jpg,.jpeg,.png,.webp" required>
                        <label for="image" class="admin-er-file-label" id="fileUploadLabel">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <span class="admin-er-file-text">Click to browse or drag image here</span>
                            <span class="admin-er-file-hint">JPG, PNG, WEBP allowed</span>
                        </label>
                    </div>

                    <div class="admin-er-image-preview-container" id="imagePreviewContainer" style="display: none;">
                        <img id="imagePreview" src="" alt="Image Preview">
                        <button type="button" class="admin-er-remove-image" id="removeImageBtn"><i class="fas fa-times"></i></button>
                    </div>
                </div>

                <div class="admin-er-form-actions">
                    <button type="button" class="admin-er-btn admin-er-btn-cancel" id="cancelAddRouteModal">Cancel</button>
                    <button type="submit" class="admin-er-btn admin-er-btn-primary">
                        <i class="fas fa-save"></i> Save Route
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- EDIT MODAL --}}
<div class="admin-er-modal-backdrop" id="editRouteModal">
    <div class="admin-er-modal">
        <div class="admin-er-modal-header">
            <h2>Edit Emergency Route</h2>
            <button type="button" class="admin-er-modal-close" id="closeEditRouteModal">&times;</button>
        </div>

        <div class="admin-er-modal-body">
            <form method="POST" enctype="multipart/form-data" id="editEmergencyRouteForm">
                @csrf
                @method('PATCH')

                <div class="admin-er-form-group">
                    <div class="admin-er-label-flex">
                        <label>Building</label>
                        <div class="admin-er-segmented-control">
                            <label>
                                <input type="radio" name="building_mode" value="existing" checked>
                                <span>Existing</span>
                            </label>
                            <label>
                                <input type="radio" name="building_mode" value="new">
                                <span>New</span>
                            </label>
                        </div>
                    </div>

                    <div id="editExistingBuildingGroup">
                        <select name="building" id="edit_existing_building" class="admin-er-input" required>
                            <option value="" disabled>Select Building...</option>
                            @foreach($existingBuildings as $building)
                                <option value="{{ $building }}">{{ $building }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div id="editNewBuildingGroup" style="display:none;">
                        <input type="text" name="new_building" id="edit_new_building" class="admin-er-input" placeholder="e.g. College of IT" disabled>
                    </div>
                </div>

                <div class="admin-er-form-group">
                    <div class="admin-er-label-flex">
                        <label>Floor / Level</label>
                        <div class="admin-er-segmented-control">
                            <label>
                                <input type="radio" name="floor_mode" value="existing" checked>
                                <span>Existing</span>
                            </label>
                            <label>
                                <input type="radio" name="floor_mode" value="new">
                                <span>New</span>
                            </label>
                        </div>
                    </div>

                    <div id="editExistingFloorGroup">
                        <select name="floor" id="edit_existing_floor" class="admin-er-input" required>
                            <option value="" disabled>Select Floor...</option>
                            @foreach($defaultFloors as $floor)
                                <option value="{{ $floor }}">{{ $floor }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div id="editNewFloorGroup" style="display:none;">
                        <input type="text" name="new_floor" id="edit_new_floor" class="admin-er-input" placeholder="e.g. Basement" disabled>
                    </div>
                </div>

                <div class="admin-er-form-group" style="margin-top: 24px;">
                    <label for="edit_image">Replace Route Image Map (Optional)</label>
                    <div class="admin-er-file-upload-wrapper">
                        <input type="file" id="edit_image" name="image" class="admin-er-file-input" accept=".jpg,.jpeg,.png,.webp">
                        <label for="edit_image" class="admin-er-file-label" id="editFileUploadLabel">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <span class="admin-er-file-text" id="editFileText">Click to browse or drag image here</span>
                            <span class="admin-er-file-hint">JPG, PNG, WEBP allowed</span>
                        </label>
                    </div>

                    <div class="admin-er-image-preview-container" id="editImagePreviewContainer" style="display: none;">
                        <img id="editImagePreview" src="" alt="Image Preview">
                        <button type="button" class="admin-er-remove-image" id="editRemoveImageBtn"><i class="fas fa-times"></i></button>
                    </div>
                </div>

                <div class="admin-er-form-actions">
                    <button type="button" class="admin-er-btn admin-er-btn-cancel" id="cancelEditRouteModal">Cancel</button>
                    <button type="submit" class="admin-er-btn admin-er-btn-primary">
                        <i class="fas fa-save"></i> Update Route
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const addModal = document.getElementById('addRouteModal');
    const editModal = document.getElementById('editRouteModal');

    const openAddBtn = document.getElementById('openAddRouteModal');
    const closeAddBtn = document.getElementById('closeAddRouteModal');
    const cancelAddBtn = document.getElementById('cancelAddRouteModal');

    const closeEditBtn = document.getElementById('closeEditRouteModal');
    const cancelEditBtn = document.getElementById('cancelEditRouteModal');

    function toggleModal(modal, show) {
        if (!modal) return;
        if (show) {
            modal.classList.add('show');
            document.body.style.overflow = 'hidden';
        } else {
            modal.classList.remove('show');
            document.body.style.overflow = '';
        }
    }

    if (openAddBtn) openAddBtn.addEventListener('click', () => toggleModal(addModal, true));
    if (closeAddBtn) closeAddBtn.addEventListener('click', () => toggleModal(addModal, false));
    if (cancelAddBtn) cancelAddBtn.addEventListener('click', () => toggleModal(addModal, false));

    if (closeEditBtn) closeEditBtn.addEventListener('click', () => toggleModal(editModal, false));
    if (cancelEditBtn) cancelEditBtn.addEventListener('click', () => toggleModal(editModal, false));

    [addModal, editModal].forEach(modal => {
        if (!modal) return;
        modal.addEventListener('click', function(e) {
            if (e.target === modal) toggleModal(modal, false);
        });
    });

    function setupModeSwitch(radioName, existingGroupId, newGroupId, existingInputId, newInputId) {
        document.querySelectorAll(`input[name="${radioName}"]`).forEach(radio => {
            radio.addEventListener('change', function() {
                const existingGroup = document.getElementById(existingGroupId);
                const newGroup = document.getElementById(newGroupId);
                const existingInput = document.getElementById(existingInputId);
                const newInput = document.getElementById(newInputId);

                if (this.value === 'existing') {
                    existingGroup.style.display = 'block';
                    newGroup.style.display = 'none';
                    existingInput.disabled = false;
                    newInput.disabled = true;
                } else {
                    existingGroup.style.display = 'none';
                    newGroup.style.display = 'block';
                    existingInput.disabled = true;
                    newInput.disabled = false;
                }
            });
        });
    }

    setupModeSwitch('building_mode', 'existingBuildingGroup', 'newBuildingGroup', 'existing_building', 'new_building');
    setupModeSwitch('floor_mode', 'existingFloorGroup', 'newFloorGroup', 'existing_floor', 'new_floor');
    setupModeSwitch('building_mode', 'editExistingBuildingGroup', 'editNewBuildingGroup', 'edit_existing_building', 'edit_new_building');
    setupModeSwitch('floor_mode', 'editExistingFloorGroup', 'editNewFloorGroup', 'edit_existing_floor', 'edit_new_floor');

    function setupImagePreview(fileInputId, fileLabelId, fileTextSelector, previewContainerId, previewImageId, removeBtnId) {
        const fileInput = document.getElementById(fileInputId);
        const fileLabel = document.getElementById(fileLabelId);
        const previewContainer = document.getElementById(previewContainerId);
        const imagePreview = document.getElementById(previewImageId);
        const removeBtn = document.getElementById(removeBtnId);
        const fileText = document.querySelector(fileTextSelector);

        if (!fileInput || !fileLabel || !previewContainer || !imagePreview || !removeBtn || !fileText) return;

        function resetPreview(defaultText = 'Click to browse or drag image here') {
            fileInput.value = '';
            fileText.textContent = defaultText;
            fileLabel.classList.remove('has-file');
            previewContainer.style.display = 'none';
            imagePreview.src = '';
        }

        fileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (!file) {
                resetPreview();
                return;
            }

            fileText.textContent = file.name;
            fileLabel.classList.add('has-file');

            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.src = e.target.result;
                previewContainer.style.display = 'block';
            };
            reader.readAsDataURL(file);
        });

        removeBtn.addEventListener('click', function() {
            resetPreview();
        });

        return { resetPreview, previewContainer, imagePreview, fileText, fileLabel };
    }

    const addImagePreview = setupImagePreview(
        'image',
        'fileUploadLabel',
        '#fileUploadLabel .admin-er-file-text',
        'imagePreviewContainer',
        'imagePreview',
        'removeImageBtn'
    );

    const editImagePreview = setupImagePreview(
        'edit_image',
        'editFileUploadLabel',
        '#editFileUploadLabel .admin-er-file-text',
        'editImagePreviewContainer',
        'editImagePreview',
        'editRemoveImageBtn'
    );

    const editForm = document.getElementById('editEmergencyRouteForm');

    document.querySelectorAll('.open-edit-route-modal').forEach(button => {
        button.addEventListener('click', function() {
            const routeId = this.dataset.id;
            const building = this.dataset.building || '';
            const floor = this.dataset.floor || '';
            const image = this.dataset.image || '';

            editForm.action = `/superadmin/emergency-routes/${routeId}`;

            const editExistingBuilding = document.getElementById('edit_existing_building');
            const editNewBuilding = document.getElementById('edit_new_building');
            const editExistingFloor = document.getElementById('edit_existing_floor');
            const editNewFloor = document.getElementById('edit_new_floor');

            const buildingExists = Array.from(editExistingBuilding.options).some(option => option.value === building);
            const floorExists = Array.from(editExistingFloor.options).some(option => option.value === floor);

            if (buildingExists) {
                document.querySelector('#editRouteModal input[name="building_mode"][value="existing"]').checked = true;
                document.getElementById('editExistingBuildingGroup').style.display = 'block';
                document.getElementById('editNewBuildingGroup').style.display = 'none';
                editExistingBuilding.disabled = false;
                editNewBuilding.disabled = true;
                editExistingBuilding.value = building;
                editNewBuilding.value = '';
            } else {
                document.querySelector('#editRouteModal input[name="building_mode"][value="new"]').checked = true;
                document.getElementById('editExistingBuildingGroup').style.display = 'none';
                document.getElementById('editNewBuildingGroup').style.display = 'block';
                editExistingBuilding.disabled = true;
                editNewBuilding.disabled = false;
                editExistingBuilding.value = '';
                editNewBuilding.value = building;
            }

            if (floorExists) {
                document.querySelector('#editRouteModal input[name="floor_mode"][value="existing"]').checked = true;
                document.getElementById('editExistingFloorGroup').style.display = 'block';
                document.getElementById('editNewFloorGroup').style.display = 'none';
                editExistingFloor.disabled = false;
                editNewFloor.disabled = true;
                editExistingFloor.value = floor;
                editNewFloor.value = '';
            } else {
                document.querySelector('#editRouteModal input[name="floor_mode"][value="new"]').checked = true;
                document.getElementById('editExistingFloorGroup').style.display = 'none';
                document.getElementById('editNewFloorGroup').style.display = 'block';
                editExistingFloor.disabled = true;
                editNewFloor.disabled = false;
                editExistingFloor.value = '';
                editNewFloor.value = floor;
            }

            if (editImagePreview) {
                if (image) {
                    editImagePreview.imagePreview.src = image;
                    editImagePreview.previewContainer.style.display = 'block';
                    editImagePreview.fileText.textContent = 'Current uploaded image';
                    editImagePreview.fileLabel.classList.add('has-file');
                } else {
                    editImagePreview.resetPreview();
                }
            }

            toggleModal(editModal, true);
        });
    });

    document.querySelectorAll('.js-er-delete-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            Swal.fire({
                title: 'Delete this route?',
                text: 'This emergency route will be permanently removed.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it',
                cancelButtonText: 'Cancel',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    const searchInput = document.getElementById('adminEmergencySearch');
    const tableRows = document.querySelectorAll('#adminEmergencyTableBody tr');

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const keyword = this.value.trim().toLowerCase();

            tableRows.forEach(row => {
                const building = row.dataset.building || '';
                const floor = row.dataset.floor || '';
                const isMatch = building.includes(keyword) || floor.includes(keyword);

                row.style.display = isMatch ? '' : 'none';
            });
        });
    }
});
</script>
@endsection