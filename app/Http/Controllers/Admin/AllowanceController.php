<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAllowanceRequest;
use App\Http\Requests\Admin\UpdateAllowanceRequest;
use App\Models\Allowance;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AllowanceController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $type = $request->string('type')->toString();
        $status = $request->string('status')->toString();

        $allowances = Allowance::query()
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

        return view('admin.allowances.index', [
            'allowances' => $allowances,
            'filters' => [
                'search' => $search,
                'type' => $type,
                'status' => $status,
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.allowances.create');
    }

    public function store(StoreAllowanceRequest $request): RedirectResponse
    {
        Allowance::create($request->validated());

        return redirect()
            ->route('admin.allowances.index')
            ->with('success', 'Tunjangan berhasil ditambahkan.');
    }

    public function edit(Allowance $allowance): View
    {
        return view('admin.allowances.edit', compact('allowance'));
    }

    public function update(UpdateAllowanceRequest $request, Allowance $allowance): RedirectResponse
    {
        $allowance->update($request->validated());

        return redirect()
            ->route('admin.allowances.index')
            ->with('success', 'Tunjangan berhasil diperbarui.');
    }

    public function destroy(Allowance $allowance): RedirectResponse
    {
        $allowance->delete();

        return redirect()
            ->route('admin.allowances.index')
            ->with('success', 'Tunjangan berhasil dihapus.');
    }
}
