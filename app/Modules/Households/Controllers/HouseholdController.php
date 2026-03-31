<?php

namespace App\Modules\Households\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Households\Models\Household;
use App\Modules\Households\Requests\StoreHouseholdRequest;
use App\Modules\Households\Requests\UpdateHouseholdRequest;
use App\Modules\Households\Services\CreateHouseholdService;
use App\Modules\Residents\Models\Resident;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HouseholdController extends Controller
{
    public function __construct(
        private readonly CreateHouseholdService $createHouseholdService
    ) {
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));

        $households = Household::query()
            ->withCount('residents')
            ->with('headResident')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($householdQuery) use ($search) {
                    $householdQuery
                        ->where('household_no', 'like', "%{$search}%")
                        ->orWhere('purok', 'like', "%{$search}%")
                        ->orWhere('address_line', 'like', "%{$search}%")
                        ->orWhereHas('headResident', function ($residentQuery) use ($search) {
                            $residentQuery
                                ->where('first_name', 'like', "%{$search}%")
                                ->orWhere('middle_name', 'like', "%{$search}%")
                                ->orWhere('last_name', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('household_no')
            ->paginate(10)
            ->withQueryString();

        return view('modules.households.index', compact('households', 'search'));
    }

    public function create(): View
    {
        return view('modules.households.create', [
            'residentOptions' => $this->residentOptions(),
        ]);
    }

    public function store(StoreHouseholdRequest $request): RedirectResponse
    {
        $this->createHouseholdService->handle($request->validated());

        return redirect()
            ->route('admin.households.index')
            ->with('success', 'Household created successfully.');
    }

    public function show(Household $household): View
    {
        $household->load(['headResident', 'residents' => function ($query) {
            $query->orderBy('last_name')->orderBy('first_name');
        }]);

        return view('modules.households.show', compact('household'));
    }

    public function edit(Household $household): View
    {
        return view('modules.households.edit', [
            'household' => $household,
            'residentOptions' => $this->residentOptions(),
        ]);
    }

    public function update(UpdateHouseholdRequest $request, Household $household): RedirectResponse
    {
        $household->update($request->validated());

        return redirect()
            ->route('admin.households.index')
            ->with('success', 'Household updated successfully.');
    }

    public function destroy(Household $household): RedirectResponse
    {
        $household->delete();

        return redirect()
            ->route('admin.households.index')
            ->with('success', 'Household deleted successfully.');
    }

    private function residentOptions()
    {
        return Resident::query()
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get(['id', 'first_name', 'middle_name', 'last_name', 'suffix']);
    }
}
