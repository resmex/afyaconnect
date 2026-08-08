param([string]$OutputPath = (Join-Path $PSScriptRoot '..\docs\AfyaConnect_How_The_Site_Works.docx'))
$ErrorActionPreference = 'Stop'
$output = [System.IO.Path]::GetFullPath($OutputPath)
$folder = Split-Path -Parent $output
if (-not (Test-Path -LiteralPath $folder)) { New-Item -ItemType Directory -Path $folder | Out-Null }

$word = New-Object -ComObject Word.Application
$word.Visible = $false
$doc = $word.Documents.Add()
$doc.PageSetup.TopMargin = $word.CentimetersToPoints(2.2)
$doc.PageSetup.BottomMargin = $word.CentimetersToPoints(2.2)
$doc.PageSetup.LeftMargin = $word.CentimetersToPoints(2.2)
$doc.PageSetup.RightMargin = $word.CentimetersToPoints(2.2)

function Add-P([string]$Text, [string]$Style = 'Normal') {
    $p = $doc.Paragraphs.Add(); $p.Range.Text = $Text; $p.Range.Style = $Style; $p.Range.InsertParagraphAfter() | Out-Null
}
function Add-H([string]$Text, [int]$Level = 1) { Add-P $Text "Heading $Level" }
function Add-Bullets([string[]]$Items) {
    foreach ($item in $Items) { $p=$doc.Paragraphs.Add(); $p.Range.Text=$item; $p.Range.ListFormat.ApplyBulletDefault(); $p.Range.InsertParagraphAfter() | Out-Null }
}
function Add-Steps([string[]]$Items) {
    foreach ($item in $Items) { $p=$doc.Paragraphs.Add(); $p.Range.Text=$item; $p.Range.ListFormat.ApplyNumberDefault(); $p.Range.InsertParagraphAfter() | Out-Null }
}
function Add-Table([string[]]$Headers, [object[]]$Rows) {
    $range=$doc.Range($doc.Content.End-1,$doc.Content.End-1); $table=$doc.Tables.Add($range,$Rows.Count+1,$Headers.Count)
    $table.Style='Table Grid'; $table.Rows.Item(1).Range.Bold=1
    for($c=0;$c-lt$Headers.Count;$c++){$table.Cell(1,$c+1).Range.Text=$Headers[$c]}
    for($r=0;$r-lt$Rows.Count;$r++){for($c=0;$c-lt$Headers.Count;$c++){$table.Cell($r+2,$c+1).Range.Text=[string]$Rows[$r][$c]}}
    $table.Range.Font.Size=9; $doc.Paragraphs.Add() | Out-Null
}

$title=$doc.Paragraphs.Add(); $title.Range.Text='AFYACONNECT'; $title.Range.Style='Title'; $title.Range.Font.Color=0x4AA316; $title.Alignment=1; $title.Range.InsertParagraphAfter() | Out-Null
$sub=$doc.Paragraphs.Add(); $sub.Range.Text='How the Website Works: User, Business, Payment, Map and Technical Workflows'; $sub.Range.Style='Subtitle'; $sub.Alignment=1; $sub.Range.InsertParagraphAfter() | Out-Null
Add-P 'Prepared from the implemented Laravel application' 'Subtitle'
Add-P ('Generated: ' + (Get-Date -Format 'dd MMMM yyyy')) 'Subtitle'
$doc.Words.Last.InsertBreak(7) | Out-Null

Add-H '1. Executive Overview'
Add-P 'AfyaConnect is a role-based digital healthcare platform that connects patients to hospitals, doctors, nurses, therapists, laboratories and pharmacies. The site centralizes discovery, booking, service delivery, payments, provider wallet credits and operational administration. A user signs in once and is directed to a dashboard that matches the role stored on the user account.'
Add-Bullets @('Patients discover care, book appointments, request home services, order medicines, book laboratory tests and pay.','Healthcare providers receive and process assigned work through dedicated dashboards.','BiasharaPay provides the hosted mobile-money sandbox checkout; bank-card payment is a local demonstration simulation.','Confirmed payments are settled into the correct provider AfyaConnect wallet through an idempotent ledger.','Notifications provide live unread counts and payment or wallet-credit messages.','English and Swahili, light/dark appearance and a persistent sidebar preference are shared interface features.')

