@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="card">
            <div class="card-body">

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <x-mass-actions-form :model="App\Models\Order::class">
                    {!! $dataTable->table() !!}
                </x-mass-actions-form>

            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {!! $dataTable->scripts(attributes: ['type' => 'module']) !!}

    <script type="module">
        $(function() {
            const table = window.LaravelDataTables['orders-table'];

            $('#select-all').on('click', function() {
                const rows = table.rows({
                    'search': 'applied'
                }).nodes();
                $('input.row-checkbox', rows).prop('checked', this.checked);
            });

            $('#orders-table tbody').on('change', 'input.row-checkbox', function() {
                if (!this.checked) {
                    const el = $('#select-all').get(0);
                    if (el && el.checked && ('indeterminate' in el)) {
                        el.indeterminate = true;
                    }
                }
            });
        });
    </script>
@endpush
