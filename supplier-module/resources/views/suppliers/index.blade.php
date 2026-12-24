@extends('layouts.app')
@section('title', 'Suppliers')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
            <h1 class="h4 fw-bold mb-0">Suppliers</h1>
            <a class="btn btn-primary" href="{{ route('suppliers.create') }}">Add Supplier</a>
        </div>

        <form class="d-flex gap-2 mb-3" method="get" action="{{ route('suppliers.index') }}">
            <input type="search" class="form-control" name="search" value="{{ $keyword }}"
                   placeholder="Search name, contact person or email" aria-label="Search suppliers">
            <button class="btn btn-outline-primary">Search</button>
        </form>

        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Supplier Name</th><th>Contact Person</th><th>Phone</th><th>Email</th>
                        <th>Address</th><th>Products</th><th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($suppliers as $supplier)
                    <tr>
                        <td>{{ $supplier->supplierName }}</td>
                        <td>{{ $supplier->contactPerson }}</td>
                        <td>{{ $supplier->phone }}</td>
                        <td>{{ $supplier->email }}</td>
                        <td>{{ $supplier->address }}</td>
                        <td>{{ $supplier->products_count }}</td>
                        <td class="text-end text-nowrap">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('suppliers.edit', $supplier) }}">Edit</a>
                            <form class="d-inline" method="post" action="{{ route('suppliers.destroy', $supplier) }}"
                                  onsubmit="return confirm('Delete this supplier? This cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-secondary py-4">No suppliers found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
