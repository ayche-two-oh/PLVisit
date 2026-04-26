@extends('layouts.app')

@section('title', 'Emergency Routes - PLV Website')

@section('content')
<div class="user-emergency-page-container">
    
    <div class="user-emergency-page-header">
        <h1 class="user-emergency-page-title">Emergency Routes</h1>
        <p class="user-emergency-page-subtitle">Familiarize yourself with the emergency evacuation plans for all campus buildings.</p>
    </div>

    <div class="user-emergency-layout-grid">
        
        <div class="user-emergency-controls-sidebar">
            
            <div class="user-emergency-glass-card user-emergency-control-group">
                <h3 class="user-emergency-control-title"><i class="far fa-building"></i> Select Building</h3>
                <div class="user-emergency-options-list" id="buildingSelector">
                    @forelse($emergencyRoutes as $index => $building)
                        <button
                            class="user-emergency-option-btn {{ $index === 0 ? 'active' : '' }}"
                            data-building-index="{{ $index }}"
                        >
                            {{ $building['title'] }}
                        </button>
                    @empty
                        <p>No emergency routes available yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="user-emergency-glass-card user-emergency-control-group">
                <h3 class="user-emergency-control-title"><i class="fas fa-layer-group"></i> Select Floor</h3>
                <div class="user-emergency-floor-grid" id="floorSelector"></div>
            </div>

            <div class="user-emergency-glass-card user-emergency-control-group">
                <h3 class="user-emergency-control-title">
                    <i class="fas fa-info-circle"></i> Map Legend
                </h3>
                <ul class="user-emergency-legend-list">
                    <li>
                        <div class="user-emergency-legend-icon bg-red">
                            <i class="fas fa-route"></i>
                        </div>
                        <span>Emergency Route</span>
                    </li>
                    <li>
                        <div class="user-emergency-legend-icon bg-orange">
                            <i class="fas fa-door-closed"></i>
                        </div>
                        <span>Room</span>
                    </li>
                    <li>
                        <div class="user-emergency-legend-icon bg-black">
                            <i class="fas fa-stairs"></i>
                        </div>
                        <span>Stairs</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="user-emergency-main-display">
            <div class="user-emergency-glass-card user-emergency-map-card">
                
                <div class="user-emergency-map-header">
                    <div>
                        <h2 class="user-emergency-map-title" id="displayBuildingTitle">Emergency Routes</h2>
                        <p class="user-emergency-map-subtitle">
                            <span id="displayFloorTitle">Select a floor</span> Evacuation Plan
                        </p>
                    </div>
                    <div class="user-emergency-warning-badge">
                        <i class="fas fa-exclamation-triangle"></i> In case of fire, use stairs
                    </div>
                </div>

                <div class="user-emergency-map-image-container">
                    <img id="emergencyMapImage" src="" alt="Evacuation Map" class="user-emergency-map-img" style="display:none;">
                    
                    <div class="user-emergency-map-placeholder" id="mapPlaceholder">
                        <i class="fas fa-map"></i>
                        <p>Map not currently available for this selection.</p>
                    </div>
                </div>

                <div class="user-emergency-map-footer">
                    <div class="user-emergency-footer-left">
                        <i class="fas fa-exclamation-triangle text-danger"></i> Emergency Contacts
                    </div>
                    <div class="user-emergency-footer-right">
                        <div class="user-emergency-contact-item">
                            <div class="user-emergency-contact-icon"><i class="fas fa-phone-alt"></i></div>
                            <div class="user-emergency-contact-text">
                                <span>Security</span>
                                <strong>8123-4567</strong>
                            </div>
                        </div>
                        <div class="user-emergency-contact-item">
                            <div class="user-emergency-contact-icon"><i class="fas fa-fire"></i></div>
                            <div class="user-emergency-contact-text">
                                <span>Fire Dept</span>
                                <strong>911</strong>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const emergencyData = @json($emergencyRoutes);

    const buildingButtons = document.querySelectorAll('#buildingSelector .user-emergency-option-btn');
    const floorSelector = document.getElementById('floorSelector');

    const displayBuildingTitle = document.getElementById('displayBuildingTitle');
    const displayFloorTitle = document.getElementById('displayFloorTitle');
    const mapImage = document.getElementById('emergencyMapImage');
    const mapPlaceholder = document.getElementById('mapPlaceholder');

    if (!emergencyData || emergencyData.length === 0) {
        mapImage.style.display = 'none';
        mapPlaceholder.style.display = 'flex';
        return;
    }

    let currentBuildingIndex = 0;
    let currentFloorIndex = 0;

    function renderFloorButtons(buildingIndex) {
        floorSelector.innerHTML = '';

        const selectedBuilding = emergencyData[buildingIndex];
        if (!selectedBuilding || !selectedBuilding.floors || selectedBuilding.floors.length === 0) {
            return;
        }

        selectedBuilding.floors.forEach((floor, index) => {
            const button = document.createElement('button');
            button.className = 'user-emergency-floor-btn' + (index === 0 ? ' active' : '');
            button.textContent = floor.label;
            button.dataset.index = index;

            button.addEventListener('click', function () {
                document.querySelectorAll('#floorSelector .user-emergency-floor-btn').forEach(btn => {
                    btn.classList.remove('active');
                });

                this.classList.add('active');
                currentFloorIndex = parseInt(this.dataset.index);
                updateMapDisplay();
            });

            floorSelector.appendChild(button);
        });

        currentFloorIndex = 0;
    }

    function updateMapDisplay() {
        const buildingData = emergencyData[currentBuildingIndex];
        if (!buildingData || !buildingData.floors || buildingData.floors.length === 0) {
            mapImage.style.display = 'none';
            mapPlaceholder.style.display = 'flex';
            return;
        }

        const floorData = buildingData.floors[currentFloorIndex];
        if (!floorData) {
            mapImage.style.display = 'none';
            mapPlaceholder.style.display = 'flex';
            return;
        }

        displayBuildingTitle.textContent = buildingData.title;
        displayFloorTitle.textContent = floorData.label;

        mapPlaceholder.style.display = 'none';
        mapImage.style.display = 'block';
        mapImage.src = floorData.file;
    }

    mapImage.addEventListener('error', function () {
        mapImage.style.display = 'none';
        mapPlaceholder.style.display = 'flex';
    });

    mapImage.addEventListener('load', function () {
        mapImage.style.display = 'block';
        mapPlaceholder.style.display = 'none';
    });

    buildingButtons.forEach(button => {
        button.addEventListener('click', function () {
            buildingButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');

            currentBuildingIndex = parseInt(this.dataset.buildingIndex);
            renderFloorButtons(currentBuildingIndex);
            updateMapDisplay();
        });
    });

    renderFloorButtons(currentBuildingIndex);
    updateMapDisplay();
});
</script>
@endsection