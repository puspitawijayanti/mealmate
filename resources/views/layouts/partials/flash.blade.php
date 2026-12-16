<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1090">
    @if (session('success'))
        <div class="toast" role="status" aria-live="polite">
            <div class="toast-body">
                <i class="bi bi-check-circle-fill text-success fs-5"></i>
                <div class="flex-grow-1 pt-1">{{ session('success') }}</div>
                <button type="button" class="btn-close btn-close-sm ms-2" data-bs-dismiss="toast" aria-label="Tutup"></button>
            </div>
        </div>
    @endif
    @if (session('error'))
        <div class="toast" role="alert" aria-live="assertive">
            <div class="toast-body">
                <i class="bi bi-exclamation-triangle-fill text-danger fs-5"></i>
                <div class="flex-grow-1 pt-1">{{ session('error') }}</div>
                <button type="button" class="btn-close btn-close-sm ms-2" data-bs-dismiss="toast" aria-label="Tutup"></button>
            </div>
        </div>
    @endif
</div>
