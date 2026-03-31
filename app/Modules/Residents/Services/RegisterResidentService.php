<?php

namespace App\Modules\Residents\Services;

use App\Modules\Residents\Models\Resident;

class RegisterResidentService
{
    public function handle(array $data): Resident
    {
        return Resident::create($data);
    }
}
