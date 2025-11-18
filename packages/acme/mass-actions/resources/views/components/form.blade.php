<form action="{{ route('mass-actions.handle') }}" method="POST">
    @csrf
    <input type="hidden" name="model_class" value="{{ $model }}">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Manage {{ Str::plural(class_basename($model)) }}</h4>
        <div class="dropdown">
            <button class="btn btn-primary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                With Selected...
            </button>
            <ul class="dropdown-menu">
                @if (!empty($updatableColumns))
                    <li><button type="button" class="dropdown-item" data-bs-toggle="modal"
                            data-bs-target="#mass-update-modal">Mass Update</button></li>
                @endif
                <li>
                    <button type="submit" name="action" value="delete" class="dropdown-item text-danger"
                        onclick="return confirm('Are you sure you want to delete the selected items?');">
                        Mass Delete
                    </button>
                </li>
            </ul>
        </div>
    </div>

    {{ $slot }}

    @if (!empty($updatableColumns))
        <div class="modal fade" id="mass-update-modal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Mass Update {{ Str::plural(class_basename($model)) }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        @foreach ($updatableColumns as $column)
                            <div class="mb-3">
                                <label class="form-label text-capitalize">{{ str_replace('_', ' ', $column) }}</label>
                                {{-- These inputs are now part of the main form --}}
                                <input type="text" class="form-control" name="update_fields[{{ $column }}]">
                            </div>
                        @endforeach
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="action" value="update" class="btn btn-primary">Apply
                            Changes</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</form>
