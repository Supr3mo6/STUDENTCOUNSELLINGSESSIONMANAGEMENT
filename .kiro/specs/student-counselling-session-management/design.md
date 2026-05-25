# Design Document

## Overview

The Student Counselling Session Management System is a Laravel 11 web application using Blade templates, Tailwind CSS, and MySQL. It has three user roles — Admin, Counsellor, and Student — each with a dedicated dashboard and feature set. Laravel Breeze handles authentication. The `role` middleware already exists and is registered as `role` in `bootstrap/app.php`.

---

## Architecture

```
Browser
  └── Laravel Router (routes/web.php)
        └── Middleware (auth, role)
              └── Controllers
                    └── Models (Eloquent)
                          └── MySQL Database
```

All pages are server-rendered Blade views. No API or SPA layer is needed.

---

## Database Schema

### Existing Tables (already migrated)

**users**
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| name | varchar(255) | |
| email | varchar(255) unique | |
| email_verified_at | timestamp nullable | |
| password | varchar(255) | hashed |
| role | varchar(255) | default: `student` — values: `admin`, `counsellor`, `student` |
| remember_token | varchar(100) | |
| deleted_at | timestamp nullable | soft delete (to be added) |
| created_at / updated_at | timestamps | |

**counseling_sessions**
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| student_id | FK → users.id | cascade delete |
| counsellor_id | FK → users.id nullable | null on delete |
| scheduled_at | datetime | |
| status | varchar | `pending`, `approved`, `completed`, `cancelled` |
| concern | varchar(255) | short reason |
| concern_type | varchar(50) | `Academic`, `Personal`, `Family`, `Career` (to be added) |
| intake_details | text nullable | |
| subjective | text nullable | SOAP note |
| objective | text nullable | SOAP note |
| assessment | text nullable | SOAP note |
| plan | text nullable | SOAP note |
| notes | text nullable | general remarks |
| created_at / updated_at | timestamps | |

### New Tables (to be created via migrations)

**counsellor_availability**
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| counsellor_id | FK → users.id | cascade delete |
| day_of_week | tinyint | 0=Sunday … 6=Saturday |
| start_time | time | |
| end_time | time | |
| created_at / updated_at | timestamps | |

**announcements**
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| title | varchar(150) | |
| body | text | |
| is_active | boolean | default: true |
| created_at / updated_at | timestamps | |

---

## Models

| Model | Table | Key Relationships |
|---|---|---|
| `User` | users | hasMany CounselingSession (as student), hasMany CounselingSession (as counsellor), hasMany CounsellorAvailability |
| `CounselingSession` | counseling_sessions | belongsTo User (student), belongsTo User (counsellor) |
| `CounsellorAvailability` | counsellor_availability | belongsTo User (counsellor) |
| `Announcement` | announcements | — |

### Changes to existing models

**User** — add `SoftDeletes` trait, add `counselingSessions()` and `availability()` relationships.

**CounselingSession** — add `concern_type` to `$fillable`, update status values from `confirmed` → `approved`.

---

## Controllers & Routes

### Authentication (Laravel Breeze — already exists)
| Route | Controller | Notes |
|---|---|---|
| GET /login | Auth\AuthenticatedSessionController | |
| POST /login | Auth\AuthenticatedSessionController | redirect by role after login |
| POST /logout | Auth\AuthenticatedSessionController | |
| GET /register | Auth\RegisteredUserController | |
| POST /register | Auth\RegisteredUserController | assign `student` role |

### Dashboards
| Route | Controller@method | Middleware | Role |
|---|---|---|---|
| GET /dashboard/admin | DashboardController@admin | auth, role:admin | Admin |
| GET /dashboard/counsellor | DashboardController@counsellor | auth, role:counsellor | Counsellor |
| GET /dashboard/student | DashboardController@student | auth, role:student | Student |
| GET /dashboard | DashboardController@redirect | auth | All — redirects to role dashboard |

### Appointments (Students book, Counsellors manage)
| Route | Controller@method | Middleware | Notes |
|---|---|---|---|
| GET /appointments | AppointmentController@index | auth | Role-filtered list |
| GET /appointments/create | AppointmentController@create | auth, role:student | Booking form |
| POST /appointments | AppointmentController@store | auth, role:student | Create appointment |
| GET /appointments/{id} | AppointmentController@show | auth | View detail |
| GET /appointments/{id}/edit | AppointmentController@edit | auth, role:student | Edit pending only |
| PUT /appointments/{id} | AppointmentController@update | auth, role:student | Update pending only |
| DELETE /appointments/{id} | AppointmentController@destroy | auth, role:student | Cancel pending only |
| PATCH /appointments/{id}/approve | AppointmentController@approve | auth, role:counsellor | Approve |
| PATCH /appointments/{id}/reject | AppointmentController@reject | auth, role:counsellor | Reject → cancelled |
| PATCH /appointments/{id}/reschedule | AppointmentController@reschedule | auth, role:counsellor | Reschedule |

### Session Notes (Counsellors write SOAP notes)
| Route | Controller@method | Middleware | Notes |
|---|---|---|---|
| GET /appointments/{id}/notes | SessionNotesController@edit | auth, role:counsellor | Notes form |
| PUT /appointments/{id}/notes | SessionNotesController@update | auth, role:counsellor | Save notes → completed |

### Student Profile & History
| Route | Controller@method | Middleware | Notes |
|---|---|---|---|
| GET /profile | ProfileController@edit | auth | View/edit profile |
| PUT /profile | ProfileController@update | auth | Update profile |
| GET /history | HistoryController@index | auth, role:student | Counselling history list |
| GET /history/{id} | HistoryController@show | auth, role:student | View session detail |

