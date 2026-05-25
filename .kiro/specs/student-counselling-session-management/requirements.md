# Requirements Document

## Introduction

The Student Counselling Session Management System is a Laravel web application that replaces manual, paper-based counselling workflows at an educational institution. It eliminates lost records, double-booked schedules, and fragmented student history by providing a centralised, role-based platform for three user types: Admin, Counsellor, and Student. The system covers authentication, appointment scheduling, session record-keeping, user management, and reporting.

The application is built on Laravel with Laravel Breeze authentication already scaffolded. Role-based middleware (`RoleMiddleware`), a `CounselingSession` model, and a `CounselingSessionController` are already in place as a starting foundation.

---

## Glossary

- **System**: The Student Counselling Session Management System (Laravel web application)
- **Admin**: An authenticated user with the `admin` role who manages the entire system
- **Counsellor**: An authenticated user with the `counsellor` role who conducts counselling sessions
- **Student**: An authenticated user with the `student` role who requests counselling appointments
- **Appointment**: A counselling session request submitted by a Student, with a status of Pending, Approved, Completed, or Cancelled
- **Session Record**: The confidential record of a completed counselling session, including SOAP notes (Subjective, Objective, Assessment, Plan) and remarks
- **SOAP Notes**: A structured clinical documentation format comprising Subjective, Objective, Assessment, and Plan fields
- **Dashboard**: The role-specific landing page displayed after login
- **Concern Type**: A categorised label for the reason a Student is seeking counselling (e.g., Academic, Personal, Family, Career)
- **Availability Slot**: A defined date-and-time window during which a Counsellor is available to accept appointments
- **RoleMiddleware**: The existing Laravel middleware that restricts route access based on the authenticated user's role
- **Breeze**: The Laravel Breeze authentication scaffolding already installed in the project

---

## Requirements

### Requirement 1: Role-Based Authentication and Access Control

**User Story:** As a user of the system, I want to log in with my credentials and be directed to a role-appropriate interface, so that I can only access features relevant to my role.

#### Acceptance Criteria

1. WHEN a visitor submits valid credentials, THE System SHALL authenticate the user and redirect them to their role-specific Dashboard — the Student Dashboard for the `student` role, the Counsellor Dashboard for the `counsellor` role, and the Admin Dashboard for the `admin` role.
2. WHEN a visitor submits invalid credentials, THE System SHALL display an error message stating the credentials do not match any account and retain the submitted email in the login form without revealing which field is incorrect.
3. WHEN a visitor submits invalid credentials 5 or more times within 1 minute from the same IP address, THE System SHALL lock the login form for 60 seconds and display a message indicating the lockout duration.
4. WHEN a Student submits a registration form with a unique email, a name between 1 and 255 characters, and matching passwords of at least 8 characters, THE System SHALL create a new user account with the `student` role and redirect the user to the Student Dashboard.
5. IF a registration form is submitted with an email that already exists in the database, THEN THE System SHALL reject the submission and display a field-level validation error on the email field.
6. WHEN an authenticated user requests logout, THE System SHALL invalidate the session and redirect the user to the login page.
7. WHILE a user is unauthenticated, THE System SHALL redirect any request to a protected route to the login page.
8. WHILE a user is authenticated with the `student` role, THE System SHALL deny access to Admin and Counsellor routes and return an HTTP 403 response.
9. WHILE a user is authenticated with the `counsellor` role, THE System SHALL deny access to Admin routes and return an HTTP 403 response.
10. THE System SHALL enforce role-based access control on all protected routes using the existing RoleMiddleware, applying authentication checks before role checks so that unauthenticated requests are redirected to the login page rather than receiving an HTTP 403 response.

---

### Requirement 2: Role-Specific Dashboards

**User Story:** As an authenticated user, I want to see a dashboard tailored to my role, so that I can quickly understand the current state of activity relevant to me.

#### Acceptance Criteria

1. WHEN an Admin accesses the Dashboard, THE System SHALL display the total number of registered Students, total number of registered Counsellors, total number of Appointments across all statuses, and the count of Appointments with Pending status.
2. WHEN a Counsellor accesses the Dashboard, THE System SHALL display the count of Appointments scheduled for the current calendar day, a list of upcoming Appointments within the next 7 days sorted by scheduled date ascending and showing Student name, scheduled date and time, and Concern Type for each entry, and the count of Appointments with Pending status assigned to that Counsellor.
3. WHEN a Student accesses the Dashboard and the Student has at least one Appointment, THE System SHALL display the status of the Student's most recent Appointment, the date and time of the Student's next upcoming Appointment with `approved` status, and a count of the Student's Appointments for each of the four statuses (Pending, Approved, Completed, Cancelled).
4. WHEN a Student accesses the Dashboard and the Student has no Appointments, THE System SHALL display a message indicating no appointments have been made yet and a prompt to request a new appointment.
5. THE System SHALL load each Dashboard within 2 seconds when the database contains up to 10,000 Appointment records and up to 500 registered users.