Add-H '2. Technology and Architecture'
Add-Table @('Layer','Implementation','Responsibility') @(
    @('Browser interface','Blade, JavaScript, CSS, Google Maps','Forms, dashboards, maps, responsive navigation and interactions'),
    @('Application','Laravel 12 / PHP 8.2','Routing, validation, authorization, business workflows and services'),
    @('Data','MySQL with Eloquent models and migrations','Users, providers, bookings, payments, wallets and notifications'),
    @('External services','BiasharaPay, Google Maps/Places, OpenStreetMap/Overpass, OSRM','Checkout, real facilities, geocoding, distance and routing'),
    @('Security','Laravel auth, CSRF, role middleware, ownership checks, HMAC','Session security, permissions and webhook validation')
)
Add-P 'The browser sends an HTTP request to a named route. Middleware confirms authentication and role. A controller validates the request, invokes a model or service, writes database changes, and returns a Blade page, redirect or JSON response.'

Add-H '3. Authentication and Role Routing'
Add-Steps @('A visitor registers or signs in.','Laravel validates credentials and creates an authenticated session.','The role field identifies patient, doctor, nurse, therapist, hospital administrator, laboratory administrator, pharmacy administrator or system administrator.','Role middleware prevents one role from opening another role dashboard.','The user sees the correct sidebar, top navigation, notifications and available actions.')
Add-Table @('Role','Primary responsibilities') @(
    @('Patient','Search, booking, service requests, medicines, laboratory tests, payments, addresses and records'),
    @('Doctor','Appointments, acceptance/rejection, consultation notes, prescriptions and earnings'),
    @('Nurse','Home-care jobs, map navigation, completion and earnings'),
    @('Therapist','Therapy jobs, navigation, completion and earnings'),
    @('Hospital administrator','Facility activity, appointments, services and staff overview'),
    @('Laboratory administrator','Tests, bookings, workflow status and result upload'),
    @('Pharmacy administrator','Medicines, orders, prescriptions, dispensing and fulfilment'),
    @('System administrator','Platform statistics and user administration')
)

Add-H '4. Patient Journey'
Add-H '4.1 Dashboard and preferences' 2
Add-P 'The patient dashboard summarizes available care and provides shortcuts. The sidebar can collapse or reopen with a directional arrow; its state is saved in localStorage. English/Swahili and light/dark preferences are also persistent. On small screens the sidebar becomes an off-canvas panel.'
Add-H '4.2 Nearby facilities and maps' 2
Add-Steps @('The page requests high-accuracy browser geolocation.','The stable search origin is used for database and Google Places searches.','Registered facilities and map results are combined and nearby duplicates are removed.','Straight-line distance defines the search radius; Google driving distance improves the displayed distance for leading results when available.','Users filter by type, radius and source, select a marker, call, book or start directions.','Search This Area intentionally moves the origin; automatic map fitting does not silently change it.')
Add-P 'If location permission is denied, the site uses the saved session location or the Dar es Salaam default. Google Maps supplies hosted map and place data, while registered facility details remain under AfyaConnect control.'
Add-H '4.3 Appointment booking' 2
Add-Steps @('The patient selects a facility, service and schedule.','Server-side validation verifies required fields and ownership context.','An appointment is created with pending status and a consultation fee.','If the fee is greater than zero, a pending Payment record is created and checkout opens.','The doctor later accepts or rejects the appointment, records notes and may issue a prescription.')
Add-H '4.4 Laboratory booking' 2
Add-Steps @('The patient selects a real registered laboratory and test; the system does not automatically assign the nearest lab.','The patient chooses visit or sample-collection details and a schedule.','A LabBooking and, when priced, a Payment are created with patient_id and the selected lab_id.','The selected laboratory dashboard finds its own lab through labs.admin_user_id and lists bookings whose lab_id matches it.','Laboratory staff can see the linked patient name and test, change status and upload a result document.','The result path is stored on that booking, and the patient booking page only queries bookings owned by the signed-in patient.')
Add-H '4.5 Medicine request' 2
Add-Steps @('The patient selects a registered pharmacy or nearby map result and a medicine.','Quantity, delivery address and prescription information are submitted.','The system calculates the price for registered stock and creates a payment where applicable.','The pharmacy processes the request through accepted, processing, ready, delivery and completed states.')
Add-H '4.6 Home and therapy services' 2
Add-P 'The home-nurse form creates a real HomeServiceRequest. It may be linked to one of the patient appointments, and uses the patient destination coordinates to assign the closest verified, available registered nurse who has saved coordinates. The selected nurse receives a notification and can see the linked care summary. If no eligible located nurse exists, the request remains pending. Therapy requests continue to use ServiceRequest.'
Add-H '4.7 Saved addresses, records and anonymous questions' 2
Add-P 'Patients can maintain default and favourite addresses, review healthcare records, and submit anonymous health questions. Ownership checks ensure a patient can only modify their own records and requests.'

