@props([
    'id',
    'title',
    'message',
    'action',
    'type' => '',
    'buttonText' => 'Delete',
])

<div class="modal fade" id="{{ $id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body p-4 text-start">
                <h5 class="modal-title mb-2">{{ $title }}</h5>
                <p class="text-muted mb-4">{{ $message }}</p>
                <form method="POST" action="{{ $action }}">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="type" value="{{ $type }}">
                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-danger">
                            {{ $buttonText }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>