# Clinic Appointment System

IT 110 Final Project (Laravel)
**Section:** `[section]`  **Repository:** `Final-Lara-Proj-[Section]-Dagani-Clado-Busa`

## Members and modules

| Member | Module | Branch | Tables |
|---|---|---|---|
| 1 Dagani (Leader) | Login, roles, dashboard, layout, reports, audit logs, integration | `dev-member1-Dagani` | roles, users, refresh_sessions, audit_logs |
| 2 Clado | Patients, medical records, prescriptions | `dev-member2-Clado` | patients, medical_records, prescriptions |
| 3 Busa | Appointments, doctors, specialties, schedules | `dev-member3-Busa` | appointments, specialties, doctors, doctor_schedules |

## ERD

![ERD](docs/erd.png)

The diagram matches the migrations (source: `docs/erd.mmd`). Added to the first approved version:

- `patients`: `gender`, `phone`, `photo_path`
- `appointments`: `purpose`; statuses are Pending, Confirmed, Completed, Cancelled
- `prescriptions`: `medication_name`, `dosage`, `instructions`
- `users`: `email_verified_at`, `remember_token` (Laravel Breeze)

Breeze also uses a `password_reset_tokens` table, which is not drawn.

## Setup

Requirements: PHP 8.2+ (with SQLite), Composer, Node.js 20.19+ or 22.12+.

```bash
composer install
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate
php artisan migrate --seed  # answer "yes" if asked to create the SQLite file
npm install
npm run build
php artisan serve           # if it fails on Windows: php -S 127.0.0.1:8000 -t public
```

## Default logins

| Role | Email | Password |
|---|---|---|
| Admin | admin@clinic.test | password |
| Staff | staff@clinic.test | password |

New registrations become Staff. Only Admin can delete.

## Business rules

- Pending and Confirmed appointments must be in the future, inside the doctor's schedule, and 30 minutes apart.
- One medical record per appointment; saving it marks the appointment Completed.
- Patients, medical records and prescriptions are soft deleted.

## Tests

`php artisan test`

## Screenshots

Add one per module in `docs/screenshots/`.

Icons, fonts and charts load from a CDN, so the demo computer needs internet.
