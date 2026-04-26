<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .swal2-container {
        z-index: 20000 !important;
    }

    .swal2-popup {
        z-index: 20001 !important;
    }
</style>

<script>
window.swalTheme = {
    popup: 'custom-swal-popup',
    title: 'custom-swal-title',
    htmlContainer: 'custom-swal-text',
    confirmButton: 'custom-swal-btn',
    cancelButton: 'custom-swal-btn custom-swal-cancel-btn'
};

document.addEventListener('DOMContentLoaded', async function () {
    @if(session('success') || session('message'))
        await Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: @json(session('success') ?? session('message')),
            timer: 2000,
            showConfirmButton: false,
            timerProgressBar: true,
            customClass: window.swalTheme
        });
    @endif

    @if(session('visitation_popup'))
        await Swal.fire({
            icon: @json(session('visitation_popup.icon')),
            title: @json(session('visitation_popup.title')),
            text: @json(session('visitation_popup.text')),
            confirmButtonText: 'OK',
            confirmButtonColor: @json(session('visitation_popup.icon') === 'success' ? '#10b981' : '#ef4444'),
            allowOutsideClick: false,
            allowEscapeKey: false,
            customClass: window.swalTheme
        });
    @endif

    @if(session('error'))
        await Swal.fire({
            icon: 'error',
            title: 'Error',
            text: @json(session('error')),
            confirmButtonColor: '#ef4444',
            customClass: window.swalTheme
        });
    @endif

    @if(session('warning'))
        await Swal.fire({
            icon: 'warning',
            title: 'Warning',
            text: @json(session('warning')),
            confirmButtonColor: '#d97706',
            customClass: window.swalTheme
        });
    @endif

    @if(session('info'))
        await Swal.fire({
            icon: 'info',
            title: 'Info',
            text: @json(session('info')),
            confirmButtonColor: '#2563eb',
            customClass: window.swalTheme
        });
    @endif

    @if($errors->any())
        await Swal.fire({
            icon: 'error',
            title: 'Please check the form',
            html: `{!! collect($errors->all())->map(fn($error) => '<div class="user-form-error-item">• '.e($error).'</div>')->implode('') !!}`,
            confirmButtonColor: '#ef4444',
            customClass: window.swalTheme
        });
    @endif
});

function confirmSubmit(formId, title = 'Are you sure?', text = 'This action cannot be undone.') {
    Swal.fire({
        title: title,
        text: text,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#2563eb',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Yes, proceed',
        cancelButtonText: 'Cancel',
        customClass: window.swalTheme
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(formId).submit();
        }
    });
}
</script>