---

### Requirement 3: Appointment Scheduling by Students

**User Story:** As a Student, I want to request a counselling appointment by selecting a Counsellor, date, time, and describing my concern, so that I can get the help I need.

#### Acceptance Criteria

1. WHILE a user is authenticated with the `student` role, THE System SHALL present an appointment request form containing a Counsellor selection field listing only users with the `counsellor` role, a date-and-time picker, a Concern Type selector with the values Academic, Personal, Family, and Career, and a free-text concern description field.
2. WHEN a Student submits an appointment request with a valid Counsellor, a scheduled date-and-time at least 1 hour in the future, a selected Concern Type, and a concern description between 10 and 1000 characters, THE System SHALL create an Appointment record with status `pending` and display a confirmation message.
3. IF a Student submits an appointment request with a scheduled date-and-time in the past or within 1 hour of the current time, THEN THE System SHALL reject the submission and display a field-level validation error on the date-and-time field.
4. IF a Student submits an appointment request without selecting a Counsellor, THEN THE System SHALL reject the submission and display a field-level validation error on the Counsellor field.
5. IF a Student submits an appointment request with a concern description fewer than 10 characters or more than 1000 characters, THEN THE System SHALL reject the submission and display a field-level validation error on the concern description field.
6. IF a Student submits an appointment request without selecting a Concern Type, THEN THE System SHALL reject the submission and display a field-level validation error on the Concern Type field.
7. IF a Student submits an appointment request for a Counsellor on a calendar date on which the Student already has an existing Appointment with `pending` or `approved` status with that same Counsellor, THEN THE System SHALL reject the request without creating an Appointment record and display a duplicate-booking error message.
8. WHEN a Student cancels an Appointment with `pending` status, THE System SHALL update the Appointment status to `cancelled` and display a confirmation message.
9. IF a Student attempts to cancel an Appointment with `approved` status, THEN THE System SHALL reject the cancellation and display a message indicating that approved appointments cannot be cancelled by the Student.
10. WHILE an Appointment has `approved` or `completed` status, THE System SHALL prevent the Student from editing or deleting that Appointment.

---

### Requirement 4: Appointment Management by Counsellors

**User Story:** As a Counsellor, I want to review incoming appointment requests and approve, reject, or reschedule them, so that I can manage my schedule effectively.

#### Acceptance Criteria

1. WHEN a Counsellor accesses the appointment list, THE System SHALL display all Appointments assigned to that Counsellor, sorted by scheduled date ascending, with each entry showing the Student name, scheduled date and time, Concern Type, and current status.
2. WHEN a Counsellor approves an Appointment with `pending` status, THE System SHALL update the Appointment status to `approved` and display a confirmation message.
3. WHEN a Counsellor rejects an Appointment with `pending` status, THE System SHALL update the Appointment status to `cancelled` and display a confirmation message.
4. WHEN a Counsellor reschedules an Appointment with `pending` or `approved` status to a new date-and-time at least 1 hour in the future, THE System SHALL update the Appointment's scheduled date-and-time and retain the existing status, then display a confirmation message.
5. IF a Counsellor attempts to approve an Appointment that would result in two Appointments with `approved` status for the same Counsellor at the same date and time, THEN THE System SHALL reject the approval and display a scheduling conflict error message identifying the conflicting Appointment.
6. IF a Counsellor attempts to reschedule an Appointment to a date-and-time within 1 hour of the current time or in the past, THEN THE System SHALL reject the reschedule and display a field-level validation error on the date-and-time field.
7. WHILE an Appointment has `completed` or `cancelled` status, THE System SHALL prevent the Counsellor from changing the Appointment status and hide the approve, reject, and reschedule controls for that Appointment.

---

### Requirement 5: Session Record Management by Counsellors

**User Story:** As a Counsellor, I want to document session notes and outcomes after conducting a counselling session, so that there is a complete and confidential record of each student's counselling history.

#### Acceptance Criteria

