<?php

namespace Database\Seeders;

use App\Models\AnonymousQuestion;
use App\Models\AppNotification;
use App\Models\Appointment;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Facility;
use App\Models\FacilityService;
use App\Models\HomeServiceRequest;
use App\Models\Lab;
use App\Models\LabBooking;
use App\Models\Medicine;
use App\Models\MedicineRequest;
use App\Models\Nurse;
use App\Models\Payment;
use App\Models\Pharmacy;
use App\Models\Prescription;
use App\Models\ProviderPayout;
use App\Models\SavedAddress;
use App\Models\ServiceRequest;
use App\Models\Specialization;
use App\Models\Therapist;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DemoWorkflowSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $patient = User::where('email', 'patient@afyaconnect.test')->firstOrFail();
            $doctorUser = User::where('email', 'doctor@afyaconnect.test')->firstOrFail();
            $nurseUser = User::where('email', 'nurse@afyaconnect.test')->firstOrFail();
            $therapistUser = User::where('email', 'therapist@afyaconnect.test')->firstOrFail();

            $secondPatient = User::updateOrCreate(
                ['email' => 'patient2@afyaconnect.test'],
                [
                    'first_name' => 'Baraka',
                    'last_name' => 'Mushi',
                    'phone' => '+255713000002',
                    'role' => 'patient',
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'latitude' => -6.7924,
                    'longitude' => 39.2083,
                ]
            );

            $patient->update(['latitude' => -6.7700, 'longitude' => 39.2400]);

            $facility = Facility::where('slug', 'muhimbili-national-hospital')->firstOrFail();
            $department = Department::updateOrCreate(
                ['facility_id' => $facility->id, 'name' => 'General Medicine'],
                ['icon' => 'stethoscope']
            );
            $service = FacilityService::updateOrCreate(
                ['facility_id' => $facility->id, 'name' => 'General Consultation'],
                ['department_id' => $department->id, 'price' => 30000, 'duration_minutes' => 30]
            );

            $doctor = Doctor::updateOrCreate(
                ['user_id' => $doctorUser->id],
                [
                    'facility_id' => $facility->id,
                    'department_id' => $department->id,
                    'specialty' => 'General Medicine',
                    'bio' => 'Verified AfyaConnect demonstration doctor.',
                    'years_experience' => 8,
                    'consultation_fee' => 30000,
                    'rating' => 4.7,
                    'reviews_count' => 18,
                    'is_verified' => true,
                ]
            );

            Nurse::updateOrCreate(
                ['user_id' => $nurseUser->id],
                [
                    'facility_id' => $facility->id,
                    'bio' => 'Home-care and post-operative support nurse.',
                    'years_experience' => 6,
                    'hourly_rate' => 25000,
                    'rating' => 4.6,
                    'reviews_count' => 12,
                    'is_verified' => true,
                    'available' => true,
                ]
            );

            $physio = Specialization::where('name', 'Physiotherapy')->first();
            Therapist::updateOrCreate(
                ['user_id' => $therapistUser->id],
                [
                    'specialization_id' => $physio?->id,
                    'facility_id' => $facility->id,
                    'therapy_type' => 'Physiotherapy',
                    'bio' => 'Mobility, rehabilitation and recovery specialist.',
                    'years_experience' => 7,
                    'consultation_fee' => 35000,
                    'rating' => 4.8,
                    'reviews_count' => 15,
                    'is_verified' => true,
                ]
            );

            SavedAddress::updateOrCreate(
                ['user_id' => $patient->id, 'label' => 'Home'],
                [
                    'recipient_name' => $patient->name,
                    'recipient_phone' => $patient->phone,
                    'relationship' => 'self',
                    'formatted_address' => 'Mikocheni A, Dar es Salaam',
                    'region' => 'Dar es Salaam',
                    'district' => 'Kinondoni',
                    'ward' => 'Mikocheni',
                    'latitude' => -6.7700,
                    'longitude' => 39.2400,
                    'is_default' => true,
                    'is_favourite' => true,
                ]
            );

            $appointmentStates = [
                ['pending', now()->addDay()->setTime(9, 0), 'Demo pending consultation', 'pending'],
                ['confirmed', now()->addDays(2)->setTime(11, 0), 'Demo confirmed follow-up', 'paid'],
                ['completed', now()->subDay()->setTime(10, 0), 'Demo completed consultation', 'paid'],
                ['cancelled', now()->subDays(3)->setTime(14, 0), 'Demo cancelled consultation', 'refunded'],
            ];

            $appointments = [];
            foreach ($appointmentStates as [$status, $scheduledAt, $notes, $paymentStatus]) {
                $appointments[$status] = Appointment::updateOrCreate(
                    ['patient_id' => $patient->id, 'provider_id' => $doctorUser->id, 'notes' => $notes],
                    [
                        'facility_id' => $facility->id,
                        'service_id' => $service->id,
                        'department_id' => $department->id,
                        'doctor_id' => $doctor->id,
                        'scheduled_at' => $scheduledAt,
                        'status' => $status,
                        'consultation_fee' => 30000,
                        'payment_status' => $paymentStatus,
                    ]
                );
            }

            $this->seedServiceRequests($patient, $nurseUser, 'nurse', 25000);
            $this->seedServiceRequests($secondPatient, $therapistUser, 'therapist', 35000);
            $this->seedNurseJobs($patient, $nurseUser);

            $lab = Lab::whereNotNull('admin_user_id')->firstOrFail();
            $labTests = $lab->tests()->take(6)->get()->values();
            $labStates = ['pending', 'accepted', 'sample_collected', 'processing', 'completed', 'rejected'];
            foreach ($labStates as $index => $status) {
                $test = $labTests[$index % $labTests->count()];
                LabBooking::updateOrCreate(
                    ['patient_id' => $patient->id, 'lab_id' => $lab->id, 'notes' => "Demo {$status} lab booking"],
                    [
                        'lab_test_id' => $test->id,
                        'test_name' => $test->name,
                        'mode' => $index % 2 === 0 ? 'visit' : 'home_collection',
                        'collection_latitude' => -6.7700,
                        'collection_longitude' => 39.2400,
                        'collection_address' => 'Mikocheni A, Dar es Salaam',
                        'scheduled_at' => now()->addDays($index - 2)->setTime(8 + $index, 0),
                        'status' => $status,
                        'price' => $test->price,
                        'result_file_path' => $status === 'completed' ? 'lab-results/demo-full-blood-count.pdf' : null,
                    ]
                );
            }

            $pharmacy = Pharmacy::whereNotNull('admin_user_id')->firstOrFail();
            $medicines = Medicine::where('pharmacy_id', $pharmacy->id)->take(8)->get()->values();
            $medicineStates = ['pending', 'accepted', 'processing', 'ready_for_pickup', 'out_for_delivery', 'completed', 'rejected', 'cancelled'];
            foreach ($medicineStates as $index => $status) {
                $medicine = $medicines[$index % $medicines->count()];
                MedicineRequest::updateOrCreate(
                    ['reference' => sprintf('RX-DEMO-%04d', $index + 1)],
                    [
                        'patient_id' => $patient->id,
                        'pharmacy_id' => $pharmacy->id,
                        'medicine_id' => $medicine->id,
                        'medicine_name' => $medicine->name,
                        'quantity' => $index + 1,
                        'delivery_latitude' => -6.7700,
                        'delivery_longitude' => 39.2400,
                        'delivery_address' => 'Mikocheni A, Dar es Salaam',
                        'notes' => "Demo {$status} medicine request",
                        'status' => $status,
                        'price' => $medicine->price * ($index + 1),
                    ]
                );
            }

            Prescription::updateOrCreate(
                ['ref' => 'RX-DEMO-ACTIVE'],
                [
                    'doctor_id' => $doctor->id,
                    'patient_id' => $patient->id,
                    'appointment_id' => $appointments['completed']->id,
                    'medicine' => 'Amoxicillin 500mg',
                    'instructions' => 'Take after food, three times daily for seven days.',
                    'status' => 'active',
                    'signed_at' => now()->subDay(),
                ]
            );
            Prescription::updateOrCreate(
                ['ref' => 'RX-DEMO-DISPENSED'],
                [
                    'doctor_id' => $doctor->id,
                    'patient_id' => $secondPatient->id,
                    'appointment_id' => null,
                    'medicine' => 'Paracetamol 500mg',
                    'instructions' => 'Take two tablets when required.',
                    'status' => 'dispensed',
                    'signed_at' => now()->subDays(5),
                ]
            );

            foreach ([
                ['General health', 'How can I manage a recurring headache?', 'open'],
                ['Nutrition', 'Which foods support recovery after illness?', 'answered'],
                ['Mental health', 'What are simple ways to reduce daily stress?', 'open'],
            ] as [$category, $question, $status]) {
                AnonymousQuestion::updateOrCreate(
                    ['patient_id' => $patient->id, 'question' => $question],
                    ['category' => $category, 'is_anonymous' => true, 'status' => $status]
                );
            }

            $this->seedPayments($patient, $appointments);
            $this->seedProviderActivity($doctorUser, $nurseUser, $therapistUser);
        });
    }

    private function seedServiceRequests(User $requester, User $provider, string $type, int $price): void
    {
        foreach (['pending', 'accepted', 'on_the_way', 'arrived', 'completed', 'rejected', 'cancelled'] as $index => $status) {
            ServiceRequest::updateOrCreate(
                ['requester_id' => $requester->id, 'notes' => "Demo {$type} {$status} request"],
                [
                    'provider_id' => $status === 'pending' ? null : $provider->id,
                    'provider_role' => $type,
                    'service_type' => $type,
                    'request_for' => 'self',
                    'client_name' => $requester->name,
                    'client_phone' => $requester->phone,
                    'service_latitude' => -6.7700 + ($index * 0.001),
                    'service_longitude' => 39.2400 + ($index * 0.001),
                    'service_address' => 'Mikocheni, Dar es Salaam',
                    'preferred_date' => now()->addDays($index - 2)->toDateString(),
                    'preferred_time' => sprintf('%02d:00:00', 8 + $index),
                    'price' => $price,
                    'status' => $status,
                ]
            );
        }
    }

    private function seedPayments(User $patient, array $appointments): void
    {
        foreach ([
            ['pending', $appointments['pending'], 'PAY-DEMO-PENDING', null],
            ['paid', $appointments['completed'], 'PAY-DEMO-PAID', now()->subDay()],
            ['refunded', $appointments['cancelled'], 'PAY-DEMO-REFUNDED', now()->subDays(3)],
        ] as [$status, $appointment, $reference, $paidAt]) {
            Payment::updateOrCreate(
                ['reference' => $reference],
                [
                    'user_id' => $patient->id,
                    'payable_type' => 'appointment',
                    'payable_id' => $appointment->id,
                    'amount' => 30000,
                    'currency' => 'TZS',
                    'method' => 'mpesa',
                    'status' => $status,
                    'paid_at' => $paidAt,
                ]
            );
        }
    }

    private function seedNurseJobs(User $patient, User $nurse): void
    {
        foreach (['pending', 'accepted', 'on_the_way', 'completed', 'cancelled'] as $index => $status) {
            HomeServiceRequest::updateOrCreate(
                ['patient_id' => $patient->id, 'notes' => "Demo nurse job {$status}"],
                [
                    'provider_id' => $status === 'pending' ? null : $nurse->id,
                    'service_type' => 'nurse',
                    'task' => ['Blood pressure check', 'Wound dressing', 'Medication support', 'Post-operative care', 'Elderly care'][$index],
                    'address' => 'Mikocheni, Dar es Salaam',
                    'latitude' => -6.7700 + ($index * 0.001),
                    'longitude' => 39.2400 + ($index * 0.001),
                    'scheduled_at' => now()->addDays($index - 2)->setTime(9 + $index, 0),
                    'status' => $status,
                    'price' => 25000 + ($index * 2500),
                ]
            );
        }
    }

    private function seedProviderActivity(User ...$providers): void
    {
        foreach ($providers as $index => $provider) {
            ProviderPayout::updateOrCreate(
                ['provider_id' => $provider->id, 'notes' => 'Demo completed payout'],
                [
                    'provider_role' => $provider->role,
                    'amount' => 45000 + ($index * 10000),
                    'method' => 'M-Pesa',
                    'status' => 'paid',
                    'payout_date' => now()->subDays(2)->toDateString(),
                    'paid_at' => now()->subDays(2),
                ]
            );
            ProviderPayout::updateOrCreate(
                ['provider_id' => $provider->id, 'notes' => 'Demo pending payout'],
                [
                    'provider_role' => $provider->role,
                    'amount' => 25000 + ($index * 10000),
                    'method' => 'M-Pesa',
                    'status' => 'pending',
                    'payout_date' => now()->addDays(2)->toDateString(),
                ]
            );

            AppNotification::updateOrCreate(
                ['user_id' => $provider->id, 'title' => 'New demo request'],
                [
                    'body' => 'A pending service is ready for workflow testing.',
                    'type' => 'info',
                    'data' => ['demo' => true, 'role' => $provider->role],
                    'read_at' => null,
                ]
            );
        }
    }
}
