<?php
declare(strict_types=1);

/**
 * Public Noida market estimates for patient information.
 *
 * These are not Vision Plus Eye Centre fees. Only render an estimate on a
 * public page when its medical copy is approved and the estimate's context,
 * unit, limitations, and source links are displayed with it.
 */
return [
    'cataract' => [
        'label' => 'Cataract surgery',
        'minimum_inr' => 10000,
        'maximum_inr' => 130000,
        'unit' => 'per eye',
        'checked_on' => '2026-11-04',
        'caveat' => 'Published Noida market estimates, not a Vision Plus quote. The final amount can vary with the clinical plan, lens, tests, medicines, and follow-up. Ask the clinic for a written estimate.',
        'sources' => [
            [
                'label' => 'EyeMantra — Cataract surgery cost in Noida',
                'url' => 'https://eyemantra.in/uttar-pradesh/noida/cataract-surgery-cost-noida/',
            ],
            [
                'label' => 'Medifee — Cataract surgery cost in Noida',
                'url' => 'https://www.medifee.com/treatment/cataract-surgery-cost-in-noida/',
            ],
        ],
    ],
    'lasik' => [
        'label' => 'LASIK eye surgery',
        'minimum_inr' => 10000,
        'maximum_inr' => 60000,
        'unit' => 'per eye',
        'checked_on' => '2026-11-04',
        'caveat' => 'A third-party Noida market estimate, not a Vision Plus quote. Eligibility, laser method, tests, and aftercare affect the total. Confirm whether any clinic quote is per eye or for both eyes.',
        'sources' => [
            [
                'label' => 'EyeMantra — LASIK surgery cost in Noida',
                'url' => 'https://eyemantra.in/uttar-pradesh/noida/lasik-surgery-cost-noida/',
            ],
        ],
    ],
    'icl' => [
        'label' => 'ICL surgery',
        'minimum_inr' => 50000,
        'maximum_inr' => 80000,
        'unit' => 'per eye',
        'checked_on' => '2026-11-04',
        'caveat' => 'A third-party Noida market estimate, not a Vision Plus quote. Lens choice, tests, eligibility, and aftercare affect the total. Confirm package inclusions and whether the price is per eye.',
        'sources' => [
            [
                'label' => 'EyeMantra — ICL surgery cost in Noida',
                'url' => 'https://eyemantra.in/uttar-pradesh/noida/icl-surgery-cost-noida/',
            ],
        ],
    ],
    'glaucoma-surgery' => [
        'label' => 'Glaucoma surgery',
        'minimum_inr' => 44000,
        'maximum_inr' => 132000,
        'unit' => 'per procedure; confirm package inclusions',
        'checked_on' => '2026-11-04',
        'caveat' => 'A published Noida estimate for glaucoma surgery generally; it is not MIGS-specific and is not a Vision Plus quote. The procedure, tests, medicines, and follow-up change the total. Request a written, case-specific estimate.',
        'sources' => [
            [
                'label' => 'HealthExpress India — Glaucoma surgery cost in Noida',
                'url' => 'https://www.healthexpressindia.com/en/noida/glaucoma-surgery',
            ],
        ],
    ],
];
