@extends('layouts.app')

@section('title', 'Visitation Form - PLV Website')

@section('content')
@php
    $fullName = trim(Auth::user()->name ?? '');
    $nameParts = preg_split('/\s+/', $fullName);

    $lastName = count($nameParts) > 1 ? array_pop($nameParts) : '';
    $firstName = implode(' ', $nameParts);

    $buildings = ($offices ?? collect())->pluck('building')->unique()->values();

@endphp

<section class="user-visitation-page">

    @if(isset($remainingRequests) && $remainingRequests > 0)
        <div class="user-visitation-limit-note">
            You can submit <strong>{{ $remainingRequests }}</strong> more visitation request{{ $remainingRequests === 1 ? '' : 's' }} within the next 24 hours.
        </div>
    @endif

    <section class="user-visitation-header">
        <h1 class="user-visitation-title">Schedule a Visit</h1>
        <p class="user-visitation-subtitle">Complete the steps below to request campus access.</p>
    </section>

    <div class="user-visitation-content-wrapper {{ (!empty($limitReached) || !empty($hasActiveApprovedVisitation)) ? 'is-limited' : '' }}">

        <section class="user-visitation-stepper">
            <div class="user-visitation-step-indicator">
                <div class="user-visitation-step active" data-step="1">
                    <div class="user-visitation-step-number">1</div>
                    <div class="user-visitation-step-label">Personal Info</div>
                </div>
                <div class="user-visitation-step-divider"></div>
                <div class="user-visitation-step" data-step="2">
                    <div class="user-visitation-step-number">2</div>
                    <div class="user-visitation-step-label">Location</div>
                </div>
                <div class="user-visitation-step-divider"></div>
                <div class="user-visitation-step" data-step="3">
                    <div class="user-visitation-step-number">3</div>
                    <div class="user-visitation-step-label">Schedule</div>
                </div>
            </div>
        </section>

        <section class="user-visitation-card">
            <div class="user-visitation-form-body">
                <form method="POST" action="{{ route('visitation.submit') }}" enctype="multipart/form-data" id="visitationForm" novalidate>
                    @csrf
                    <input type="hidden" name="current_step" id="current_step" value="{{ old('current_step', 1) }}">

                    <div class="user-visitation-form-section" id="section1">
                        <h3 class="user-visitation-section-title">1. Personal Information</h3>

                        <div class="user-visitation-form-row">
                            <div class="user-visitation-form-group">
                                <label for="first_name">First Name</label>
                                <input type="text" id="first_name" name="first_name" class="user-visitation-form-control"
                                        placeholder="Jane"
                                        value="{{ old('first_name', $firstName) }}"
                                        pattern="[A-Za-z\s\-]+"
                                        required>
                            </div>

                            <div class="user-visitation-form-group">
                                <label for="last_name">Last Name</label>
                                <input type="text" id="last_name" name="last_name" class="user-visitation-form-control"
                                        placeholder="Doe"
                                        value="{{ old('last_name', $lastName) }}"
                                        pattern="[A-Za-z\s\-]+"
                                        required>
                            </div>
                        </div>

                        <div class="user-visitation-form-row">
                            <div class="user-visitation-form-group">
                                <label for="email">Email Address</label>
                                <input type="email"
                                        id="email"
                                        name="email"
                                        class="user-visitation-form-control"
                                        placeholder="jane@example.com"
                                        value="{{ old('email', Auth::user()->email) }}"
                                        readonly>
                            </div>

                            <div class="user-visitation-form-group">
                                <label for="phone_number">Phone Number</label>
                                <input type="text"
                                        id="phone_number"
                                        name="phone_number"
                                        class="user-visitation-form-control"
                                        placeholder="09XXXXXXXXX"
                                        value="{{ old('phone_number', Auth::user()->phone_number) }}"
                                        readonly>
                            </div>
                        </div>

                        <div class="user-visitation-form-group">
                            <label for="purpose">Purpose of Visit</label>
                            <textarea id="purpose" name="purpose" class="user-visitation-form-control" rows="4" placeholder="Please describe why you are visiting..." required>{{ old('purpose') }}</textarea>
                        </div>

                        <div class="user-visitation-form-actions">
                            <button type="button" class="user-visitation-btn user-visitation-btn-ghost" disabled>
                                <i class="fas fa-arrow-left"></i> Back
                            </button>

                            <button type="button" class="user-visitation-btn user-visitation-btn-dark user-visitation-next-button" onclick="nextSection(1)">
                                Next Step <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>

                    <div class="user-visitation-form-section hidden" id="section2">
                        <h3 class="user-visitation-section-title">2. Destination Details</h3>

                        <div class="user-visitation-form-row">
                            <div class="user-visitation-form-group">
                                <label for="building">Building</label>
                                <select id="building" name="building" class="user-visitation-form-control" required>
                                    <option value="" disabled {{ old('building') ? '' : 'selected' }}>Select building...</option>
                                    @foreach($buildings as $building)
                                        <option value="{{ $building }}" {{ old('building') == $building ? 'selected' : '' }}>
                                            {{ $building }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="user-visitation-form-group">
                                <label for="floor_level_display">Floor / Level</label>
                                <input
                                    type="text"
                                    id="floor_level_display"
                                    class="user-visitation-form-control"
                                    placeholder="Auto-filled based on selected office"
                                    readonly
                                >
                                <input type="hidden" id="floor_level" name="floor_level" value="{{ old('floor_level') }}">
                            </div>
                        </div>

                        <div class="user-visitation-form-group">
                            <label for="office">Specific Room / Office</label>
                            <select id="office" name="office" class="user-visitation-form-control" required>
                                <option value="" disabled {{ old('office') ? '' : 'selected' }}>Select room or office...</option>
                            </select>
                            <small id="officeAvailabilityNotice" class="user-visitation-office-note"></small>
                        </div>

                        <div class="user-visitation-form-group">
                            <label for="additional_notes">Additional Notes</label>
                            <textarea id="additional_notes" name="additional_notes" class="user-visitation-form-control" rows="4" placeholder="Any special requirements or notes...">{{ old('additional_notes') }}</textarea>
                        </div>

                        <div class="user-visitation-form-actions">
                            <button type="button" class="user-visitation-btn user-visitation-btn-ghost" onclick="prevSection(2)">
                                <i class="fas fa-arrow-left"></i> Back
                            </button>

                            <button type="button" class="user-visitation-btn user-visitation-btn-dark user-visitation-next-button" onclick="nextSection(2)">
                                Next Step <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>

                    <div class="user-visitation-form-section hidden" id="section3">
                        <h3 class="user-visitation-section-title">3. Schedule & Verification</h3>

                        <div class="user-visitation-form-row">
                            <div class="user-visitation-form-group">
                                <label for="visit_date">Date of Visit</label>
                                <input type="date" id="visit_date" name="visit_date" class="user-visitation-form-control" value="{{ old('visit_date') }}" min="{{ date('Y-m-d') }}" required>
                            </div>

                            <div class="user-visitation-form-group">
                                <label for="visit_time">Expected Time</label>
                                <select id="visit_time" name="visit_time" class="user-visitation-form-control" required>
                                    <option value="" disabled {{ old('visit_time') ? '' : 'selected' }}></option>
                                    <option value="9:00 AM" {{ old('visit_time') == '9:00 AM' ? 'selected' : '' }}>9:00 AM</option>
                                    <option value="10:00 AM" {{ old('visit_time') == '10:00 AM' ? 'selected' : '' }}>10:00 AM</option>
                                    <option value="11:00 AM" {{ old('visit_time') == '11:00 AM' ? 'selected' : '' }}>11:00 AM</option>
                                    <option value="1:00 PM" {{ old('visit_time') == '1:00 PM' ? 'selected' : '' }}>1:00 PM</option>
                                    <option value="2:00 PM" {{ old('visit_time') == '2:00 PM' ? 'selected' : '' }}>2:00 PM</option>
                                    <option value="3:00 PM" {{ old('visit_time') == '3:00 PM' ? 'selected' : '' }}>3:00 PM</option>
                                    <option value="4:00 PM" {{ old('visit_time') == '4:00 PM' ? 'selected' : '' }}>4:00 PM</option>
                                </select>
                            </div>
                        </div>

                        <div class="user-visitation-form-group">
                            <label for="attachment">Upload Valid ID</label>

                            <label for="attachment" class="user-visitation-upload-box">
                                <input type="file"
                                    id="attachment"
                                    name="attachment"
                                    class="user-visitation-file-input"
                                    accept=".jpg,.jpeg,.png,.pdf"
                                    required>
                                <div class="user-visitation-upload-box-icon">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                </div>
                                <p class="user-visitation-upload-box-title">Click to upload your valid ID</p>
                                <p class="user-visitation-upload-box-subtitle">PNG, JPG, JPEG, or PDF only (Max 5MB)</p>
                                <p class="user-visitation-upload-file-name" id="upload-file-name">No file chosen</p>
                            </label>
                        </div>

                        <div class="user-visitation-form-check-row">
                            <label class="user-visitation-checkbox-inline">
                                <input type="checkbox" id="confirm_visit" name="confirm_visit" required>
                                <span class="user-visitation-custom-checkbox"></span>
                                <span class="user-visitation-checkbox-text">
                                    I confirm that the information provided is accurate and I agree to follow the campus rules and regulations during my visit.
                                </span>
                            </label>
                        </div>

                        <div class="user-visitation-form-actions">
                            <button type="button" class="user-visitation-btn user-visitation-btn-ghost" onclick="prevSection(3)">
                                <i class="fas fa-arrow-left"></i> Back
                            </button>

                            <button type="submit" class="user-visitation-btn user-visitation-btn-submit-green user-visitation-submit-button">
                                Submit Request 
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </section>

        @if(!empty($hasActiveApprovedVisitation) || !empty($limitReached))
            <div class="user-visitation-limit-overlay">
                <div class="user-visitation-limit-overlay-card">
                    <div class="user-visitation-limit-overlay-icon">
                        <i class="fas {{ !empty($hasActiveApprovedVisitation) ? 'fa-check-circle' : 'fa-clock' }}"></i>
                    </div>

                    @if(!empty($hasActiveApprovedVisitation))
                        <h2 class="user-visitation-limit-overlay-title">Approved Visitation Already Exists</h2>
                        <p class="user-visitation-limit-overlay-text">
                            You already have an approved visitation request. Please proceed to the campus on your scheduled date and time.
                        </p>
                    @elseif(!empty($limitReached))
                        <h2 class="user-visitation-limit-overlay-title">Visitation Request Limit Reached</h2>
                        <p class="user-visitation-limit-overlay-text">
                            You have reached the maximum number of visitation requests allowed within a 24-hour period.
                            Please try again later.
                        </p>
                    @endif
                </div>
            </div>
        @endif

    </div>

</section>

<script>
    const swalTheme = window.swalTheme || {
        popup: 'custom-swal-popup',
        title: 'custom-swal-title',
        htmlContainer: 'custom-swal-text',
        confirmButton: 'custom-swal-btn',
        cancelButton: 'custom-swal-btn custom-swal-cancel-btn'
    };

    function showSection(step) {
        document.querySelectorAll('.user-visitation-form-section').forEach(section => {
            section.classList.add('hidden');
        });

        const targetSection = document.getElementById(`section${step}`);
        if (targetSection) {
            targetSection.classList.remove('hidden');
        }

        document.getElementById('current_step').value = step;
        updateStepUI(step);
    }

    function updateStepUI(activeStep) {
        const steps = document.querySelectorAll('.user-visitation-step');

        steps.forEach((step, index) => {
            step.classList.remove('active', 'completed');
            const stepNumber = step.querySelector('.user-visitation-step-number');
            const stepIndex = index + 1;

            if (stepIndex < activeStep) {
                step.classList.add('completed');
                stepNumber.innerHTML = '<i class="fas fa-check"></i>';
            } else {
                stepNumber.textContent = stepIndex;
            }

            if (stepIndex === activeStep) {
                step.classList.add('active');
                stepNumber.textContent = stepIndex;
            }
        });
    }

    function nextSection(currentSection) {
        const section = document.getElementById(`section${currentSection}`);
        const inputs = section.querySelectorAll('input[required], select[required], textarea[required]');
        let errors = [];

        inputs.forEach(input => {
            input.classList.remove('error');

            if (input.type === "checkbox") {
                if (!input.checked) {
                    errors.push('You must confirm the checkbox before proceeding.');
                    input.classList.add('error');
                }
                return;
            }

            if (input.name === "first_name" || input.name === "last_name") {
                const namePattern = /^[A-Za-z\s\-]+$/;

                if (!input.value.trim()) {
                    errors.push(`${input.name === 'first_name' ? 'First' : 'Last'} name is required.`);
                    input.classList.add('error');
                    return;
                }

                if (!namePattern.test(input.value.trim())) {
                    errors.push(`${input.name === 'first_name' ? 'First' : 'Last'} name must contain letters only.`);
                    input.classList.add('error');
                    return;
                }
            }

            if (input.type === "email") {
                const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                if (!input.value.trim()) {
                    errors.push('Email is required.');
                    input.classList.add('error');
                    return;
                }

                if (!emailPattern.test(input.value.trim())) {
                    errors.push('Please enter a valid email address.');
                    input.classList.add('error');
                    return;
                }
            }

            if (input.name === "purpose") {
                if (!input.value.trim()) {
                    errors.push('Purpose of visit is required.');
                    input.classList.add('error');
                    return;
                }
            }

            if (!input.value.trim()) {
                const label = input.closest('.user-visitation-form-group')?.querySelector('label');
                errors.push(label ? `${label.textContent.trim()} is required.` : 'This field is required.');
                input.classList.add('error');
            }
        });

        if (errors.length > 0) {
            const uniqueErrors = [...new Set(errors)];

            Swal.fire({
                icon: 'error',
                title: 'Please complete the required fields',
                html: uniqueErrors.map(error => `<div class="user-form-error-item">• ${error}</div>`).join(''),
                confirmButtonColor: '#ef4444',
                customClass: swalTheme
            });
            return false;
        }

        showSection(currentSection + 1);
    }

    function prevSection(currentSection) {
        showSection(currentSection - 1);
    }
    const unavailableOfficeCodes = @json($unavailableOfficeCodes ?? []);

    const officeDirectory = @json(
        ($offices ?? collect())
            ->groupBy('building')
            ->map(function ($buildingGroup) {
                return $buildingGroup->mapWithKeys(function ($office) {
                    return [
                        $office->office_name => [
                            'floor' => $office->floor_level,
                            'code' => $office->assigned_office,
                        ]
                    ];
                });
            })
    );

    function updateOfficeOptions(selectedOffice = '') {
        const building = document.getElementById("building").value;
        const office = document.getElementById("office");

        office.innerHTML = "";

        const defaultOption = document.createElement("option");
        defaultOption.value = "";
        defaultOption.textContent = "Select room or office...";
        defaultOption.disabled = true;
        defaultOption.selected = !selectedOffice;
        office.appendChild(defaultOption);

        if (officeDirectory[building]) {
            Object.keys(officeDirectory[building]).forEach(room => {
                const roomData = officeDirectory[building][room];
                const isUnavailable = unavailableOfficeCodes.includes(roomData.code);

                const option = document.createElement("option");
                option.value = room;
                option.textContent = isUnavailable
                    ? `${room} — Currently not available`
                    : room;

                option.disabled = isUnavailable;

                if (selectedOffice === room && !isUnavailable) {
                    option.selected = true;
                }

                office.appendChild(option);
            });
        }

        syncFloorWithOffice();
        updateOfficeAvailabilityNotice();
    }

    function syncFloorWithOffice() {
        const building = document.getElementById("building").value;
        const office = document.getElementById("office").value;
        const floorLevel = document.getElementById("floor_level");
        const floorLevelDisplay = document.getElementById("floor_level_display");

        let floor = "";

        if (building && office && officeDirectory[building] && officeDirectory[building][office]) {
            floor = officeDirectory[building][office].floor;
        }

        floorLevel.value = floor;
        floorLevelDisplay.value = floor;
    }

    function updateOfficeAvailabilityNotice() {
        const building = document.getElementById("building").value;
        const officeNotice = document.getElementById("officeAvailabilityNotice");

        if (!officeNotice) return;

        if (!building || !officeDirectory[building]) {
            officeNotice.textContent = '';
            return;
        }

        const offices = Object.values(officeDirectory[building]);
        const allUnavailable = offices.length > 0 && offices.every(item => unavailableOfficeCodes.includes(item.code));

        if (allUnavailable) {
            officeNotice.textContent = 'All offices in this building are currently not available.';
        } else {
            officeNotice.textContent = '';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const oldBuilding = @json(old('building'));
        const oldOffice = @json(old('office'));
        const oldStep = Number(@json(old('current_step', 1)));
        const limitReached = @json(!empty($limitReached));
        const hasActiveApprovedVisitation = @json(!empty($hasActiveApprovedVisitation));

        if (oldBuilding) {
            document.getElementById('building').value = oldBuilding;
            updateOfficeOptions(oldOffice);
        }

        const attachmentInput = document.getElementById('attachment');
        if (attachmentInput) {
            attachmentInput.addEventListener('change', function () {
                const file = this.files[0];
                const fileNameElement = document.getElementById('upload-file-name');

                if (!file) {
                    fileNameElement.textContent = 'No file chosen';
                    return;
                }

                const allowedTypes = [
                    'image/jpeg',
                    'image/jpg',
                    'image/png',
                    'application/pdf'
                ];

                const maxSize = 5 * 1024 * 1024;

                if (!allowedTypes.includes(file.type)) {
                    this.value = '';
                    fileNameElement.textContent = 'No file chosen';

                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid file type',
                        text: 'Please upload a JPG, JPEG, PNG, or PDF file only.',
                        confirmButtonColor: '#ef4444',
                        customClass: swalTheme
                    });

                    showSection(3);
                    return;
                }

                if (file.size > maxSize) {
                    this.value = '';
                    fileNameElement.textContent = 'No file chosen';

                    Swal.fire({
                        icon: 'error',
                        title: 'File too large',
                        text: 'Your valid ID must not exceed 5MB.',
                        confirmButtonColor: '#ef4444',
                        customClass: swalTheme
                    });

                    showSection(3);
                    return;
                }

                fileNameElement.textContent = file.name;
            });
        }

        if (limitReached || hasActiveApprovedVisitation) {
            const form = document.getElementById('visitationForm');
            if (form) {
                form.querySelectorAll('input, select, textarea, button').forEach(el => {
                    el.disabled = true;
                });
            }
        }

        showSection(oldStep);
    });

    document.getElementById('building').addEventListener('change', function () {
        document.getElementById('office').value = '';
        updateOfficeOptions();
    });

    document.getElementById('office').addEventListener('change', function () {
        syncFloorWithOffice();
    });

    document.getElementById('visitationForm').addEventListener('submit', function (e) {
        const limitReached = @json(!empty($limitReached));
        const hasActiveApprovedVisitation = @json(!empty($hasActiveApprovedVisitation));
        if (limitReached || hasActiveApprovedVisitation) {
            e.preventDefault();
            return false;
        }

        const building = document.getElementById('building');
        const floorLevel = document.getElementById('floor_level');
        const office = document.getElementById('office');
        const visitDate = document.getElementById('visit_date');
        const visitTime = document.getElementById('visit_time');
        const attachment = document.getElementById('attachment');
        const confirmVisit = document.getElementById('confirm_visit');

        let errors = [];

        if (!building.value) errors.push('Please select a building.');
        if (!office.value) errors.push('Please select a specific room or office.');
        if (!floorLevel.value) errors.push('Floor level could not be determined. Please re-select the office.');
        if (!visitDate.value) errors.push('Please select the date of visit.');
        if (!visitTime.value) errors.push('Please select the expected time.');
        if (!attachment.files || !attachment.files.length) errors.push('Please upload a valid ID.');
        if (!confirmVisit.checked) errors.push('You must confirm the checkbox before submitting.');

        document.getElementById('current_step').value = 3;

        if (errors.length > 0) {
            e.preventDefault();

            Swal.fire({
                icon: 'error',
                title: 'Please complete the form',
                html: errors.map(error => `<div class="user-form-error-item">• ${error}</div>`).join(''),
                confirmButtonColor: '#ef4444',
                customClass: swalTheme
            });

            showSection(3);
            return false;
        }
    });
</script>
@endsection