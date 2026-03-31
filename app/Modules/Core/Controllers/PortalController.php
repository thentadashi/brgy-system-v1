<?php

namespace App\Modules\Core\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Documents\Models\DocumentRequest;
use App\Modules\Residents\Models\Resident;
use Illuminate\Contracts\View\View;

class PortalController extends Controller
{
    public function home(): View
    {
        return view('welcome', [
            'stats' => $this->stats(),
        ]);
    }

    public function residentPortal(): View
    {
        return view('modules.core.resident-portal', [
            'stats' => $this->stats(),
        ]);
    }

    public function adminDashboard(): View
    {
        return view('modules.core.admin-dashboard', [
            'stats' => $this->stats(),
        ]);
    }

    private function stats(): array
    {
        $stats = [
            'residents' => 0,
            'documents' => 0,
            'pending_documents' => 0,
        ];

        try {
            $stats['residents'] = Resident::count();
            $stats['documents'] = DocumentRequest::count();
            $stats['pending_documents'] = DocumentRequest::where('status', DocumentRequest::STATUS_PENDING)->count();
        } catch (\Throwable $exception) {
            // Keep public and admin pages available even before migrations are run.
        }

        return $stats;
    }
}
