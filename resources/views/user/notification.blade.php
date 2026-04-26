@extends('layouts.app')

@section('title', 'Notifications')

@section('content')

<section class="user-notification-section">
    <div class="user-notification-header-bar">
        <h1 class="user-notification-main-title">
            <div class="user-notification-title-icon-wrapper"></div> 
            Notifications
        </h1>
        
        <div class="user-notification-tabs">
            <button class="user-notification-tab active">All</button>
        </div>
    </div>

    @if ($notifications->isEmpty())
        <p class="user-notification-empty">No notifications to display.</p>
    @else
        <div class="user-notification-list">
            @foreach ($notifications as $notification)
                @php
                    $icon = 'far fa-info-circle';
                    $iconClass = 'text-info';
                    $visitDateTime = null;
                    $location = null;
                    $displayMessage = $notification->message;

                    if (str_contains(strtolower($notification->title), 'approved')) {
                        $icon = 'far fa-check-circle';
                        $iconClass = 'text-success';
                    } elseif (str_contains(strtolower($notification->title), 'pending')) {
                        $icon = 'far fa-clock';
                        $iconClass = 'text-pending';
                    } elseif (str_contains(strtolower($notification->title), 'rejected')) {
                        $icon = 'far fa-times-circle';
                        $iconClass = 'text-danger';
                    }

                    $qrSrc = '';
                    $hasQrImage = false;

                    if (!empty($notification->qr_code)) {
                        if (str_starts_with($notification->qr_code, 'data:image')) {
                            $qrSrc = $notification->qr_code;
                            $hasQrImage = true;
                        } else {
                            $qrFilePath = storage_path('app/public/qrcodes/' . $notification->qr_code);

                            if (file_exists($qrFilePath)) {
                                $qrSrc = asset('storage/qrcodes/' . $notification->qr_code);
                                $hasQrImage = true;
                            }
                        }
                    }

                    if ($notification->visitor) {
                        $visitDate = $notification->visitor->visit_date;
                        $visitTime = $notification->visitor->visit_time;

                        $formattedDate = null;
                        $formattedTime = null;

                        if ($visitDate) {
                            $formattedDate = \Carbon\Carbon::parse($visitDate)->format('M d, Y');
                        }

                        if ($visitTime) {
                            $formattedTime = \Carbon\Carbon::parse($visitTime)->format('h:i A');
                        }

                        if ($formattedDate) {
                            $visitDateTime = $formattedDate . ($formattedTime ? ' • ' . $formattedTime : '');
                        }

                        $building = $notification->visitor->building ?? '';
                        $office = $notification->visitor->office ?? '';
                        $location = trim($building . ($office ? ', ' . $office : ''));

                        if (str_contains(strtolower($notification->title), 'approved')) {
                            $displayMessage = "Your visitation request for {$formattedDate} at {$formattedTime} has been approved.";
                        } elseif (str_contains(strtolower($notification->title), 'rejected')) {
                            $displayMessage = "Your visitation request for {$formattedDate} at {$formattedTime} has been rejected.";
                        }
                    }
                @endphp

                <div class="user-notification-card 
                    {{ optional($notification->visitor)->status === 'approved' ? 'approved' : '' }}
                    {{ optional($notification->visitor)->status === 'rejected' ? 'rejected' : '' }}">
                    <div class="user-notification-card-left">
                        <div class="user-notification-icon-clean {{ $iconClass }}">
                            <i class="{{ $icon }}"></i>
                        </div>

                        <div class="user-notification-content-wrapper">
                            <div class="user-notification-top-row">
                                <h2 class="user-notification-title">{{ $notification->title }}</h2>
                                
                                @if (empty($notification->qr_code))
                                    <span class="user-notification-time">{{ $notification->created_at->diffForHumans() }}</span>
                                @endif
                            </div>
                            
                            <p class="user-notification-body">{{ $displayMessage }}</p>

                            @if(!empty($notification->qr_code) || str_contains(strtolower($notification->title), 'visitation'))
                               <div class="user-notification-meta-pills">
                                    <div class="user-notification-meta-item">
                                        <i class="far fa-calendar-alt"></i>
                                        <span>{{ $visitDateTime ?? 'Schedule not available' }}</span>
                                    </div>

                                    <div class="user-notification-meta-separator"></div>

                                    <div class="user-notification-meta-item">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <span>{{ $location ?? 'Location not available' }}</span>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    @if (!empty($notification->qr_code))
                        <div class="user-notification-card-right">
                            <span class="user-notification-time user-notification-qr-time">{{ $notification->created_at->diffForHumans() }}</span>

                            @if ($hasQrImage)
                                <div class="user-notification-qr-code-box">
                                    <img src="{{ $qrSrc }}" alt="QR Pass">
                                </div>

                                <button
                                    type="button"
                                    class="user-notification-btn-save-pass user-notification-qr-link"
                                    data-qr="{{ $qrSrc }}">
                                    <i class="fas fa-qrcode"></i> View QR Code
                                </button>
                            @else
                                <div class="user-notification-qr-code-box user-notification-qr-code-box-empty">
                                    <span>QR unavailable</span>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            @endforeach
            </div>

            @if ($notifications->hasPages())
                <div class="user-notification-pagination-wrapper">
                    {{ $notifications->links() }}
                </div>
            @endif

        @endif
</section>

<div id="qrModal" class="user-notification-qr-modal">
    <span class="user-notification-qr-close">&times;</span>
    <img class="user-notification-qr-modal-content" id="qrModalImg">
    <div id="qrCaption" class="user-notification-qr-caption">Your Gate Pass</div>
</div>

<script>
    // QR Modal Logic
    document.addEventListener("DOMContentLoaded", function() {
        const modal = document.getElementById('qrModal');
        const modalImg = document.getElementById('qrModalImg');
        const closeBtn = document.querySelector('.user-notification-qr-close');

        // Attach click event to all "View Gate Pass" buttons
        document.querySelectorAll('.user-notification-qr-link').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                modal.style.display = "block";
                modalImg.src = this.dataset.qr;
            });
        });

        // Close modal when X is clicked
        closeBtn.onclick = () => { modal.style.display = "none"; };
        
        // Close modal when clicking outside the image
        modal.onclick = (e) => { 
            if (e.target === modal) modal.style.display = "none"; 
        };
    });
</script>
@endsection