Add-H '5. Provider Workflows'
Add-H '5.1 Doctor' 2
Add-P 'Doctors see assigned appointments, accept or reject them, open consultations, store clinical notes, create prescriptions and review earnings. Wallet credits from confirmed payments appear as AfyaConnect wallet balance.'
Add-H '5.2 Nurse and therapist' 2
Add-P 'A nurse request is assigned to the closest verified and available nurse using a Haversine coordinate calculation. The nurse dashboard displays the patient, linked appointment, diagnosis, plan, laboratory summaries and prescribed medicines. Pending fallback jobs can still be accepted, and row locking prevents two nurses from taking the same job. Only the assigned nurse can complete it.'
Add-H '5.3 Laboratory' 2
Add-P 'A laboratory administrator is linked through labs.admin_user_id. This limits the dashboard to that laboratory, its tests and its bookings. Paid laboratory bookings credit that administrator wallet.'
Add-H '5.4 Pharmacy' 2
Add-P 'A pharmacy administrator is linked through pharmacies.admin_user_id. Staff manage inventory, process medicine requests, look up prescriptions, dispense medicines and update fulfilment status. Confirmed order payments credit the pharmacy administrator wallet.'
Add-H '5.5 Hospital and system administration' 2
Add-P 'Hospital administrators monitor facilities, appointment counts and staffing. Each facility can have an admin_user_id for wallet settlement. System administrators review platform statistics and users.'

Add-H '6. Payment Processing'
Add-H '6.1 Method selection' 2
Add-P 'The checkout displays Airtel Money, Mixx by Yas, M-Pesa, HaloPesa and Bank Card as styled method cards with provider logos. Payment ownership is checked before any action, so one user cannot pay another user payment record.'
Add-H '6.2 Mobile money through BiasharaPay' 2
Add-Steps @('AfyaConnect validates the Tanzanian phone number and selected method.','The server sends payment_amount, currency_code, ref_trx, description, redirect URLs and IPN URL to BiasharaPay with X-Environment, X-Merchant-Key and X-API-Key headers.','BiasharaPay returns a secure payment_url and AfyaConnect redirects the browser to hosted checkout.','The hosted checkout controls the mobile wallet selection, phone prompt and sandbox approval behavior.','On return, AfyaConnect verifies the transaction using GET /api/v1/verify-payment/{transactionId}.','BiasharaPay may also POST a signed IPN webhook. AfyaConnect verifies its HMAC SHA-256 signature before accepting status changes.','Only completed/successful verification changes the local payment to paid and starts wallet settlement.')
Add-P 'The configured environment is sandbox. Sandbox credentials and transactions do not move real money. A public HTTPS APP_URL is required for external IPN delivery; localhost can still demonstrate hosted checkout and return verification. Production requires live credentials, HTTPS and confirmed webhook delivery.'
Add-H '6.3 Bank-card demonstration' 2
Add-P 'Bank Card is a local simulation intended for demonstration. The form requests cardholder name, card number, MM/YY expiry and CVV. It performs Luhn, format and expiry validation. The application does not store or flash the full card number, expiry or CVV; only brand and last four digits enter metadata. No real bank balance is charged in this mode.'

Add-H '7. Wallet Settlement and Money Flow'
Add-P 'AfyaConnect separates external payment collection from its internal provider ledger. BiasharaPay is responsible for the external customer debit in production. PaymentSettlementService is responsible for the internal provider credit after confirmation.'
Add-Steps @('Lock the Payment row in a database transaction.','Stop unless payment status is paid and wallet_credited_at is empty.','Resolve the recipient: assigned provider/doctor/facility administrator, laboratory administrator, pharmacy administrator or service provider.','Create or lock the recipient Wallet.','Create one unique WalletTransaction credit and calculate balance_after.','Increase wallet balance and record recipient_user_id plus wallet_credited_at.','Create a Payment received notification for the provider.','Ignore repeated webhook or verification attempts so the wallet cannot be credited twice.')
Add-P 'If no registered recipient can be resolved, settlement stops safely instead of crediting the wrong person. External map-only pharmacies therefore require registration and an administrator before wallet settlement.'