### Admin — Student Management
| Route | Controller@method | Middleware | Notes |
|---|---|---|---|
| GET /admin/students | Admin\StudentController@index | auth, role:admin | Paginated list + search |
| GET /admin/students/create | Admin\StudentController@create | auth, role:admin | Create form |
| POST /admin/students | Admin\StudentController@store | auth, role:admin | Create student |
| GET /admin/students/{id}/edit | Admin\StudentController@edit | auth, role:admin | Edit form |
| PUT /admin/students/{id} | Admin\StudentController@update | auth, role:admin | Update student |
| DELETE /admin/students/{id} | Admin\StudentController@destroy | auth, role:admin | Soft delete |

### Admin — Counsellor Management
| Route | Controller@method | Middleware | Notes |
|---|---|---|---|
| GET /admin/counsellors | Admin\CounsellorController@index | auth, role:admin | Paginated list |
| GET /admin/counsellors/create | Admin\CounsellorController@create | auth, role:admin | Create form |
| POST /admin/counsellors | Admin\CounsellorController@store | auth, role:admin | Create counsellor |
| GET /admin/counsellors/{id}/edit | Admin\CounsellorController@edit | auth, role:admin | Edit form |
| PUT /admin/counsellors/{id} | Admin\CounsellorController@update | auth, role:admin | Update counsellor |
| GET /admin/counsellors/{id}/availability | Admin\CounsellorController@availability | auth, role:admin | Manage slots |
| POST /admin/counsellors/{id}/availability | Admin\CounsellorController@storeAvailability | auth, role:admin | Add slot |
| DELETE /admin/counsellors/{id}/availability/{slot} | Admin\CounsellorController@destroyAvailability | auth, role:admin | Remove slot |

### Admin — Reports
| Route | Controller@method | Middleware | Notes |
|---|---|---|---|
| GET /admin/reports | Admin\ReportController@index | auth, role:admin | Monthly summary + concern type |
| GET /admin/reports/export-pdf | Admin\ReportController@exportPdf | auth, role:admin | PDF download |

### Admin — Announcements
| Route | Controller@method | Middleware | Notes |
|---|---|---|---|
| GET /admin/announcements | Admin\AnnouncementController@index | auth, role:admin | List |
| GET /admin/announcements/create | Admin\AnnouncementController@create | auth, role:admin | Create form |
| POST /admin/announcements | Admin\AnnouncementController@store | auth, role:admin | Store |
| PATCH /admin/announcements/{id}/deactivate | Admin\AnnouncementController@deactivate | auth, role:admin | Deactivate |

---

## Views (Blade)

```
resources/views/
├── layouts/
│   ├── app.blade.php          # Authenticated layout (nav, announcements bar)
│   └── guest.blade.php        # Login/register layout
├── dashboard/
│   ├── admin.blade.php
│   ├── counsellor.blade.php
│   └── student.blade.php
├── appointments/
│   ├── index.blade.php        # Role-filtered list
│   ├── create.blade.php       # Student booking form
│   ├── show.blade.php         # Detail view
│   ├── edit.blade.php         # Student edit form
│   └── notes.blade.php        # Counsellor SOAP notes form
├── history/
│   ├── index.blade.php        # Student history list
│   └── show.blade.php         # Session detail
├── profile/
│   └── edit.blade.php         # Profile update form
├── admin/
│   ├── students/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   └── edit.blade.php
│   ├── counsellors/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   ├── edit.blade.php
│   │   └── availability.blade.php
│   ├── reports/
│   │   └── index.blade.php
│   └── announcements/
│       ├── index.blade.php
│       └── create.blade.php
└── components/
    └── announcement-banner.blade.php
```

---

## Key Implementation Details

### Role Redirect After Login
Modify `AuthenticatedSessionController` to redirect based on `auth()->user()->role` after login:
- `admin` → `/dashboard/admin`
- `counsellor` → `/dashboard/counsellor`
- `student` → `/dashboard/student`

### RoleMiddleware Fix
The current `RoleMiddleware` calls `abort(403)` for unauthenticated users instead of redirecting to login. Fix: check `if (!$user) return redirect()->route('login');`

### Soft Deletes
Add `deleted_at` column to `users` table via a new migration. Add `SoftDeletes` trait to the `User` model.

### concern_type Column
Add `concern_type` column to `counseling_sessions` table via a new migration.

### Status Values
Standardise status to: `pending`, `approved`, `completed`, `cancelled`. The existing code uses `confirmed` — update to `approved` throughout.

### Reports (Charts)
Use **Chart.js** (CDN) for rendering bar/pie charts in the reports view. Use **DomPDF** (`barryvdh/laravel-dompdf`) for PDF export.

### Announcements on Dashboard
The `app.blade.php` layout queries active announcements and passes them to all views via a View Composer registered in `AppServiceProvider`.

---

## Migrations Needed

1. `add_soft_deletes_to_users_table` — adds `deleted_at` to users
2. `add_concern_type_to_counseling_sessions_table` — adds `concern_type` varchar(50)
3. `create_counsellor_availability_table` — new table
4. `create_announcements_table` — new table

---

## Third-Party Packages

| Package | Purpose | Install |
|---|---|---|
| `barryvdh/laravel-dompdf` | PDF export for reports | `composer require barryvdh/laravel-dompdf` |
| Chart.js | Charts in reports view | CDN (no install needed) |
