<?php

namespace App\Modules\Residents\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Households\Models\Household;
use App\Modules\Residents\Models\Resident;
use App\Modules\Residents\Requests\StoreResidentRequest;
use App\Modules\Residents\Requests\UpdateResidentRequest;
use App\Modules\Residents\Services\RegisterResidentService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ResidentController extends Controller
{
    public function __construct(
        private readonly RegisterResidentService $registerResidentService
    ) {
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));

        $residents = Resident::query()
            ->with('household')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($residentQuery) use ($search) {
                    $residentQuery
                        ->where('first_name', 'like', "%{$search}%")
                        ->orWhere('middle_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('barangay', 'like', "%{$search}%")
                        ->orWhere('purok', 'like', "%{$search}%")
                        ->orWhereHas('household', function ($householdQuery) use ($search) {
                            $householdQuery->where('household_no', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate(10)
            ->withQueryString();

        return view('modules.residents.index', compact('residents', 'search'));
    }

    public function create(): View
    {
        return view('modules.residents.create', [
            'households' => $this->households(),
        ]);
    }

    public function store(StoreResidentRequest $request): RedirectResponse
    {
        $this->registerResidentService->handle($this->validatedData($request));

        return redirect()
            ->route('admin.residents.index')
            ->with('success', 'Resident created successfully.');
    }

    public function show(Resident $resident): View
    {
        $resident->load([
            'household',
            'documentRequests' => function ($query) {
                $query->latest('request_date')->latest('id');
            },
        ]);

        return view('modules.residents.show', compact('resident'));
    }

    public function edit(Resident $resident): View
    {
        return view('modules.residents.edit', [
            'resident' => $resident,
            'households' => $this->households(),
        ]);
    }

    public function update(UpdateResidentRequest $request, Resident $resident): RedirectResponse
    {
        $resident->update($this->validatedData($request));

        return redirect()
            ->route('admin.residents.index')
            ->with('success', 'Resident updated successfully.');
    }

    public function destroy(Resident $resident): RedirectResponse
    {
        $resident->delete();

        return redirect()
            ->route('admin.residents.index')
            ->with('success', 'Resident deleted successfully.');
    }

    private function validatedData(StoreResidentRequest|UpdateResidentRequest $request): array
    {
        $data = $request->validated();
        $data['voter_status'] = $request->boolean('voter_status');
        $data['is_head_of_family'] = $request->boolean('is_head_of_family');

        return $data;
    }

    private function households()
    {
        return Household::query()
            ->orderBy('household_no')
            ->get(['id', 'household_no', 'purok']);
    }
}