Add-H '8. Notifications'
Add-P 'AppNotification stores user, title, body, type, data, read_at and timestamps. A view composer supplies the latest ten notifications and unread total to shared top bars. The bell shows a red indicator only when unread records exist.'
Add-Steps @('Click the bell to open the responsive panel.','Click an unread item to send an authenticated PATCH request and set read_at.','Use Mark all read to update all unread records for the signed-in user.','The count and indicator update immediately without a page reload.','Ownership checks prevent changing another user notification.')
Add-P 'Payment confirmation notifies the payer, and provider wallet settlement notifies the recipient.'

Add-H '9. Core Data Model'
Add-Table @('Entity','Important links') @(
    @('User','Role, provider profile, requests, appointments, wallet and notifications'),
    @('Facility','Services, departments, doctors, administrator and appointments'),
    @('Appointment','Patient, facility, doctor/provider, fee, status and payment'),
    @('LabBooking','Patient, lab, test, schedule, result and payment'),
    @('MedicineRequest','Patient, pharmacy, medicine, delivery, status and payment'),
    @('ServiceRequest','Requester, provider, service details, location, price and status'),
    @('Payment','Payer, recipient, payable type/id, gateway IDs, status and credit time'),
    @('Wallet','One account per user, currency and current balance'),
    @('WalletTransaction','Credit/debit, amount, balance after, reference and payment'),
    @('AppNotification','User-scoped message, payload and read time')
)

Add-H '10. Security and Reliability Controls'
Add-Bullets @('Authentication protects private pages; role middleware protects role dashboards.','Resource ownership is checked before payments, notification updates, jobs and patient changes.','CSRF protects browser mutations; only the external IPN endpoint is excluded.','IPN signatures use the server-side secret and constant-time hash comparison.','Sensitive keys remain in .env and are never rendered into browser code.','Card number, expiry and CVV are excluded from session flash data; CVV is never persisted.','Validation occurs server-side even when JavaScript improves usability.','Database transactions and row locks protect wallet balances.','Unique references and wallet_credited_at provide duplicate-settlement protection.','Uploaded files use controlled application services and authorized workflows.')

Add-H '11. Demonstration Walkthrough'
Add-Steps @('Sign in as a patient and open Nearby Facilities. Allow location permission and demonstrate filters, real facilities, map markers and directions.','Book a priced appointment, lab test or medicine request.','At checkout, show the provider-logo cards. Choose mobile money to demonstrate BiasharaPay sandbox hosted checkout, or Bank Card for local validated simulation.','Complete the sandbox flow and return to AfyaConnect. Show the paid booking and payer notification.','Sign in as the receiving provider. Open notifications and show Payment received plus the increased AfyaConnect wallet balance.','Repeat verification or callback to explain that idempotency prevents double credit.','Demonstrate provider status transitions, sidebar collapse persistence, English/Swahili, dark mode and compact pagination.','Open the system or facility administration dashboard to explain oversight.')

