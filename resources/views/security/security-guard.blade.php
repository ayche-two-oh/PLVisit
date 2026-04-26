@extends('security.layout')

@section('title', 'Security Guard Dashboard')

@section('content')

    <section class="security-guard-dashboard-page-header">
        <h1 class="security-guard-dashboard-page-title">Security Dashboard</h1>
        <p class="security-guard-dashboard-page-subtitle">Overview of approved and active visitors on campus.</p>
    </section>

    <div class="security-guard-dashboard-stats-grid">
        <div class="security-guard-dashboard-stat-card">
            <div class="security-guard-dashboard-stat-icon security-guard-dashboard-icon-blue">
                <i class="far fa-calendar-check"></i>
            </div>
            <div class="security-guard-dashboard-stat-info">
                <p class="security-guard-dashboard-stat-label">Today's Approved</p>
                <h3 class="security-guard-dashboard-stat-value">{{ $todaysApproved }}</h3>
            </div>
        </div>

        <div class="security-guard-dashboard-stat-card">
            <div class="security-guard-dashboard-stat-icon security-guard-dashboard-icon-green">
                <i class="fas fa-user-friends"></i>
            </div>
            <div class="security-guard-dashboard-stat-info">
                <p class="security-guard-dashboard-stat-label">Currently On Campus</p>
                <h3 class="security-guard-dashboard-stat-value">{{ $currentlyOnCampus }}</h3>
            </div>
        </div>

        <div class="security-guard-dashboard-stat-card">
            <div class="security-guard-dashboard-stat-icon security-guard-dashboard-icon-gray">
                <i class="fas fa-sign-out-alt"></i>
            </div>
            <div class="security-guard-dashboard-stat-info">
                <p class="security-guard-dashboard-stat-label">Exited Today</p>
                <h3 class="security-guard-dashboard-stat-value">{{ $exitedToday }}</h3>
            </div>
        </div>

        <div class="security-guard-dashboard-stat-card">
            <div class="security-guard-dashboard-stat-icon security-guard-dashboard-icon-yellow">
                <i class="fas fa-users"></i>
            </div>
            <div class="security-guard-dashboard-stat-info">
                <p class="security-guard-dashboard-stat-label">Total Scheduled</p>
                <h3 class="security-guard-dashboard-stat-value">{{ $totalScheduled }}</h3>
            </div>
        </div>
    </div>

    <div class="security-guard-dashboard-card security-guard-dashboard-mt-4">
        <div class="security-guard-dashboard-toolbar">
            <div class="security-guard-dashboard-search-wrapper">
                <input type="text" id="searchInput" placeholder="Search by name or reference ID..." class="security-guard-dashboard-search-input">
            </div>
            <div class="security-guard-dashboard-filter-wrapper">
               <select id="securityStatusFilter" class="security-guard-dashboard-filter-btn" onchange="filterSecurityTable()">
                    <option value="all">All Statuses</option>
                    <option value="active">Active</option>
                    <option value="exited">Exited</option>
                    <option value="approved_today">Approved Today</option>
                </select>
            </div>
        </div>

        <div class="security-guard-dashboard-table-wrap">
            <table class="security-guard-dashboard-table" id="visitorTable">
                <thead>
                    <tr>
                        <th>Reference ID</th>
                        <th>Visitor Info</th>
                        <th>Destination</th>
                        <th>Schedule</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($visitors as $visitor)
                        <tr class="security-guard-dashboard-visitor-row"
                            data-status="{{ $visitor->completed ? 'exited' : 'active' }}"
                            data-approved-today="{{ \Carbon\Carbon::parse($visitor->updated_at)->isToday() ? 'yes' : 'no' }}">

                            <td class="security-guard-dashboard-searchable-id">
                                <strong class="security-guard-dashboard-reference-id">{{ $visitor->reference_id ?? 'N/A' }}</strong>
                            </td>
                            <td class="security-guard-dashboard-searchable-name">
                                <span class="security-guard-dashboard-table-main-text">{{ $visitor->first_name }} {{ $visitor->last_name }}</span>
                                <span class="security-guard-dashboard-table-sub-text">{{ \Illuminate\Support\Str::limit($visitor->purpose, 30) }}</span>
                            </td>
                            <td>
                                <span class="security-guard-dashboard-table-main-text">{{ $visitor->office }}</span>
                                <span class="security-guard-dashboard-table-sub-text">{{ $visitor->building }}</span>
                            </td>
                            <td>
                                <span class="security-guard-dashboard-table-main-text">{{ \Carbon\Carbon::parse($visitor->visit_date)->isToday() ? 'Today' : \Carbon\Carbon::parse($visitor->visit_date)->format('M d, Y') }}</span>
                                <span class="security-guard-dashboard-table-sub-text">{{ $visitor->visit_time }}</span>
                            </td>
                            <td>
                                @if($visitor->completed)
                                    <span class="security-guard-dashboard-pill security-guard-dashboard-pill-exited"><i class="fas fa-sign-out-alt"></i> Exited</span>
                                @else
                                    <span class="security-guard-dashboard-pill security-guard-dashboard-pill-checked-in"><i class="fas fa-check-circle"></i> Active</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="security-guard-dashboard-empty-state">
                                <i class="fas fa-clipboard-list security-guard-dashboard-empty-icon"></i>
                                <p>No active or approved visitations at the moment.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
            @if ($visitors->hasPages())
            <div class="security-guard-pagination-wrapper">
                {{ $visitors->links('pagination::bootstrap-5') }}
            </div>
            @endif
    </div>
@endsection

@section('scripts')
    <script>
        function filterSecurityTable() {
        const searchValue = document.getElementById('searchInput').value.toLowerCase().trim();
        const statusValue = document.getElementById('securityStatusFilter').value;
        const rows = document.querySelectorAll('.security-guard-dashboard-visitor-row');

        rows.forEach(row => {
            const name = row.querySelector('.security-guard-dashboard-searchable-name').textContent.toLowerCase();
            const refId = row.querySelector('.security-guard-dashboard-searchable-id').textContent.toLowerCase();
            const rowStatus = row.dataset.status;
            const approvedToday = row.dataset.approvedToday;

            const matchesSearch = name.includes(searchValue) || refId.includes(searchValue);

            let matchesStatus = false;

            if (statusValue === 'all') {
                matchesStatus = true;
            } else if (statusValue === 'active') {
                matchesStatus = rowStatus === 'active';
            } else if (statusValue === 'exited') {
                matchesStatus = rowStatus === 'exited';
            } else if (statusValue === 'approved_today') {
                matchesStatus = approvedToday === 'yes';
            }

            row.style.display = (matchesSearch && matchesStatus) ? '' : 'none';
        });
    }

    document.getElementById('searchInput').addEventListener('keyup', filterSecurityTable);
    document.getElementById('securityStatusFilter').addEventListener('change', filterSecurityTable);

    // Optional: refresh once every 24 hours
    setInterval(function () {
        window.location.reload();
    }, 86400000);

    
</script>
@endsection