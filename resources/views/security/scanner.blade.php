@extends('security.layout')

@section('title', 'QR Scanner')

@section('head')
    <script src="https://cdn.jsdelivr.net/npm/@zxing/browser@0.1.5/umd/zxing-browser.min.js"></script>
@endsection

@section('content')
    <section class="security-guard-scanner-page-header">
        <h1 class="security-guard-scanner-page-title">QR Scanner</h1>
        <p class="security-guard-scanner-page-subtitle">Scan visitor QR codes to verify appointments and log entry/exit.</p>
    </section>

    <div class="security-guard-scanner-container">
        <!-- Camera Section -->
        <div class="security-guard-scanner-card security-guard-scanner-main-card">
            <div class="security-guard-scanner-video-wrapper">
                <video id="video" autoplay class="security-guard-scanner-video-element"></video>
                <div class="security-guard-scanner-placeholder" id="scannerPlaceholder">
                    <i class="fas fa-qrcode"></i>
                    <p>Camera is currently inactive</p>
                </div>
            </div>

            <div class="security-guard-scanner-controls-footer">
                <div class="security-guard-scanner-button-group">
                    <button type="button" class="security-guard-scanner-btn security-guard-scanner-btn-start" onclick="startCamera()" id="startBtn">
                        <i class="fas fa-play"></i> Start Camera
                    </button>
                    <button type="button" class="security-guard-scanner-btn security-guard-scanner-btn-stop" onclick="stopCamera()" id="stopCameraBtn" disabled>
                        <i class="fas fa-stop"></i> Stop Camera
                    </button>
                </div>

                <div class="security-guard-scanner-result-display">
                    <input type="text" id="referenceId" class="security-guard-scanner-id-input" placeholder="Waiting for scan..." readonly>
                </div>
            </div>
        </div>
    </div>

    <!-- Visitor Details & Action Modal -->
    <div id="visitorModal" class="security-guard-scanner-modal" style="display: none;">
        <div class="security-guard-scanner-modal-content">
            <div class="security-guard-scanner-modal-header">
                <h3 id="modalTitle">Visitor Details</h3>
                <button type="button" class="security-guard-scanner-modal-close" onclick="closeModal()">&times;</button>
            </div>
            <div class="security-guard-scanner-modal-body">
                <div id="visitorDetails" style="display: none;">
                    <div class="security-guard-scanner-detail-group">
                        <label><i class="fas fa-user"></i> Name</label>
                        <p id="visitorName"></p>
                    </div>
                    <div class="security-guard-scanner-detail-group">
                        <label><i class="fas fa-building"></i> Building</label>
                        <p id="visitorBuilding"></p>
                    </div>
                    <div class="security-guard-scanner-detail-group">
                        <label><i class="fas fa-door-open"></i> Office/Room</label>
                        <p id="visitorOffice"></p>
                    </div>
                    <div class="security-guard-scanner-detail-group">
                        <label><i class="fas fa-floor"></i> Floor</label>
                        <p id="visitorFloor"></p>
                    </div>
                    <div class="security-guard-scanner-detail-group">
                        <label><i class="fas fa-clipboard"></i> Purpose</label>
                        <p id="visitorPurpose"></p>
                    </div>
                    <div class="security-guard-scanner-detail-group">
                        <label><i class="fas fa-calendar"></i> Scheduled Date</label>
                        <p id="visitorDate"></p>
                    </div>
                    <div class="security-guard-scanner-detail-group">
                        <label><i class="fas fa-clock"></i> Scheduled Time</label>
                        <p id="visitorTime"></p>
                    </div>
                    <div class="security-guard-scanner-detail-group">
                        <label><i class="fas fa-info-circle"></i> Status</label>
                        <p id="visitorStatus"></p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="security-guard-scanner-action-buttons" id="actionButtons">
                        <button type="button" class="security-guard-scanner-btn security-guard-scanner-btn-success" onclick="processCheckIn()" id="checkInBtn" style="display: none;">
                            <i class="fas fa-sign-in-alt"></i> Check In
                        </button>
                        <button type="button" class="security-guard-scanner-btn security-guard-scanner-btn-warning" onclick="processCheckOut()" id="checkOutBtn" style="display: none;">
                            <i class="fas fa-sign-out-alt"></i> Check Out
                        </button>
                    </div>
                </div>

                <div id="errorMessage" style="display: none;" class="security-guard-scanner-error-message">
                    <p id="errorText"></p>
                </div>

                <div id="loadingMessage" style="display: none;" class="security-guard-scanner-loading">
                    <i class="fas fa-spinner fa-spin"></i> Processing...
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    let videoStream = null;
    let codeReader = null;
    let scannerControls = null;
    let currentVisitor = null;
    let isScanning = false;

    const videoElement = document.getElementById('video');
    const placeholderElement = document.getElementById('scannerPlaceholder');
    const startBtn = document.getElementById('startBtn');
    const stopBtn = document.getElementById('stopCameraBtn');
    const referenceInput = document.getElementById('referenceId');
    const modal = document.getElementById('visitorModal');

    async function startCamera() {
        try {
            if (!window.isSecureContext || !navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                alert('Camera access requires HTTPS or localhost and a supported browser.');
                return;
            }

            if (isScanning) return;

            resetScanField();
            hideMessages();

            if (!codeReader) {
                codeReader = new ZXingBrowser.BrowserMultiFormatReader();
            }

            const devices = await ZXingBrowser.BrowserCodeReader.listVideoInputDevices();

            if (!devices || devices.length === 0) {
                alert('No camera device found.');
                return;
            }

            const preferredDevice =
                devices.find(device => /back|rear|environment/i.test(device.label)) || devices[0];

            isScanning = true;
            startBtn.disabled = true;
            stopBtn.disabled = false;
            placeholderElement.style.display = 'none';

            scannerControls = await codeReader.decodeFromVideoDevice(
                preferredDevice.deviceId,
                videoElement,
                (result, error) => {
                    if (result) {
                        const scannedText = result.getText ? result.getText() : result.text;
                        const referenceId = (scannedText || '').trim();

                        if (!referenceId) return;

                        referenceInput.value = referenceId;
                        pauseScanner();
                        fetchVisitorDetails(referenceId);
                    }

                    if (error && error.name !== 'NotFoundException') {
                        console.error('ZXing scan error:', error);
                    }
                }
            );

            videoStream = videoElement.srcObject;
        } catch (error) {
            console.error('Camera start error:', error);
            alert('Unable to start camera. Please allow camera permission and make sure your site is using HTTPS.');
            stopCamera();
        }
    }

    function pauseScanner() {
        try {
            if (scannerControls) {
                scannerControls.stop();
                scannerControls = null;
            }

            if (codeReader) {
                codeReader.reset();
            }
        } catch (error) {
            console.error('Pause scanner error:', error);
        } finally {
            isScanning = false;
            startBtn.disabled = false;
            stopBtn.disabled = false;
        }
    }

    function stopCamera() {
        try {
            if (scannerControls) {
                scannerControls.stop();
                scannerControls = null;
            }

            if (codeReader) {
                codeReader.reset();
            }

            if (videoElement.srcObject) {
                videoElement.srcObject.getTracks().forEach(track => track.stop());
                videoElement.srcObject = null;
            }

            if (videoStream) {
                videoStream.getTracks().forEach(track => track.stop());
                videoStream = null;
            }
        } catch (error) {
            console.error('Stop camera error:', error);
        } finally {
            isScanning = false;
            placeholderElement.style.display = 'flex';
            startBtn.disabled = false;
            stopBtn.disabled = true;
            resetScanField();
            closeModal(false);
        }
    }

    async function fetchVisitorDetails(scannedValue) {
        let qrData;

        try {
            qrData = JSON.parse(scannedValue);
        } catch (e) {
            qrData = { reference_id: scannedValue };
        }

        const refId = qrData.reference_id || scannedValue;

        if (!refId) {
            showError('Invalid QR code content.');
            return;
        }

        try {
            showLoading();

            const response = await fetch(`/security-guard/visitor/${encodeURIComponent(refId)}`, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });

            const data = await response.json();

            if (!response.ok || data.status !== 'success') {
                throw new Error(data.message || 'Visitor not found.');
            }

            currentVisitor = data.visitor;
            displayVisitorModal(data.visitor);
        } catch (error) {
            console.error('Fetch visitor error:', error);
            showError(error.message || 'Error fetching visitor details.');
            modal.style.display = 'block';
        }
    }

    function displayVisitorModal(visitor) {
        hideMessages();
        document.getElementById('visitorDetails').style.display = 'block';

        document.getElementById('visitorName').textContent = `${visitor.first_name ?? ''} ${visitor.last_name ?? ''}`.trim() || 'N/A';
        document.getElementById('visitorBuilding').textContent = visitor.building ?? 'N/A';
        document.getElementById('visitorOffice').textContent = visitor.office ?? 'N/A';
        document.getElementById('visitorFloor').textContent = visitor.floor_level ?? 'N/A';
        document.getElementById('visitorPurpose').textContent = visitor.purpose ?? 'N/A';
        document.getElementById('visitorDate').textContent = formatDate(visitor.visit_date);
        document.getElementById('visitorTime').textContent = visitor.visit_time ?? 'N/A';

        const checkInBtn = document.getElementById('checkInBtn');
        const checkOutBtn = document.getElementById('checkOutBtn');
        const statusElement = document.getElementById('visitorStatus');

        checkInBtn.style.display = 'none';
        checkOutBtn.style.display = 'none';

        if (visitor.checked_in_at && !visitor.checked_out_at) {
            statusElement.innerHTML = `<span style="color: green;">✓ Checked In at ${formatTime(visitor.checked_in_at)}</span>`;
            checkOutBtn.style.display = 'inline-block';
        } else if (visitor.checked_out_at) {
            statusElement.innerHTML = `<span style="color: orange;">✓ Checked Out at ${formatTime(visitor.checked_out_at)}</span>`;
        } else {
            statusElement.innerHTML = `<span style="color: blue;">○ Not Checked In</span>`;
            checkInBtn.style.display = 'inline-block';
        }

        modal.style.display = 'block';
    }

    async function processCheckIn() {
        if (!currentVisitor || !currentVisitor.reference_id) return;
        await processVisitorAction('/security-guard/check-in', currentVisitor.reference_id);
    }

    async function processCheckOut() {
        if (!currentVisitor || !currentVisitor.reference_id) return;
        await processVisitorAction('/security-guard/check-out', currentVisitor.reference_id);
    }

    async function processVisitorAction(url, referenceId) {
        try {
            showLoading();

            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ reference_id: referenceId })
            });

            const data = await response.json();

            if (!response.ok || !['success', 'warning'].includes(data.status)) {
                throw new Error(data.message || 'Processing failed.');
            }

            currentVisitor = data.visitor ?? currentVisitor;

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: data.status === 'warning' ? 'warning' : 'success',
                    title: data.status === 'warning' ? 'Notice' : 'Success',
                    text: data.message,
                    timer: 2000,
                    showConfirmButton: false
                });
            } else {
                alert(data.message);
            }

            closeModal(false);
            await startCamera();
        } catch (error) {
            console.error('Visitor action error:', error);
            showError(error.message || 'Something went wrong.');
        }
    }

    function showError(message) {
        document.getElementById('visitorDetails').style.display = 'none';
        document.getElementById('loadingMessage').style.display = 'none';
        document.getElementById('errorMessage').style.display = 'block';
        document.getElementById('errorText').textContent = message;
    }

    function showLoading() {
        document.getElementById('visitorDetails').style.display = 'none';
        document.getElementById('errorMessage').style.display = 'none';
        document.getElementById('loadingMessage').style.display = 'block';
        modal.style.display = 'block';
    }

    function hideMessages() {
        document.getElementById('visitorDetails').style.display = 'none';
        document.getElementById('errorMessage').style.display = 'none';
        document.getElementById('loadingMessage').style.display = 'none';
    }

    function closeModal(resumeScanner = true) {
        modal.style.display = 'none';
        currentVisitor = null;
        hideMessages();

        if (resumeScanner && videoElement.srcObject && !isScanning) {
            startCamera();
        }
    }

    function resetScanField() {
        referenceInput.value = '';
    }

    function formatDate(dateString) {
        if (!dateString) return 'N/A';
        const date = new Date(dateString);
        return isNaN(date.getTime()) ? dateString : date.toLocaleDateString();
    }

    function formatTime(dateTimeString) {
        if (!dateTimeString) return 'N/A';
        const date = new Date(dateTimeString);
        return isNaN(date.getTime())
            ? dateTimeString
            : date.toLocaleTimeString([], { hour: 'numeric', minute: '2-digit' });
    }

    window.addEventListener('click', function(event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    window.addEventListener('beforeunload', stopCamera);
</script>
@endsection