Add-H '12. Exact Assignment, Identity and Result Logic'
Add-Table @('Workflow','How the recipient is chosen','How the recipient knows the patient','How information returns') @(
    @('Nurse','The closest verified and available registered nurse with coordinates is assigned automatically; otherwise the job remains pending.','HomeServiceRequest stores patient_id, provider_id and appointment_id. The assigned nurse sees the linked care summary.','Patient records show the assigned nurse and job status.'),
    @('Therapist','All qualified dashboard users see pending therapist/physiotherapist ServiceRequest records; the accepting user becomes provider_id.','ServiceRequest stores requester_id plus client name, phone and relationship fields.','Status changes remain on the request and can be shown to its requester.'),
    @('Laboratory','The patient explicitly selects a registered lab and test. The booking is routed by lab_id, not proximity.','LabBooking stores patient_id; the selected lab dashboard loads the patient relation and displays the patient name.','Uploaded result_file_path is attached to the same booking. The patient sees a result link only through their own bookings.'),
    @('Pharmacy','The patient explicitly selects a registered pharmacy. The request is routed by pharmacy_id.','MedicineRequest stores patient_id and the pharmacy dashboard loads that patient relation.','Order status and fulfilment remain on the medicine request; payment confirmation also creates notifications.'),
    @('Hospital/doctor','The patient selects a facility, service and schedule. Assignment follows the appointment facility and doctor/provider fields, not automatic nearest selection.','Appointment stores patient_id, and authorized facility/doctor views load that relation.','Appointment status, consultation notes and prescriptions remain linked to the patient appointment.')
)
Add-H '12.1 Connected appointment care case' 2
Add-Steps @('A new appointment is assigned to a verified doctor registered at the selected facility, using the doctor with the fewest active appointments.','The doctor records a clinical summary, diagnosis and treatment plan on the appointment.','The doctor selects a registered laboratory and test; the created lab booking carries appointment_id, patient_id and ordered_by_doctor_id.','The selected lab sees the doctor order, uploads a PDF and result summary, and the patient plus appointment doctor are notified.','The doctor reviews the authenticated result, updates treatment and issues a prescription linked to the same appointment.','The patient selects a registered pharmacy; AfyaConnect creates a medicine request linked to the prescription and appointment.','The selected pharmacy sees only the signed medicine instructions needed for dispensing.','When a nurse request is linked to the appointment, the assigned nurse sees the relevant summary, plan, results and medicines.')
Add-H '12.2 Privacy and remaining production improvements' 2
Add-Bullets @('Laboratory result files use an authenticated download controller; patient, appointment doctor, selected lab and assigned linked nurse are authorized.','Lab and pharmacy mutation actions verify organization ownership.','Pharmacy access follows least privilege and does not expose the complete diagnosis.','Road travel time, service-radius limits, nurse decline/time-out reassignment and live availability would improve the current Haversine nearest-nurse selection.','Clinical audit logs, consent withdrawal, document versioning and production-grade medical-data governance should be added before real clinical deployment.','Map-only facilities must register and link an administrator before receiving protected clinical work.')

Add-H '13. Important Operational Notes'
Add-Bullets @('Sandbox transactions prove integration logic but do not move real funds.','Production mobile-money collection requires production BiasharaPay credentials and X-Environment: production.','Production requires a public HTTPS APP_URL so success, failure, cancel and IPN URLs are reachable.','Facility, laboratory and pharmacy administrator relationships must be populated for correct wallet recipients.','External map-only organizations must register before they can receive AfyaConnect wallet credits.','Automated test database configuration should be corrected before relying on the complete feature test suite.','Secrets shown during demonstrations should be rotated before production deployment.')

Add-H '14. Main URL Guide'
Add-Table @('Area','Example path') @(
    @('Authentication','/login, /register'),@('Patient','/patient/dashboard, /patient/nearby, /patient/appointments'),
    @('Patient services','/patient/lab-bookings, /patient/medicine-requests, /patient/service-requests'),
    @('Wallet','/patient/wallet'),@('Payments','/payments/{payment}, /payments/result, /payments/ipn'),
    @('Doctor','/doctor/dashboard, /doctor/appointments, /doctor/earnings'),
    @('Nurse','/nurse/dashboard, /nurse/jobs, /nurse/map'),@('Therapist','/therapist/dashboard, /therapist/jobs'),
    @('Laboratory','/lab/dashboard, /lab/tests'),@('Pharmacy','/pharmacy/dashboard, /pharmacy/orders'),
    @('Administration','/hospital/dashboard, /admin/dashboard, /admin/users')
)

Add-H '15. Conclusion'
Add-P 'AfyaConnect now connects the appointment, doctor care plan, selected laboratory, authenticated results, prescription, patient-selected pharmacy and nearest eligible nurse through shared record identifiers and role-scoped authorization. Payment remains sandbox/demo configured, and the production governance improvements listed above remain necessary before handling real clinical care.'

$doc.Styles.Item('Normal').Font.Name='Aptos'; $doc.Styles.Item('Normal').Font.Size=10.5
$doc.Styles.Item('Heading 1').Font.Color=0x337A16
$doc.Styles.Item('Heading 2').Font.Color=0x4AA316
$doc.SaveAs2($output,16)
$doc.Close(); $word.Quit()
[System.Runtime.InteropServices.Marshal]::ReleaseComObject($doc) | Out-Null
[System.Runtime.InteropServices.Marshal]::ReleaseComObject($word) | Out-Null
Write-Output $output
