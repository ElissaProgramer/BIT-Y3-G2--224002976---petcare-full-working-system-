# PetCare integration test plan

Run against a disposable database with Apache rewrite enabled. Use separate active owner, staff, and admin accounts and at least two owners for authorization cases. The partial checks already run are listed below; record further observations in **Actual result** after completing each scenario.

## Checks executed during preparation

- PHP syntax lint: **PASS**, all 42 PHP files passed using the installed XAMPP PHP 8.0.30 CLI.
- HTTP smoke check: public home and login returned **200**.
- Availability endpoint: future date returned **200 JSON** and successfully queried the configured MySQL database.
- Admin search without a session returned **403**.
- Direct HTTP request for `/storage/logs/application.log` returned **403**.
- With an invalid database host in a local CLI run, the connection layer returned only its generic failure message and wrote a timestamped diagnostic with file and line to the private application log. The generated test log was removed afterward.

These narrow checks do not complete the manual scenarios below; the cases remain NOT TESTED until each full set of steps has been run.

| ID | Feature | Description / Preconditions | Steps | Expected result | Actual result | Status |
|---|---|---|---|---|---|---|
| TC-01 | Owner registration | Database available; no account for test email | Open login, choose Create owner, submit valid name/phone/email | Owner and user rows are created; generated temporary password is shown once; user can sign in | Not executed | NOT TESTED |
| TC-02 | Owner login | Active owner account exists | Submit correct owner email and password | Owner dashboard opens; session ID is regenerated | Not executed | NOT TESTED |
| TC-03 | Invalid login | Login page available | Submit wrong password for a known account | Login is rejected with a generic message; no session is established | Not executed | NOT TESTED |
| TC-04 | Authentication and logout | Signed in as owner, staff, and admin in separate runs | Open a role protected page; submit dashboard logout form | Protected page requires sign-in when anonymous; logout clears session and returns to public page | Not executed | NOT TESTED |
| TC-05 | Add pet | Signed in as owner with owner profile | Submit valid pet name, species, breed, and past/current DOB | Pet appears in owner's pet list and is associated with that owner | Not executed | NOT TESTED |
| TC-06 | View pet records | Owner has at least one pet | Open owner pets page and pet edit form | Only that owner's pets appear; selected pet details populate correctly | Not executed | NOT TESTED |
| TC-07 | Edit pet | Owner has a pet | Change its name/breed and submit valid form | Changes persist and are visible on list/dashboard | Not executed | NOT TESTED |
| TC-08 | Delete pet | Owner has a pet without restricting appointments | Submit delete with valid CSRF token | Owned pet is removed; pet owned by another user cannot be removed | Not executed | NOT TESTED |
| TC-09 | Book appointment | Owner has an owned pet; date is in future and available | Choose pet, service, date, optional notes; submit booking | One pending appointment is created and appears in owner's appointments | Not executed | NOT TESTED |
| TC-10 | Cancel appointment | Owner has a pending or confirmed appointment | Submit cancellation for the appointment | Appointment becomes cancelled; completed/cancelled records cannot be cancelled again | Not executed | NOT TESTED |
| TC-11 | Admin appointment confirmation/completion | Signed in as admin; pending appointment exists | Confirm it, then complete the confirmed appointment | Status transitions pending → confirmed → completed; actions appear in activity log | Not executed | NOT TESTED |
| TC-12 | CSRF validation | Valid session; capture a form POST | Submit a state-changing request with missing or altered `csrf_token` | Request returns 403 and performs no database mutation | Not executed | NOT TESTED |
| TC-13 | Ownership/authorization | Two owners and an owner plus admin/staff accounts exist | As owner A, submit pet/appointment IDs belonging to owner B; then request admin page as owner | Cross-owner writes are rejected; non-admin is denied admin page/search | Admin search request without session returned 403; ownership cases not run | NOT TESTED |
| TC-14 | Admin live search | Signed in as admin; users, pets, and appointments exist | Search each supported type; try empty query and overlong query | Fetch results match the selected type; empty query returns empty list; invalid query is rejected cleanly | Unauthenticated search returned 403; authorized Fetch searches not run | NOT TESTED |
| TC-15 | Appointment availability | Database available | Request future unbooked date, booked date, past date, malformed date | Valid dates return availability JSON; past/malformed input returns 422; DB failure returns generic 500 JSON | Future date returned 200 JSON with `available: true`; past date returned 422; booked/malformed cases not run | NOT TESTED |
| TC-16 | Database connectivity/error handling | First use valid config, then temporarily use invalid DB credentials in local environment | Load a page that queries DB in each condition; inspect response and private log | Valid connection works; failure gives generic error page, logs timestamp/message/location, and reveals no DSN/password to the browser | Valid DB query succeeded via availability API; invalid host CLI check logged details and returned generic connection error; browser failure response not run | NOT TESTED |
| TC-17 | Staff appointment transitions | Signed in as staff; pending appointment exists | Confirm, complete, and cancel eligible appointments; try illegal transition | Allowed transitions persist; illegal/repeated transition reports failure; each successful update is audited | Not executed | NOT TESTED |
| TC-18 | Admin user management | Signed in as admin; another active account exists | Deactivate and reactivate account; attempt self-deactivation and last-admin deactivation | Other account changes persist; self and last active admin protections hold; changes are logged | Not executed | NOT TESTED |
| TC-19 | Audit log access and protection | At least one successful staff/admin action logged | Open `/admin-activity.php` as admin then owner; request `/storage/logs/activity.log` over HTTP | Admin sees newest entries; other roles are denied; log URL returns forbidden/not found and log content is not exposed | Direct log URL returned 403; role view behavior not tested | NOT TESTED |
| TC-20 | Navigation and static assets | Apache/MySQL configured; active sessions available | Visit public pages and role pages via navigation; inspect CSS and JavaScript network requests | Routes render under configured base URL; role navigation and static assets load without 404 | Home and login returned 200; full navigation/assets not tested | NOT TESTED |
| TC-21 | Account provisioning authorization | Signed out browser and signed in admin available | As guest, request `login.php?form=register` and POST staff/admin creation; repeat while signed in as admin | Guests cannot create staff/admin accounts; active admin can create one and the event is recorded | Not executed | NOT TESTED |