1. WHEN a Counsellor opens an Appointment with `approved` status, THE System SHALL display a session notes form containing SOAP Notes fields (Subjective, Objective, Assessment, Plan), each accepting up to 5000 characters, and a general Remarks field accepting up to 5000 characters.
2. WHEN a Counsellor saves session notes where the Subjective field contains at least 1 non-whitespace character and the Assessment field contains at least 1 non-whitespace character, THE System SHALL persist the SOAP Notes and Remarks to the Session Record and update the Appointment status to `completed`.
3. IF a Counsellor attempts to save session notes with the Subjective field empty or containing only whitespace, THEN THE System SHALL reject the submission and display a field-level validation error on the Subjective field.
4. IF a Counsellor attempts to save session notes with the Assessment field empty or containing only whitespace, THEN THE System SHALL reject the submission and display a field-level validation error on the Assessment field.
5. WHILE a Session Record has been saved with `completed` status, THE System SHALL allow the Counsellor to view the Session Record but render the SOAP Notes fields as read-only, preventing any modification.
6. WHILE an Appointment has `approved` status, THE System SHALL allow the Counsellor to modify the SOAP Notes fields on the session notes form before saving.
7. THE System SHALL restrict access to Session Records so that only the assigned Counsellor, the associated Student, and Admin users can view a given Session Record, returning an HTTP 403 response to any other authenticated user who attempts to access it.

---

### Requirement 6: Student Profile and History

**User Story:** As a Student, I want to view and update my profile and review my counselling history, so that my information is accurate and I can track my past sessions.

#### Acceptance Criteria

1. WHEN a Student accesses the profile page, THE System SHALL display the Student's current name, email address, and registration date.
2. WHEN a Student submits a profile update with a name between 2 and 100 characters and a valid email address format not already used by another account, THE System SHALL persist the changes and display a success message.
3. IF a Student submits a profile update with a name fewer than 2 or more than 100 characters, or with a malformed email address, THEN THE System SHALL reject the submission and display a field-level validation error on the offending field.
4. IF a Student submits a profile update with an email address already registered to a different account, THEN THE System SHALL reject the submission and display a field-level validation error on the email field.
5. WHEN a Student accesses the counselling history page, THE System SHALL display the Student's Appointments in reverse chronological order, paginated at 20 records per page, showing the Counsellor name, scheduled date, Concern Type, and status for each entry. IF the Student has no Appointments, THE System SHALL display an empty-state message.
6. WHEN a Student selects a completed Appointment from the history list, THE System SHALL display the associated Session Record including SOAP Notes and Remarks.
7. WHEN a Student selects a non-completed Appointment from the history list, THE System SHALL display the Appointment details including Counsellor name, scheduled date, Concern Type, status, and concern description, without showing a Session Record.

---

### Requirement 7: Student Management by Admin

**User Story:** As an Admin, I want to create, view, edit, and deactivate student accounts, so that I can maintain accurate and up-to-date student records.

#### Acceptance Criteria

1. THE System SHALL provide the Admin with a paginated list of all Student accounts, displaying name, email, registration date, and account status, with 20 records per page.
2. WHEN an Admin searches the student list using a name or email keyword of at least 2 characters, THE System SHALL return all Student accounts where the name or email contains the keyword, case-insensitively.
3. IF an Admin submits a student search with a keyword fewer than 2 characters, THEN THE System SHALL prevent the search from executing and display a validation message indicating the minimum keyword length requirement.
4. WHEN an Admin creates a new Student account with a unique email in valid email format (max 255 characters), a name between 2 and 100 characters, and a temporary password of at least 8 characters, THE System SHALL persist the account with the `student` role and display a success message.
5. IF an Admin attempts to create a Student account with an email already registered in the system, THEN THE System SHALL reject the submission and display a field-level validation error on the email field.
6. WHEN an Admin updates a Student's name to a value between 2 and 100 characters or email to a valid email format not already used by another account, THE System SHALL persist the changes and display a success message.
7. IF an Admin attempts to update a Student's email to one already registered to a different account, THEN THE System SHALL reject the submission and display a field-level validation error on the email field.
8. WHEN an Admin deletes a Student account, THE System SHALL soft-delete the account and retain all associated Appointment and Session Record data for reporting purposes.
9. IF an Admin attempts to delete a Student account that has Appointments with `pending` or `approved` status, THEN THE System SHALL display a confirmation warning listing the affected Appointments; IF the Admin confirms, THE System SHALL proceed with the soft-deletion; IF the Admin cancels, THE System SHALL abort the deletion and return to the student list.

---

### Requirement 8: Counsellor Management by Admin

