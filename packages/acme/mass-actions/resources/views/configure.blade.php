<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configure Mass Actions</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="card">
            <div class="card-header">
                <h1>Configure Mass Actions Package</h1>
            </div>
            <div class="card-body">

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <p>Select a model from your application to configure its mass action settings.</p>

                <form action="{{ route('mass-actions.configure.load') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="model" class="form-label"><strong>1. Available Models</strong></label>
                        <select name="model" id="model" class="form-select" onchange="this.form.submit()">
                            <option value="">-- Please choose a model --</option>
                            @foreach ($models as $modelClass => $shortName)
                                <option value="{{ $modelClass }}"
                                    {{ $modelClass == $selectedModel ? 'selected' : '' }}>
                                    {{ $shortName }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </form>

                @if (!empty($columns))
                    <form action="{{ route('mass-actions.configure.save') }}" method="POST">
                        @csrf
                        <input type="hidden" name="model_class" value="{{ $selectedModel }}">

                        <h5 class="mt-4">Select Updatable Columns</h5>
                        <div class="row">
                            @foreach ($columns as $column)
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="updatable_columns[]"
                                            value="{{ $column }}" id="column-{{ $column }}"
                                            @if (isset($savedUpdatableColumns) && in_array($column, $savedUpdatableColumns)) checked @endif>
                                        <label class="form-check-label" for="column-{{ $column }}">
                                            {{ $column }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <hr>
                        <button type="submit" class="btn btn-success">Save Configuration</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
