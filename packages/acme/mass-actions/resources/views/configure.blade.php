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
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <p>Select a model from your application to configure its mass action settings.</p>

                <form action="{{ route('mass-actions.configure.load') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="model" class="form-label"><strong>1. Available Models</strong></label>
                        <select name="model" id="model" class="form-select" onchange="this.form.submit()">
                            <option value="">-- Please choose a model --</option>
                            @foreach ($models as $model)
                                <option value="{{ $model }}" {{ $selectedModel == $model ? 'selected' : '' }}>
                                    {{ $model }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </form>

                @if (!empty($columns))
                    <hr>
                    <form action="{{ route('mass-actions.configure.save') }}" method="POST">
                        @csrf
                        <input type="hidden" name="model_class" value="{{ $selectedModel }}">

                        <div class="mb-3">
                            <label class="form-label"><strong>2. Select Updatable Columns for
                                    `{{ class_basename($selectedModel) }}`</strong></label>
                            <p class="text-muted small">Select the columns that users should be allowed to mass update.
                            </p>
                            <div class="row">
                                @foreach ($columns as $column)
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="updatable_columns[]"
                                                value="{{ $column }}" id="col-{{ $column }}">
                                            <label class="form-check-label" for="col-{{ $column }}">
                                                {{ $column }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success">Save Configuration for
                            {{ class_basename($selectedModel) }}</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</body>

</html>
