<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\Lab;
use App\Models\LabTest;
use App\Models\Medicine;
use App\Models\MedicineRequest;
use App\Models\Pharmacy;
use App\Models\Specialization;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Test accounts ──────────────────────────────────────────────────────
        $accounts = [
            ['email' => 'systemadmin@afyaconnect.test',  'role' => 'system_admin',    'first_name' => 'System',    'last_name' => 'Admin'],
            ['email' => 'patient@afyaconnect.test',       'role' => 'patient',         'first_name' => 'Amina',     'last_name' => 'Hassan'],
            ['email' => 'doctor@afyaconnect.test',        'role' => 'doctor',          'first_name' => 'Dr. James', 'last_name' => 'Mwangi'],
            ['email' => 'nurse@afyaconnect.test',         'role' => 'nurse',           'first_name' => 'Grace',     'last_name' => 'Tembo'],
            ['email' => 'therapist@afyaconnect.test',     'role' => 'therapist',       'first_name' => 'Sofia',     'last_name' => 'Kapinga'],
            ['email' => 'hospitaladmin@afyaconnect.test', 'role' => 'hospital_admin',  'first_name' => 'Peter',     'last_name' => 'Mwamba'],
            ['email' => 'labadmin@afyaconnect.test',      'role' => 'lab_admin',       'first_name' => 'Neema',     'last_name' => 'Osei'],
            ['email' => 'pharmacyadmin@afyaconnect.test', 'role' => 'pharmacy_admin',  'first_name' => 'Hassan',    'last_name' => 'Bakari'],
        ];

        $users = [];
        foreach ($accounts as $account) {
            $users[$account['role']] = User::firstOrCreate(
                ['email' => $account['email']],
                [
                    'first_name'        => $account['first_name'],
                    'last_name'         => $account['last_name'],
                    'phone'             => '+255' . rand(700000000, 799999999),
                    'role'              => $account['role'],
                    'password'          => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );
        }

        // ── Specializations ───────────────────────────────────────────────────
        $specializations = [
            'General Medicine', 'Pediatrics', 'Gynecology & Obstetrics', 'Cardiology',
            'Orthopedics', 'Dermatology', 'Ophthalmology', 'ENT (Ear, Nose & Throat)',
            'Psychiatry & Mental Health', 'Physiotherapy', 'Nutrition & Dietetics', 'Dentistry',
        ];
        foreach ($specializations as $name) {
            Specialization::firstOrCreate(['name' => $name]);
        }

        // ── Facilities — 6 Tanzanian cities ──────────────────────────────────
        $facilities = [
            // ── Dar es Salaam ──────────────────────────────────────────────
            [
                'name'        => 'Muhimbili National Hospital',
                'slug'        => 'muhimbili-national-hospital',
                'type'        => 'hospital',
                'address'     => 'United Nations Rd, Upanga, Dar es Salaam',
                'latitude'    => -6.7961,
                'longitude'   => 39.2090,
                'phone'       => '+255222150610',
                'rating'      => 4.2,
                'is_verified' => true,
                'status'      => 'active',
                'is_approved' => true,
            ],
            [
                'name'        => 'Aga Khan Hospital Dar es Salaam',
                'slug'        => 'aga-khan-hospital-dares',
                'type'        => 'hospital',
                'address'     => 'Ocean Rd, Kisutu, Dar es Salaam',
                'latitude'    => -6.8000,
                'longitude'   => 39.2770,
                'phone'       => '+255222114096',
                'rating'      => 4.6,
                'is_verified' => true,
                'status'      => 'active',
                'is_approved' => true,
            ],
            [
                'name'        => 'Regency Medical Centre',
                'slug'        => 'regency-medical-centre',
                'type'        => 'clinic',
                'address'     => 'Toure Drive, Masaki, Dar es Salaam',
                'latitude'    => -6.7680,
                'longitude'   => 39.2730,
                'phone'       => '+255222602500',
                'rating'      => 4.4,
                'is_verified' => true,
                'status'      => 'active',
                'is_approved' => true,
            ],
            [
                'name'        => 'IST Clinic Dar es Salaam',
                'slug'        => 'ist-clinic-dares',
                'type'        => 'clinic',
                'address'     => 'Plot 1511, Oyster Bay, Dar es Salaam',
                'latitude'    => -6.7670,
                'longitude'   => 39.2810,
                'phone'       => '+255222260093',
                'rating'      => 4.3,
                'is_verified' => true,
                'status'      => 'active',
                'is_approved' => true,
            ],
            [
                'name'        => 'Hindu Mandal Hospital',
                'slug'        => 'hindu-mandal-hospital',
                'type'        => 'hospital',
                'address'     => 'Kisutu St, Dar es Salaam',
                'latitude'    => -6.8101,
                'longitude'   => 39.2851,
                'phone'       => '+255222112960',
                'rating'      => 3.9,
                'is_verified' => true,
                'status'      => 'active',
                'is_approved' => true,
            ],
            [
                'name'        => 'Tindwa Medical & Health Centre',
                'slug'        => 'tindwa-medical-health-centre',
                'type'        => 'clinic',
                'address'     => 'Mbezi Beach, Dar es Salaam',
                'latitude'    => -6.7272,
                'longitude'   => 39.2166,
                'phone'       => '+255222640200',
                'rating'      => 4.1,
                'is_verified' => true,
                'status'      => 'active',
                'is_approved' => true,
            ],
            // ── Dodoma ─────────────────────────────────────────────────────
            [
                'name'        => 'Dodoma Regional Referral Hospital',
                'slug'        => 'dodoma-regional-referral-hospital',
                'type'        => 'hospital',
                'address'     => 'Hospital Rd, Dodoma',
                'latitude'    => -6.1731,
                'longitude'   => 35.7395,
                'phone'       => '+255262321349',
                'rating'      => 3.8,
                'is_verified' => true,
                'status'      => 'active',
                'is_approved' => true,
            ],
            [
                'name'        => 'Benjamin William Mkapa Hospital',
                'slug'        => 'benjamin-mkapa-hospital',
                'type'        => 'hospital',
                'address'     => 'University Rd, Dodoma',
                'latitude'    => -6.1660,
                'longitude'   => 35.7450,
                'phone'       => '+255262325000',
                'rating'      => 4.0,
                'is_verified' => true,
                'status'      => 'active',
                'is_approved' => true,
            ],
            // ── Arusha ─────────────────────────────────────────────────────
            [
                'name'        => 'Mount Meru Regional Hospital',
                'slug'        => 'mount-meru-regional-hospital',
                'type'        => 'hospital',
                'address'     => 'Sokoine Rd, Arusha',
                'latitude'    => -3.3702,
                'longitude'   => 36.6818,
                'phone'       => '+255272507591',
                'rating'      => 3.7,
                'is_verified' => true,
                'status'      => 'active',
                'is_approved' => true,
            ],
            [
                'name'        => 'AICC Medical Centre Arusha',
                'slug'        => 'aicc-medical-centre-arusha',
                'type'        => 'clinic',
                'address'     => 'AICC Complex, Arusha',
                'latitude'    => -3.3869,
                'longitude'   => 36.6829,
                'phone'       => '+255272502404',
                'rating'      => 4.1,
                'is_verified' => true,
                'status'      => 'active',
                'is_approved' => true,
            ],
            [
                'name'        => 'Selian Lutheran Hospital Arusha',
                'slug'        => 'selian-lutheran-hospital-arusha',
                'type'        => 'hospital',
                'address'     => 'Arusha-Nairobi Rd, Arusha',
                'latitude'    => -3.3502,
                'longitude'   => 36.6711,
                'phone'       => '+255272541006',
                'rating'      => 4.2,
                'is_verified' => true,
                'status'      => 'active',
                'is_approved' => true,
            ],
            // ── Mwanza ─────────────────────────────────────────────────────
            [
                'name'        => 'Bugando Medical Centre',
                'slug'        => 'bugando-medical-centre',
                'type'        => 'hospital',
                'address'     => 'Bugando Hill, Mwanza',
                'latitude'    => -2.5167,
                'longitude'   => 32.9000,
                'phone'       => '+255282500611',
                'rating'      => 4.0,
                'is_verified' => true,
                'status'      => 'active',
                'is_approved' => true,
            ],
            [
                'name'        => 'Shinyanga Regional Referral Hospital',
                'slug'        => 'shinyanga-regional-referral-hospital',
                'type'        => 'hospital',
                'address'     => 'Hospital Rd, Shinyanga',
                'latitude'    => -3.6610,
                'longitude'   => 33.4270,
                'phone'       => '+255276200100',
                'rating'      => 3.6,
                'is_verified' => false,
                'status'      => 'active',
                'is_approved' => true,
            ],
            // ── Mbeya ──────────────────────────────────────────────────────
            [
                'name'        => 'Mbeya Zonal Referral Hospital',
                'slug'        => 'mbeya-zonal-referral-hospital',
                'type'        => 'hospital',
                'address'     => 'Hospital Rd, Mbeya',
                'latitude'    => -8.9094,
                'longitude'   => 33.4608,
                'phone'       => '+255252502722',
                'rating'      => 3.9,
                'is_verified' => true,
                'status'      => 'active',
                'is_approved' => true,
            ],
            // ── Morogoro ───────────────────────────────────────────────────
            [
                'name'        => 'Morogoro Regional Hospital',
                'slug'        => 'morogoro-regional-hospital',
                'type'        => 'hospital',
                'address'     => 'Hospital Rd, Morogoro',
                'latitude'    => -6.8235,
                'longitude'   => 37.6603,
                'phone'       => '+255232603013',
                'rating'      => 3.8,
                'is_verified' => true,
                'status'      => 'active',
                'is_approved' => true,
            ],
            // ── Zanzibar ───────────────────────────────────────────────────
            [
                'name'        => 'Mnazi Mmoja Referral Hospital',
                'slug'        => 'mnazi-mmoja-referral-hospital',
                'type'        => 'hospital',
                'address'     => 'Mnazi Mmoja, Stone Town, Zanzibar',
                'latitude'    => -6.1623,
                'longitude'   => 39.1878,
                'phone'       => '+255242232050',
                'rating'      => 3.7,
                'is_verified' => true,
                'status'      => 'active',
                'is_approved' => true,
            ],
        ];

        $createdFacilities = [];
        foreach ($facilities as $data) {
            $data['admin_user_id'] = $users['hospital_admin']->id;
            $createdFacilities[] = Facility::updateOrCreate(['slug' => $data['slug']], $data);
        }

        // ── Labs ──────────────────────────────────────────────────────────────
        $labUser = $users['lab_admin'];

        $labsData = [
            [
                'name'          => 'Muhimbili Diagnostic Lab',
                'address'       => 'United Nations Rd, Dar es Salaam',
                'phone'         => '+255222150700',
                'email'         => 'lab@muhimbili.go.tz',
                'latitude'      => -6.7965,
                'longitude'     => 39.2095,
                'facility_id'   => $createdFacilities[0]->id,
                'admin_user_id' => $labUser->id,
            ],
            [
                'name'          => 'Aga Khan Lab Services',
                'address'       => 'Ocean Rd, Dar es Salaam',
                'phone'         => '+255222114100',
                'email'         => 'lab@agakhanhospital.co.tz',
                'latitude'      => -6.8005,
                'longitude'     => 39.2775,
                'facility_id'   => $createdFacilities[1]->id,
                'admin_user_id' => null,
            ],
            [
                'name'          => 'Bugando Diagnostic Centre',
                'address'       => 'Bugando Hill, Mwanza',
                'phone'         => '+255282500620',
                'email'         => 'lab@bugando.go.tz',
                'latitude'      => -2.5170,
                'longitude'     => 32.9005,
                'facility_id'   => $createdFacilities[11]->id,
                'admin_user_id' => null,
            ],
        ];

        $labTests = [
            ['name' => 'Full Blood Count (FBC)',     'price' => 15000, 'turnaround_hours' => 4],
            ['name' => 'Malaria RDT',                'price' => 8000,  'turnaround_hours' => 1],
            ['name' => 'HIV Test (Rapid)',            'price' => 5000,  'turnaround_hours' => 1],
            ['name' => 'Lipid Panel',                 'price' => 35000, 'turnaround_hours' => 24],
            ['name' => 'Blood Glucose (Fasting)',     'price' => 7000,  'turnaround_hours' => 2],
            ['name' => 'Liver Function Tests (LFT)',  'price' => 30000, 'turnaround_hours' => 24],
            ['name' => 'Urinalysis',                  'price' => 6000,  'turnaround_hours' => 2],
            ['name' => 'Pregnancy Test (urine)',      'price' => 5000,  'turnaround_hours' => 1],
            ['name' => 'Thyroid Function (TSH, T4)',  'price' => 45000, 'turnaround_hours' => 48],
            ['name' => 'Kidney Function (Creatinine)','price' => 20000, 'turnaround_hours' => 4],
        ];

        foreach ($labsData as $labData) {
            $lab = Lab::firstOrCreate(['name' => $labData['name']], $labData);
            foreach ($labTests as $test) {
                LabTest::firstOrCreate(
                    ['lab_id' => $lab->id, 'name' => $test['name']],
                    array_merge($test, ['lab_id' => $lab->id, 'is_active' => true])
                );
            }
        }

        // ── Pharmacies ────────────────────────────────────────────────────────
        $pharmacyUser = $users['pharmacy_admin'];

        $pharmaciesData = [
            [
                'name'          => 'Kariakoo Afya Pharmacy',
                'address'       => 'Kariakoo Market, Msimbazi St, Dar es Salaam',
                'phone'         => '+255222183000',
                'email'         => 'kariakoo@afyapharmacy.co.tz',
                'latitude'      => -6.8163,
                'longitude'     => 39.2721,
                'admin_user_id' => $pharmacyUser->id,
            ],
            [
                'name'          => 'Masaki Pharmacy & Wellness',
                'address'       => 'Toure Drive, Masaki, Dar es Salaam',
                'phone'         => '+255222602510',
                'email'         => 'pharmacy@regency.co.tz',
                'latitude'      => -6.7685,
                'longitude'     => 39.2735,
                'facility_id'   => $createdFacilities[2]->id,
                'admin_user_id' => null,
            ],
            [
                'name'          => 'Arusha Central Pharmacy',
                'address'       => 'India St, Arusha',
                'phone'         => '+255272503100',
                'email'         => 'central@arushapharmacy.co.tz',
                'latitude'      => -3.3676,
                'longitude'     => 36.6810,
                'admin_user_id' => null,
            ],
        ];

        $medicines = [
            ['name' => 'Paracetamol 500mg',      'category' => 'Analgesic',       'unit' => 'tablet',  'price' => 500,   'stock' => 200, 'requires_prescription' => false],
            ['name' => 'Amoxicillin 500mg',       'category' => 'Antibiotic',      'unit' => 'capsule', 'price' => 800,   'stock' => 150, 'requires_prescription' => true],
            ['name' => 'Metformin 500mg',          'category' => 'Antidiabetic',    'unit' => 'tablet',  'price' => 600,   'stock' => 100, 'requires_prescription' => true],
            ['name' => 'Amlodipine 10mg',          'category' => 'Antihypertensive','unit' => 'tablet',  'price' => 1200,  'stock' => 80,  'requires_prescription' => true],
            ['name' => 'ORS Sachets',              'category' => 'Rehydration',     'unit' => 'sachet',  'price' => 300,   'stock' => 300, 'requires_prescription' => false],
            ['name' => 'Ibuprofen 400mg',          'category' => 'NSAID',           'unit' => 'tablet',  'price' => 600,   'stock' => 120, 'requires_prescription' => false],
            ['name' => 'Azithromycin 500mg',       'category' => 'Antibiotic',      'unit' => 'tablet',  'price' => 2500,  'stock' => 60,  'requires_prescription' => true],
            ['name' => 'Vitamin C 1000mg',         'category' => 'Supplement',      'unit' => 'tablet',  'price' => 1500,  'stock' => 200, 'requires_prescription' => false],
            ['name' => 'Omeprazole 20mg',          'category' => 'Antacid',         'unit' => 'capsule', 'price' => 900,   'stock' => 90,  'requires_prescription' => false],
            ['name' => 'Artemether/Lumefantrine',  'category' => 'Antimalarial',    'unit' => 'tablet',  'price' => 3500,  'stock' => 70,  'requires_prescription' => true],
            ['name' => 'Ciprofloxacin 500mg',      'category' => 'Antibiotic',      'unit' => 'tablet',  'price' => 1800,  'stock' => 80,  'requires_prescription' => true],
            ['name' => 'Folic Acid 5mg',           'category' => 'Supplement',      'unit' => 'tablet',  'price' => 400,   'stock' => 250, 'requires_prescription' => false],
        ];

        $createdPharmacies = [];
        foreach ($pharmaciesData as $pharmData) {
            $pharmacy = Pharmacy::firstOrCreate(['name' => $pharmData['name']], $pharmData);
            $createdPharmacies[] = $pharmacy;
            foreach ($medicines as $med) {
                Medicine::firstOrCreate(
                    ['pharmacy_id' => $pharmacy->id, 'name' => $med['name']],
                    array_merge($med, ['pharmacy_id' => $pharmacy->id, 'is_active' => true])
                );
            }
        }

        // ── Sample medicine requests ──────────────────────────────────────────
        $patientUser   = $users['patient'];
        $kariakoo      = $createdPharmacies[0];
        $kariakooMeds  = Medicine::where('pharmacy_id', $kariakoo->id)->get()->keyBy('name');

        $sampleRequests = [
            [
                'reference'        => 'RX-20260701-0001',
                'patient_id'       => $patientUser->id,
                'pharmacy_id'      => $kariakoo->id,
                'medicine_id'      => $kariakooMeds['Paracetamol 500mg']->id ?? null,
                'medicine_name'    => 'Paracetamol 500mg',
                'quantity'         => 10,
                'delivery_address' => 'Mikocheni A, Dar es Salaam',
                'delivery_latitude'  => -6.7700,
                'delivery_longitude' => 39.2400,
                'notes'            => 'Please deliver before 5 PM.',
                'status'           => 'pending',
            ],
            [
                'reference'        => 'RX-20260701-0002',
                'patient_id'       => $patientUser->id,
                'pharmacy_id'      => $kariakoo->id,
                'medicine_id'      => $kariakooMeds['Amoxicillin 500mg']->id ?? null,
                'medicine_name'    => 'Amoxicillin 500mg',
                'quantity'         => 21,
                'delivery_address' => 'Masaki, Dar es Salaam',
                'status'           => 'accepted',
            ],
            [
                'reference'        => 'RX-20260701-0003',
                'patient_id'       => $patientUser->id,
                'pharmacy_id'      => $kariakoo->id,
                'medicine_id'      => $kariakooMeds['ORS Sachets']->id ?? null,
                'medicine_name'    => 'ORS Sachets',
                'quantity'         => 5,
                'delivery_address' => 'Kijitonyama, Dar es Salaam',
                'status'           => 'completed',
            ],
        ];

        foreach ($sampleRequests as $reqData) {
            MedicineRequest::firstOrCreate(['reference' => $reqData['reference']], $reqData);
        }

        $this->call(DemoWorkflowSeeder::class);
    }
}
