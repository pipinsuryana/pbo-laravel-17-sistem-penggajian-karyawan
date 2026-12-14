<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreDeductionRequest;
use App\Http\Requests\Admin\UpdateDeductionRequest;
use App\Models\Deduction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DeductionController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $type = $request->string('type')->toString();
        $status = $request->string('status')->toString();

        $deductions = Deduction::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when(in_array($type, ['fixed', 'percentage'], true), fn ($query) => $query->where('type', $type))
            ->when(in_array($status, ['1', '0'], true), fn ($query) => $query->where('is_active', $status === '1'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.deductions.index', [
            'deductions' => $deductions,
            'filters' => [
                'search' => $search,
                'type' => $type,
                'status' => $status,
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.deductions.create');
    }

    public function store(StoreDeductionRequest $request): RedirectResponse
    {
        Deduction::create($request->validated());

        return redirect()
            ->route('admin.deductions.index')
            ->with('success', 'Potongan berhasil ditambahkan.');
    }

    public function edit(Deduction $deduction): View
    {
        return view('admin.deductions.edit', compact('deduction'));
    }

    public function update(UpdateDeductionRequest $request, Deduction $deduction): RedirectResponse
    {
        $deduction->update($request->validated());

        return redirect()
            ->route('admin.deductions.index')
            ->with('success', 'Potongan berhasil diperbarui.');
    }

    public function destroy(Deduction $deduction): RedirectResponse
    {
        $deduction->delete();

        return redirect()
            ->route('admin.deductions.index')
            ->with('success', 'Potongan berhasil dihapus.');
    }
}
