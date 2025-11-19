<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mass Action Configurations</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">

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

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3">Manage Mass Action Configurations</h1>
            <a href="{{ route('mass-actions.configure.show') }}" class="btn btn-primary">Add New Configuration</a>
        </div>

        <div class="card">
            <div class="card-body">
                @if ($configurations->isEmpty())
                    <div class="alert alert-info">
                        No configurations have been saved yet.
                    </div>
                @else
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Model</th>
                                <th>Updatable Columns</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($configurations as $config)
                                <tr>
                                    <td>
                                        {{-- Display the short name of the model for readability --}}
                                        <code>{{ class_basename($config->model_class) }}</code>
                                    </td>
                                    <td>
                                        @if (empty($config->updatable_columns))
                                            <span class="text-muted">None</span>
                                        @else
                                            {{-- Display the columns as clean, styled badges --}}
                                            @foreach ($config->updatable_columns as $column)
                                                <span class="badge bg-secondary">{{ $column }}</span>
                                            @endforeach
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('mass-actions.configurations.edit', $config->id) }}"
                                            class="btn btn-sm btn-outline-secondary">Edit</a>
                                        <form action="{{ route('mass-actions.configurations.destroy', $config->id) }}"
                                            method="POST" class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete this configuration?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
