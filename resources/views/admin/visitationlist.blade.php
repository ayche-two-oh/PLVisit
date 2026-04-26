@extends('admin.layout')

@section('title', 'Visitation Management')

@section('content')

    <section class="visitationlist-admin-page-header">
        <h1 class="visitationlist-admin-page-title">Visitation Management</h1>
        <p class="visitationlist-admin-page-subtitle">Review requests and manage ongoing campus visits.</p>
    </section>

    <div class="visitationlist-admin-stat-grid">
        <div class="visitationlist-admin-stat-card">
            <div class="visitationlist-admin-stat-icon visitationlist-admin-bg-yellow-light visitationlist-admin-text-yellow">
                <i class="far fa-clock"></i>
            </div>
            <div class="visitationlist-admin-stat-details">
                <span class="visitationlist-admin-stat-label">Total Pending</span>
                <h3 class="visitationlist-admin-stat-value">{{ $pendingCount ?? 0 }}</h3>
            </div>
        </div>

        <div class="visitationlist-admin-stat-card">
            <div class="visitationlist-admin-stat-icon visitationlist-admin-bg-blue-light visitationlist-admin-text-blue">
                <i class="fas fa-user-friends"></i>
            </div>
            <div class="visitationlist-admin-stat-details">
                <span class="visitationlist-admin-stat-label">Total Ongoing</span>
                <h3 class="visitationlist-admin-stat-value">{{ $ongoingCount ?? 0 }}</h3>
            </div>
        </div>

        <div class="visitationlist-admin-stat-card">
            <div class="visitationlist-admin-stat-icon visitationlist-admin-bg-green-light visitationlist-admin-text-green">
                <i class="far fa-calendar-check"></i>
            </div>
            <div class="visitationlist-admin-stat-details">
                <span class="visitationlist-admin-stat-label">Approved Today</span>
                <h3 class="visitationlist-admin-stat-value">{{ $approvedTodayCount ?? 0 }}</h3>
            </div>
        </div>

        <div class="visitationlist-admin-stat-card">
            <div class="visitationlist-admin-stat-icon visitationlist-admin-bg-red-light visitationlist-admin-text-red">
                <i class="fas fa-exclamation-circle"></i>
            </div>
            <div class="visitationlist-admin-stat-details">
                <span class="visitationlist-admin-stat-label">Rejected Today</span>
                <h3 class="visitationlist-admin-stat-value">{{ $rejectedTodayCount ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <div class="visitationlist-admin-card">

        <div class="visitationlist-admin-tabs-header">
            <div class="visitationlist-admin-tabs">
                <button class="visitationlist-admin-tab active" onclick="switchTab(event, 'pending')">
                    Pending Requests ( {{ $pendingVisitors->count() }} )
                </button>
                <button class="visitationlist-admin-tab" onclick="switchTab(event, 'ongoing')">
                    Ongoing Visitations ( {{ $ongoingVisitors->count() }} )
                </button>
            </div>
        </div>

        <div class="visitationlist-admin-toolbar">
            <div class="visitationlist-admin-search-box">
                <input
                    type="text"
                    id="visitationSearch"
                    placeholder="Search by name or ID..."
                    class="visitationlist-admin-input visitationlist-admin-search-input"
                    onkeyup="filterAdminRows()">
            </div>

            <select id="adminStatusFilter" class="visitationlist-admin-btn visitationlist-admin-btn-outline visitationlist-admin-filter-btn" onchange="filterAdminRows()">
                <option value="all">All Statuses</option>
                <option value="pending">Pending</option>
                <option value="ongoing">Ongoing</option>
                <option value="approved_today">Approved Today</option>
            </select>
        </div>

        {{-- Pending Tab --}}
        <div id="pending-tab" class="visitationlist-admin-tab-content active">
            <div class="visitationlist-admin-table-wrap">
                <table class="visitationlist-admin-table visitationlist-admin-mockup-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Visitor Full Name</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Details</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="pendingTableBody">
                        @forelse ($pendingVisitors as $visitor)
                            <tr class="visitationlist-admin-searchable-row"
                                data-status="pending"
                                data-approved-today="no"
                                data-search="{{ strtolower('V-' . $visitor->id . ' ' . trim(($visitor->first_name ?? '') . ' ' . ($visitor->last_name ?? '')) . ' ' . ($visitor->email ?? '')) }}">
                                <td class="visitationlist-admin-font-semibold visitationlist-admin-text-dark">V-{{ $visitor->id }}</td>
                                <td>
                                    <span class="visitationlist-admin-table-cell-title">
                                        {{ trim(($visitor->first_name ?? '') . ' ' . ($visitor->last_name ?? '')) }}
                                    </span>
                                    <span class="visitationlist-admin-table-cell-sub">{{ $visitor->email ?? 'email@example.com' }}</span>
                                </td>
                                <td>
                                    <span class="visitationlist-admin-table-cell-title">
                                        {{ $visitor->visit_date ? \Carbon\Carbon::parse($visitor->visit_date)->format('M d, Y') : 'N/A' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="visitationlist-admin-table-cell-title">{{ $visitor->visit_time ?? 'No time set' }}</span>
                                </td>
                                <td>
                                    <span class="visitationlist-admin-status-badge visitationlist-admin-status-pending">
                                        <i class="far fa-clock"></i> Pending
                                    </span>
                                </td>
                                <td>
                                    <button type="button"
                                        class="visitationlist-admin-icon-btn visitationlist-admin-icon-view"
                                        title="Details"
                                        onclick='showDetailsModal(@json($visitor))'>
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                                <td>
                                    <div class="visitationlist-admin-action-icons">
                                        <form action="{{ route('admin.visitation.status', $visitor->id) }}" method="POST" class="visitationlist-admin-inline-form">
                                            @csrf
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="visitationlist-admin-icon-btn visitationlist-admin-icon-approve" title="Approve">
                                                <i class="fas fa-check-circle"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.visitation.status', $visitor->id) }}" method="POST" class="visitationlist-admin-inline-form">
                                            @csrf
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="visitationlist-admin-icon-btn visitationlist-admin-icon-reject" title="Reject">
                                                <i class="fas fa-times-circle"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr class="visitationlist-admin-empty-default-row">
                                <td colspan="7">
                                    <div class="visitationlist-admin-empty-state">
                                        <i class="fas fa-inbox"></i>
                                        <p>No pending requests at this time</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                        <tr id="pendingNoResults" class="visitationlist-admin-hidden-row">
                            <td colspan="7">
                                <div class="visitationlist-admin-empty-state">
                                    <i class="fas fa-search"></i>
                                    <p>No matching pending requests found</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>

                @if ($pendingVisitors->hasPages())
                    <div class="admin-visitation-pagination-wrapper">
                        {{ $pendingVisitors->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>
        </div>

        {{-- Ongoing Tab --}}
        <div id="ongoing-tab" class="visitationlist-admin-tab-content visitationlist-admin-hidden-panel">
            <div class="visitationlist-admin-table-wrap">
                <table class="visitationlist-admin-table visitationlist-admin-mockup-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Visitor Full Name</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="ongoingTableBody">
                        @forelse ($ongoingVisitors as $visitor)
                            <tr class="visitationlist-admin-searchable-row"
                                data-status="ongoing"
                                data-approved-today="{{ $visitor->updated_at && $visitor->updated_at->isToday() ? 'yes' : 'no' }}"
                                data-search="{{ strtolower('V-' . $visitor->id . ' ' . trim(($visitor->first_name ?? '') . ' ' . ($visitor->last_name ?? '')) . ' ' . ($visitor->email ?? '')) }}">
                                <td class="visitationlist-admin-font-semibold visitationlist-admin-text-dark">V-{{ $visitor->id }}</td>
                                <td>
                                    <span class="visitationlist-admin-table-cell-title">
                                        {{ trim(($visitor->first_name ?? '') . ' ' . ($visitor->last_name ?? '')) }}
                                    </span>
                                    <span class="visitationlist-admin-table-cell-sub">{{ $visitor->email ?? 'email@example.com' }}</span>
                                </td>
                                <td>
                                    <span class="visitationlist-admin-table-cell-title">
                                        {{ $visitor->visit_date ? \Carbon\Carbon::parse($visitor->visit_date)->format('M d, Y') : 'N/A' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="visitationlist-admin-table-cell-title">{{ $visitor->visit_time ?? 'No time set' }}</span>
                                </td>
                                <td>
                                    <span class="visitationlist-admin-status-badge visitationlist-admin-status-ongoing">Ongoing</span>
                                </td>
                                <td>
                                    <form action="{{ route('admin.visitation.status', $visitor->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="completed">
                                        <button type="submit" class="visitationlist-admin-btn visitationlist-admin-btn-primary visitationlist-admin-btn-compact">
                                            Mark as Done
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr class="visitationlist-admin-empty-default-row">
                                <td colspan="6">
                                    <div class="visitationlist-admin-empty-state">
                                        <i class="fas fa-clipboard-check"></i>
                                        <p>No ongoing visitations at the moment</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                        <tr id="ongoingNoResults" class="visitationlist-admin-hidden-row">
                            <td colspan="6">
                                <div class="visitationlist-admin-empty-state">
                                    <i class="fas fa-search"></i>
                                    <p>No matching ongoing visitations found</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>

                @if ($ongoingVisitors->hasPages())
                    <div class="admin-visitation-pagination-wrapper">
                        {{ $ongoingVisitors->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>
        </div>

    </div>

    <div id="detailsModal" class="visitationlist-admin-modal">
        <div class="visitationlist-admin-modal-content">
            <div class="visitationlist-admin-modal-header">
                <h3>Visitation Details</h3>
                <button type="button" class="visitationlist-admin-modal-close" onclick="closeDetailsModal()">&times;</button>
            </div>
            <div id="modalDetailsContent" class="visitationlist-admin-modal-body"></div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    function showDetailsModal(visitor) {
        const avatarUrl = visitor.avatar ? `/storage/avatar/${visitor.avatar}` : `{{ asset('uploads/default-avatar.png') }}`;
        const fullName = `${visitor.first_name ?? ''} ${visitor.last_name ?? ''}`.trim();
        const formattedDate = visitor.visit_date
        ? String(visitor.visit_date).split('T')[0]
        : 'N/A';
        
        let html = `
            <div class="visitationlist-admin-modal-profile-section">
                <img src="${avatarUrl}" alt="Profile" class="visitationlist-admin-modal-profile-img" onerror="this.src='{{ asset('uploads/default-avatar.png') }}'">
                <div class="visitationlist-admin-modal-profile-info">
                    <h4>${fullName}</h4>
                    <p>${visitor.email ?? 'No email provided'}</p>
                </div>
            </div>

            <div class="visitationlist-admin-modal-details-grid">
                <div class="visitationlist-admin-detail-group">
                    <label><i class="far fa-building"></i> Building</label>
                    <p class="visitationlist-admin-detail-value">${visitor.building ?? 'N/A'}</p>
                </div>
                <div class="visitationlist-admin-detail-group">
                    <label><i class="fas fa-map-marker-alt"></i> Office / Room</label>
                    <p class="visitationlist-admin-detail-value">${visitor.office ?? 'N/A'} ${visitor.floor_level ? visitor.floor_level : ''}</p>
                </div>
                <div class="visitationlist-admin-detail-group">
                    <label><i class="far fa-calendar"></i> Visit Date</label>
                    <p class="visitationlist-admin-detail-value modal-date">${formattedDate}</p>
                </div>
                <div class="visitationlist-admin-detail-group">
                    <label><i class="far fa-clock"></i> Visit Time</label>
                    <p class="visitationlist-admin-detail-value">${visitor.visit_time ?? 'N/A'}</p>
                </div>
            </div>

            <div class="visitationlist-admin-detail-group visitationlist-admin-full-width visitationlist-admin-mt-3">
                <label><i class="far fa-file-alt"></i> Purpose</label>
                <p class="visitationlist-admin-detail-value">${visitor.purpose ?? 'N/A'}</p>
            </div>

            <div class="visitationlist-admin-detail-group visitationlist-admin-full-width visitationlist-admin-mt-4">
                <label><i class="far fa-comment-alt"></i> Additional Notes</label>
                <div class="visitationlist-admin-detail-box">
                    ${visitor.additional_notes ? visitor.additional_notes : '<span class="visitationlist-admin-muted-note">No additional notes provided.</span>'}
                </div>
            </div>
        `;

        if (visitor.attachment) {
            const fileUrl = `{{ asset('storage') }}/${visitor.attachment}`;
            const fileName = visitor.attachment.split('/').pop();
            html += `
                <div class="visitationlist-admin-detail-group visitationlist-admin-full-width visitationlist-admin-mt-4">
                    <label><i class="fas fa-paperclip"></i> Attachment</label>
                    <div class="visitationlist-admin-detail-box visitationlist-admin-attachment-box">
                        <i class="fas fa-paperclip"></i>
                        <a href="${fileUrl}" target="_blank">${fileName}</a>
                    </div>
                </div>`;
        }

        html += `
            <div class="visitationlist-admin-detail-group visitationlist-admin-full-width visitationlist-admin-mt-5">
                <label class="visitationlist-admin-status-label">Status</label>
                <div>
                    <span class="visitationlist-admin-modal-status-pill">
                        <i class="far fa-clock"></i> ${visitor.status ? visitor.status.charAt(0).toUpperCase() + visitor.status.slice(1) : 'Pending'}
                    </span>
                </div>
            </div>
        `;

        document.getElementById('modalDetailsContent').innerHTML = html;
        document.getElementById('detailsModal').classList.add('show');
    }

    function closeDetailsModal() {
        document.getElementById('detailsModal').classList.remove('show');
    }

    window.onclick = function(event) {
        const modal = document.getElementById('detailsModal');
        if (event.target === modal) {
            closeDetailsModal();
        }
    };

    function switchTab(event, tabName) {
        document.querySelectorAll('.visitationlist-admin-tab').forEach(tab => {
            tab.classList.remove('active');
        });
        event.target.classList.add('active');

        document.querySelectorAll('.visitationlist-admin-tab-content').forEach(content => {
            content.style.display = 'none';
        });

        document.getElementById(tabName + '-tab').style.display = 'block';

        filterAdminRows();
    }

    function filterAdminRows() {
        const searchValue = document.getElementById('visitationSearch').value.toLowerCase().trim();
        const statusValue = document.getElementById('adminStatusFilter').value;

        const pendingTab = document.getElementById('pending-tab');
        const ongoingTab = document.getElementById('ongoing-tab');
        const activeTab = pendingTab.style.display !== 'none' ? pendingTab : ongoingTab;

        const rows = activeTab.querySelectorAll('.visitationlist-admin-searchable-row');
        const noResultsRow = activeTab.id === 'pending-tab'
            ? document.getElementById('pendingNoResults')
            : document.getElementById('ongoingNoResults');

        const defaultEmptyRow = activeTab.querySelector('.visitationlist-admin-empty-default-row');

        let visibleCount = 0;
        let dataRowCount = rows.length;

        rows.forEach(row => {
            const searchText = row.dataset.search || '';
            const rowStatus = row.dataset.status || '';
            const approvedToday = row.dataset.approvedToday || 'no';

            const matchesSearch = searchText.includes(searchValue);

            let matchesStatus = false;
            if (statusValue === 'all') {
                matchesStatus = true;
            } else if (statusValue === 'pending') {
                matchesStatus = rowStatus === 'pending';
            } else if (statusValue === 'ongoing') {
                matchesStatus = rowStatus === 'ongoing';
            } else if (statusValue === 'approved_today') {
                matchesStatus = rowStatus === 'ongoing' && approvedToday === 'yes';
            }

            if (matchesSearch && matchesStatus) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        // if there are no actual records from Laravel
        if (defaultEmptyRow) {
            defaultEmptyRow.style.display = dataRowCount === 0 ? '' : 'none';
        }

        // if there are records but none match the search/filter
        if (noResultsRow) {
            noResultsRow.style.display = (dataRowCount > 0 && visibleCount === 0) ? '' : 'none';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const hasOngoingPage = new URLSearchParams(window.location.search).has('ongoing_page');
        const hasPendingPage = new URLSearchParams(window.location.search).has('pending_page');

        if (hasOngoingPage && !hasPendingPage) {
            document.getElementById('pending-tab').style.display = 'none';
            document.getElementById('ongoing-tab').style.display = 'block';

            document.querySelectorAll('.visitationlist-admin-tab').forEach(tab => {
                tab.classList.remove('active');
            });

            const tabButtons = document.querySelectorAll('.visitationlist-admin-tab');
            if (tabButtons[1]) {
                tabButtons[1].classList.add('active');
            }
        } else {
            document.getElementById('pending-tab').style.display = 'block';
            document.getElementById('ongoing-tab').style.display = 'none';

            document.querySelectorAll('.visitationlist-admin-tab').forEach(tab => {
                tab.classList.remove('active');
            });

            const tabButtons = document.querySelectorAll('.visitationlist-admin-tab');
            if (tabButtons[0]) {
                tabButtons[0].classList.add('active');
            }
        }

        filterAdminRows();
    });
</script>

@endsection