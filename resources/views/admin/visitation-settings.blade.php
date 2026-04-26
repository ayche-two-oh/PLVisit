@extends('admin.layout')

@section('title', 'Visitation Settings')

@section('content')
    <section class="admin-visitation-settings-page-header">
        <h1 class="admin-visitation-settings-page-title">Visitation Settings</h1>
        <p class="admin-visitation-settings-page-subtitle">
            Control whether your office is currently accepting visitation requests.
        </p>
    </section>

    <div class="admin-visitation-settings-card">
        <div class="admin-visitation-settings-card-header">
            <div>
                <h2 class="admin-visitation-settings-card-title">{{ $officeLabel }}</h2>
                <p class="admin-visitation-settings-card-text">
                    When this is turned off, users will not be able to select your office in the visitation form.
                </p>
            </div>

            <form action="{{ route('admin.visitation.settings.update') }}" method="POST" class="admin-visitation-settings-form">
                @csrf
                @method('PATCH')

                <input type="hidden" name="visitation_enabled" value="0">

                <label class="admin-visitation-settings-switch">
                    <input
                        type="checkbox"
                        name="visitation_enabled"
                        value="1"
                        {{ $user->visitation_enabled ? 'checked' : '' }}
                        onchange="this.form.submit()"
                    >
                    <span class="admin-visitation-settings-slider"></span>
                </label>
            </form>
        </div>

        <div class="admin-visitation-settings-status-row">
            <span class="admin-visitation-settings-status-label">Current Status:</span>

            @if($user->visitation_enabled)
                <span class="admin-visitation-settings-status-pill is-on">Accepting Requests</span>
            @else
                <span class="admin-visitation-settings-status-pill is-off">Currently Not Available</span>
            @endif
        </div>
    </div>
@endsection