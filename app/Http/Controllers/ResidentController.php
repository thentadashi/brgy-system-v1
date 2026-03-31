<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreResidentRequest;
use App\Http\Requests\UpdateResidentRequest;
use App\Models\Resident;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ResidentController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));

        $residents = Resident::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($residentQuery) use ($search) {
                    $residentQuery
                        ->where('first_name', 'like', "%{$search}%")
                        ->orWhere('middle_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('household_no', 'like', "%{$search}%")
                        ->orWhere('barangay', 'like', "%{$search}%")
                        ->orWhere('purok', 'like', "%{$search}%");
                });
            })
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate(10)
            ->withQueryString();

        return view('residents.index', compact('residents', 'search'));
    }

    public function create(): View
    {
        return view('residents.create');
    }

    public function store(StoreResidentRequest $request): RedirectResponse
    {
        Resident::create($this->validatedData($request));

        return redirect()
            ->route('residents.index')
            ->with('success', 'Resident created successfully.');
    }

    public function show(Resident $resident): View
    {
        $resident->load(['documentRequests' => function ($query) {
            $query->latest('request_date')->latest('id');
        }]);

        return view('residents.show', compact('resident'));
    }

    public function edit(Resident $resident): View
    {
        return view('residents.edit', compact('resident'));
    }

    public function update(UpdateResidentRequest $request, Resident $resident): RedirectResponse
    {
        $resident->update($this->validatedData($request));

        return redirect()
            ->route('residents.index')
            ->with('success', 'Resident updated successfully.');
    }

    public function destroy(Resident $resident): RedirectResponse
    {
        $resident->delete();

        return redirect()
            ->route('residents.index')
            ->with('success', 'Resident deleted successfully.');
    }

    private function validatedData(StoreResidentRequest|UpdateResidentRequest $request): array
    {
        $data = $request->validated();
        $data['voter_status'] = $request->boolean('voter_status');
        $data['is_head_of_family'] = $request->boolean('is_head_of_family');

        return $data;
    }
}