**User Story:** As an Admin, I want to create and manage counsellor accounts and their availability schedules, so that students can book appointments with available counsellors.

#### Acceptance Criteria

1. THE System SHALL provide the Admin with a paginated list of all Counsellor accounts, displaying name, email, and the count of Appointments assigned to each Counsellor, with 20 records per page.
2. WHEN an Admin creates a new Counsellor account with a unique email in valid email format, a name between 2 and 100 characters, and a temporary password of at least 8 characters, THE System SHALL persist the account with the `counsellor` role and display a success message.
3. IF an Admin attempts to create a Counsellor account with an email already registered in the system, THEN THE System SHALL reject the submission and display a field-level validation error on the email field.
4. WHEN an Admin updates a Counsellor's name to a value between 2 and 100 characters or email to a valid email format not already used by another account, THE System SHALL persist the changes and display a success message.
5. IF an Admin attempts to update a Counsellor's email to one already registered to a different account, THEN THE System SHALL reject the submission and display a field-level validation error on the email field.
6. WHEN an Admin defines an Availability Slot for a Counsellor by specifying a day of the week, a start time, and an end time where the end time is after the start time, THE System SHALL persist the Availability Slot and make it selectable by Students when booking appointments.
7. IF an Admin attempts to define an Availability Slot where the end time is equal to or before the start time, THEN THE System SHALL reject the submission and display a field-level validation error on the end time field.
8. IF an Admin attempts to define an Availability Slot that overlaps with an existing Availability Slot for the same Counsellor on the same day of the week, THEN THE System SHALL reject the submission and display an error message identifying the conflicting slot.
9. WHEN an Admin removes an Availability Slot for a Counsellor, THE System SHALL delete the slot and prevent new Appointments from being booked in that slot, while retaining existing Appointments already scheduled in that slot.

---

### Requirement 9: Reporting for Admin

**User Story:** As an Admin, I want to view reports on counselling activity, so that I can monitor trends, identify common concerns, and make informed decisions.

#### Acceptance Criteria

1. WHEN an Admin accesses the Reports page, THE System SHALL display a monthly summary table showing the count of Appointments grouped by status (Pending, Approved, Completed, Cancelled) for each month in the selected year, defaulting to the current calendar year on first load.
2. WHEN an Admin views the Concern Type report, THE System SHALL display a ranked list of Concern Types by frequency of occurrence across all Appointments in the selected date range.
3. WHEN an Admin applies a date range filter on any report by specifying a start date and an end date where start date is less than or equal to end date, THE System SHALL recalculate and display report data scoped to Appointments with a scheduled date within the specified range inclusive.
4. IF an Admin applies a date range filter where the start date is after the end date, THEN THE System SHALL reject the filter and display a validation error indicating the start date must be on or before the end date.
5. THE System SHALL render report data as both a visual chart and a data table on the same page.
6. WHEN an Admin clicks the Export PDF button on a report page, THE System SHALL generate and download a PDF file containing the currently displayed report data, including the chart and table, within 5 seconds.
7. IF the PDF export fails, THE System SHALL display an error message indicating the export failed and prompt the Admin to try again.
8. WHEN the selected date range contains Appointments but one or more statuses have a zero count, THE System SHALL display the report with zero values for those statuses in the chart and table.
9. IF no Appointments exist within the selected date range, THEN THE System SHALL display an empty-state message indicating no data is available for the selected period.

---

### Requirement 10: Announcements

**User Story:** As an Admin, I want to publish announcements visible to all users, so that I can communicate important information about counselling services.

#### Acceptance Criteria

1. WHEN an Admin creates an announcement with a title between 5 and 150 characters and body text between 10 and 2000 characters, THE System SHALL persist the announcement with active status and display it on the Dashboards of all authenticated users.
2. IF an Admin submits an announcement with a title fewer than 5 characters or more than 150 characters, THEN THE System SHALL reject the submission and display a field-level validation error on the title field.
3. IF an Admin submits an announcement with body text fewer than 10 characters or more than 2000 characters, THEN THE System SHALL reject the submission and display a field-level validation error on the body text field.
4. WHEN an Admin deactivates an announcement, THE System SHALL hide the announcement from all user Dashboards within 3 seconds of the deactivation action completing.
5. WHILE active announcements exist, THE System SHALL display up to 10 active announcements on user Dashboards in reverse chronological order, showing the most recent active announcement first.
6. WHEN no active announcements exist, THE System SHALL display an empty-state message on the announcements section of user Dashboards indicating there are no current announcements.
