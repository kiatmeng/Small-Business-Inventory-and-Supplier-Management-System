<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Controller：接收 request → 叫 Model 做事 → 选择 View */
class SupplierController extends Controller
{
    /** GET /suppliers */
    public function index(Request $request): View
    {
        $keyword = $request->string('search')->trim()->value();

        $suppliers = Supplier::search($keyword)
            ->withCount('products')
            ->orderBy('supplierID')
            ->get();

        return view('suppliers.index', compact('suppliers', 'keyword'));
    }

    /** GET /suppliers/create */
    public function create(): View
    {
        return view('suppliers.form', ['supplier' => new Supplier()]);
    }

    /** POST /suppliers */
    public function store(Request $request): RedirectResponse
    {
        Supplier::create($this->validated($request));

        return redirect()->route('suppliers.index')->with('success', 'Supplier added successfully.');
    }

    /** GET /suppliers/{supplier}/edit */
    public function edit(Supplier $supplier): View
    {
        return view('suppliers.form', compact('supplier'));
    }

    /** PUT /suppliers/{supplier} */
    public function update(Request $request, Supplier $supplier): RedirectResponse
    {
        $supplier->update($this->validated($request));

        return redirect()->route('suppliers.index')->with('success', 'Supplier updated successfully.');
    }

    /** DELETE /suppliers/{supplier} */
    public function destroy(Supplier $supplier): RedirectResponse
    {
        if (! $supplier->canBeDeleted()) {
            return redirect()->route('suppliers.index')
                ->with('error', 'Cannot delete this supplier because it still has products.');
        }
        $supplier->delete();

        return redirect()->route('suppliers.index')->with('success', 'Supplier deleted successfully.');
    }

    /** 验证失败时，Laravel 会自动跳回表单并显示错误 */
    private function validated(Request $request): array
    {
        return $request->validate([
            'supplierName'  => ['required', 'string', 'max:100'],
            'contactPerson' => ['required', 'string', 'max:100'],
            'phone'         => ['required', 'regex:/^\+?[0-9][0-9 \-]{6,18}$/'],
            'email'         => ['required', 'email', 'max:100'],
            'address'       => ['nullable', 'string', 'max:1000'],
        ], [], [
            'supplierName'  => 'supplier name',
            'contactPerson' => 'contact person',
        ]);
    }
}
