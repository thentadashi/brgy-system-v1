<?php

namespace App\Modules\Households\Services;

use App\Modules\Households\Models\Household;

class CreateHouseholdService
{
    public function handle(array $data): Household
    {
        return Household::create($data);
    }
}
