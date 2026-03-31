<?php

namespace Database\Seeders;

use App\Modules\Documents\Models\DocumentType;
use Illuminate\Database\Seeder;

class DocumentTypeSeeder extends Seeder
{
    public function run(): void
    {
        $documentTypes = [
            [
                'name' => 'Barangay Indigency',
                'code' => 'INDIGENCY',
                'description' => 'Certification for indigency-related requests.',
                'fee' => 0,
                'template_key' => 'indigency',
            ],
            [
                'name' => 'Barangay Clearance',
                'code' => 'CLEARANCE',
                'description' => 'General barangay clearance document.',
                'fee' => 50,
                'template_key' => 'clearance',
            ],
            [
                'name' => 'Certificate of Residency',
                'code' => 'RESIDENCY',
                'description' => 'Proof of residency within the barangay.',
                'fee' => 30,
                'template_key' => 'residency',
            ],
            [
                'name' => 'Business Clearance',
                'code' => 'BUSINESS',
                'description' => 'Barangay business clearance document.',
                'fee' => 100,
                'template_key' => 'business-clearance',
            ],
            [
                'name' => 'First Time Jobseeker Certificate',
                'code' => 'JOBSEEKER',
                'description' => 'Certificate for first time jobseeker benefits.',
                'fee' => 0,
                'template_key' => 'jobseeker',
            ],
        ];

        foreach ($documentTypes as $documentType) {
            DocumentType::updateOrCreate(
                ['code' => $documentType['code']],
                $documentType + ['is_active' => true]
            );
        }
    }
}
