@extends('layouts.app')
@section('title', $supplier->exists ? 'Edit Supplier' : 'Add Supplier')

@section('content')
<div class="card" style="max-width: 720px">
    <div class="card-body">
        <h1 class="h4 fw-bold mb-3">{{ $supplier->exists ? 'Edit' : 'Add' }} Supplier</h1>

        {{-- novalidate：让 Laravel 做验证，demo 时可以看到服务器端的错误讯息 --}}
        <form method="post" novalidate
              action="{{ $supplier->exists ? route('suppliers.update', $supplier) : route('suppliers.store') }}">
            @csrf
            @if ($supplier->exists)
                @method('PUT')
            @endif

            @foreach ([
                'supplierName'  => ['Supplier Name', 'text'],
                'contactPerson' => ['Contact Person', 'text'],
                'phone'         => ['Phone', 'tel'],
                'email'         => ['Email', 'email'],
                'address'       => ['Address (optional)', 'text'],
            ] as $name => [$label, $type])
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="{{ $name }}">{{ $label }}</label>
                    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}"
                           class="form-control @error($name) is-invalid @enderror"
                           value="{{ old($name, $supplier->$name) }}">
                    @error($name)
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            @endforeach

            <button class="btn btn-primary">Save</button>
            <a class="btn btn-light border" href="{{ route('suppliers.index') }}">Cancel</a>
        </form>
    </div>
</div>
@endsection
