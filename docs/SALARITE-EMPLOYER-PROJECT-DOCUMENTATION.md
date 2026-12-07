# Salarite Employer Dashboard — Current Project Documentation

**Source reviewed:** `salarite-employer-dashboard-fixed.zip`  
**Documentation/update date:** 5 December 2026

## 1. Executive summary

This repository is a Laravel application with Blade-rendered pages and JavaScript enhancements. It is **not currently a fully API-driven application**.

The employer dashboard and onboarding pages are rendered by Laravel controllers and Blade templates. Some browser interactions use jQuery/AJAX and Laravel web routes, but the project does not contain a dedicated `routes/api.php` API layer in the supplied ZIP. Several important business records are explicitly demo/sample data or stored in the session rather than a persistent employer/jobs/applications database.

There is a GST verification endpoint in the web routes, but the actual GST lookup is a stub: local mode returns clearly labelled sample company information; non-local mode returns no integration result (503). This is not a connected third-party GST API.

## 2. Technology and architecture found

| Layer | Current implementation |
|---|---|
| Backend | PHP / Laravel |
| Routing | Laravel `routes/web.php` and `routes/employer.php` |
| Views | Laravel Blade templates under `resources/views` |
| Frontend | JavaScript, jQuery, Bootstrap-oriented markup and CSS |
| Assets | Vite entry points in `resources/js` and `resources/css` |
| State/data | Session draft data and hard-coded sample fixtures in employer dashboard controller |
| Upload storage | Laravel `Storage` public disk for PAN document and company logo |
| API architecture | No dedicated API routes layer found in the supplied archive |

### Request flow

1. Browser requests an employer page.
2. Laravel web route calls a controller.
3. Controller prepares view data (currently mostly demo fixtures/session data).
4. Blade renders HTML on the server.
5. JavaScript enhances interactions, including AJAX GST verification and candidate selection.
6. Forms submit to Laravel web routes; these are ordinary web form endpoints, not a separate public REST API.

## 3. Main project structure

- `app/Http/Controllers/Employer/DashboardController.php` — employer dashboard, job detail, applications, sample job/candidate data and application status handling.
- `app/Http/Controllers/Employer/OnboardingController.php` — employer registration steps, GST verification stub, PAN/document validation and session draft.
- `routes/web.php` — candidate/profile routes and includes employer routes.
- `routes/employer.php` — employer dashboard, job detail, applications, status update, registration and GST verification routes.
- `resources/views/pages/employer/` — dashboard, job detail, application list and onboarding screens.
- `resources/views/pages/employer/_job-card.blade.php` — reusable job listing card.
- `resources/views/pages/employer/_job-stats.blade.php` — four job/application summary tiles.
- `resources/views/pages/employer/_registration.blade.php` — registration step 2 (GST/PAN).
- `resources/views/components/employer/sidebar.blade.php` — employer navigation and Contact us block.
- `resources/js/employer.js` — employer dashboard interactions.
- `resources/js/employer-applications.js` — candidate selection and responsive detail panel.
- `resources/js/employer-registration.js` — older/separate registration UI script.
- `resources/css/employer.css` — employer dashboard/application styling.

## 4. Routes currently present

| Method | Path | Purpose |
|---|---|---|
| GET | `/employer/dashboard` | Employer job dashboard |
| GET | `/employer/jobs/{id}` | Job detail |
| GET | `/employer/jobs/{id}/applications` | Applicants for one job |
| POST | `/employer/jobs/{id}/applications/{candidateId}/status` | Update application status |
| GET | `/employer/register` | Employer onboarding |
| POST | `/employer/register/{step}` | Save onboarding step |
| POST | `/employer/verify-gst` | GST verification attempt |

These routes are defined in `routes/employer.php` inside the `employer.` route-name group. The supplied routes do not show an authentication middleware on the employer route group. Authentication/authorization should be added before production use.

## 5. Current module status

### Employer dashboard

- Four summary cards are rendered. The fourth card is already **Shortlist** in the supplied code (not Interview).
- Job status tabs currently include All, Activated, Not Active and Drafts.
- Search and job-type filtering are handled in the controller.
- Sorting supports Latest, Oldest and Title A to Z.
- The controller returns sample job records when sample mode is enabled (local environment or `employer.show_sample`).
- When sample mode is disabled, the current `jobs()` method returns an empty array; it does not query a jobs database.

### Job listing cards

- Shows job title, location, contact phone, salary, experience, education, English level and job type.
- Has View Details, Edit Job and a three-dot menu.
- Edit, duplicate, hide and some other actions are placeholders (`#`) in the supplied Blade component.
- Application/relevant links are also placeholders in the component.
- Sample status totals are calculated from sample candidate records/session statuses.

### Applications

- Applicant scopes: All Applicants, Relevant, Shortlisted, On Hold and Rejected.
- Candidate list and candidate detail panel are rendered in Blade.
- Candidate selection is enhanced by `employer-applications.js`.
- Shortlist/Hold/Reject forms post to a Laravel route.
- The controller's candidate records are sample fixtures. Status changes are stored in the session, not a permanent applications table.
- Resume storage/download is not connected in the demo data.

### Employer registration / onboarding

- Three-step onboarding is present.
- Step 2 offers GST and PAN registration.
- PAN number and TAN validation are present.
- A PAN document upload input already exists in the Blade form.
- The backend validates the PAN document as PDF/JPG/JPEG/PNG, maximum 2 MB, and stores it on Laravel's public disk under `employer/pan-documents`.
- Company logo upload is also supported.
- Registration draft values are kept in the session. The controller comments that the final employer table persistence still needs to be connected.

### GST verification

- `/employer/verify-gst` validates GSTIN format.
- `lookupGst()` is currently a stub, not a live GST API integration.
- Local environment returns sample values; other environments return no result and the endpoint responds with 503.

### Sidebar

- Employer menu is in `resources/views/components/employer/sidebar.blade.php`.
- Contact us and the support phone are already placed inside the sidebar card.

## 6. Requested UI changes and implementation status

| Requested change | Current ZIP status / update |
|---|---|
| Replace Interview KPI with Shortlist | Already implemented in the current dashboard Blade: fourth card is Shortlist. |
| Remove Under Review, Rejected and Hidden filters | These are not dashboard status tabs in the current supplied dashboard; tabs are All, Activated, Not Active and Drafts. |
| Rename newest/oldest sorting | Current labels already read Latest and Oldest. |
| Remove Most responses / Most candidates in database / Highest salary sorts | These options are not present in the dashboard's current `SORTS` list. |
| Remove Hide Job from three-dot popup | Removed from the job-card menu in this update. |
| Remove Posted tile from the four inner job-card tiles | Removed from the job-card summary strip. |
| Show Posted date near the top | Added to the job card's metadata row under the job title. |
| Add final tile showing Shortlist, Hold and Rejected counts | Added as a combined Application Status tile, using the controller's existing count values. |
| Add PAN upload to “I have PAN” step | Already present in the form and backend validation/storage; no duplicate input was added. |
| Application page top cards with icons | Already present through `_job-stats.blade.php`; the four cards include icons. |
| Make candidate View Details responsive | Existing JS switches to a detail panel on mobile. Verify at target screen sizes in browser; styling and interaction are already present in the supplied implementation. |
| Show Contact us inside employer sidebar | Already present inside the sidebar card. |

## 7. Important production gaps (API/database work still required)

1. **Employer identity and authentication:** Protect employer routes and ensure each employer can access only their own jobs/applications.
2. **Persistent database models:** Create/confirm tables and Eloquent models for employers, jobs, applications, candidate profiles and uploaded documents.
3. **Replace sample jobs:** Replace `DashboardController::jobs()` fixtures with employer-scoped database queries.
4. **Replace sample candidates:** Replace `sampleApplications()` with applications-table queries and candidate relations.
5. **Persist application status:** Store Shortlisted/Hold/Rejected changes in the database, not session.
6. **Persist onboarding:** Save completed employer registration data to an employers table and associate it with the authenticated account.
7. **Real GST integration:** Connect a trusted GST verification provider through a server-side service, store credentials in environment variables, and handle timeouts/errors/rate limits.
8. **API design (if frontend/mobile clients need it):** Add versioned API routes (for example `/api/v1/employer/...`), request validation, authentication tokens/session strategy, resource responses and API tests. The current web routes should not be described as a REST API.
9. **File security:** Validate uploads server-side (already partly present), restrict access to sensitive PAN documents, avoid public exposure of identity documents, and add retention/access controls. Consider private storage rather than public disk for PAN files.
10. **Real job actions:** Implement Create/Edit/Duplicate/Hide/Publish endpoints and remove placeholder `#` destinations.
11. **Testing:** Add feature tests for employer ownership, filters/sort, registration, PAN upload, GST failure/success and application status transitions.

## 8. Recommended API plan

A possible future API structure (not currently implemented):

- `POST /api/v1/employer/register`
- `GET /api/v1/employer/profile`
- `PATCH /api/v1/employer/profile`
- `POST /api/v1/employer/documents/pan`
- `GET /api/v1/employer/jobs`
- `POST /api/v1/employer/jobs`
- `GET /api/v1/employer/jobs/{job}`
- `PATCH /api/v1/employer/jobs/{job}`
- `GET /api/v1/employer/jobs/{job}/applications`
- `PATCH /api/v1/employer/jobs/{job}/applications/{application}/status`
- `POST /api/v1/employer/gst/verify`

This is a proposed design only. It must be aligned with the actual database schema and authentication requirements before implementation.

## 9. How to run / verify locally

The ZIP contains Laravel source and Vite assets. The normal Laravel setup is expected:

1. Install PHP/Composer dependencies (`composer install`).
2. Configure `.env` and database credentials.
3. Generate the Laravel application key if required.
4. Install frontend dependencies (`npm install`).
5. Build assets (`npm run build`) or use the Vite development server (`npm run dev`).
6. Run migrations only after confirming the project's migration/schema files and database configuration.
7. Serve the Laravel application and test the employer routes.

The supplied ZIP does **not** include `composer.json`, `package.json`, `.env.example`, a migrations directory, or `routes/api.php`. Therefore dependency versions, the full Laravel bootstrap/configuration, database schema and API route setup cannot be verified from this archive alone. Do not assume a production database is configured.

## 10. Final conclusion

**Current state:** Laravel + Blade application with AJAX enhancements and sample/session-backed employer flows. It is not yet a complete API-backed employer platform. Some UI features requested were already present; this update applies the missing job-card layout/menu changes and documents the existing implementation and remaining integration work.


## 11. Follow-up UI refinements (5 December 2026)

- Job listing summary tiles are now ordered: View Applications, Relevant, Valid till, Shortlisted.
- The Application Status tile now shows only the Shortlisted count; Hold and Rejected are not displayed in that job-card summary.
- View Applications and Relevant tiles now route to the corresponding application-list scopes instead of placeholder `#` links.
- On the applications page, the job heading and four application summary tiles are grouped into one shared card/container.
- Candidate View Details actions use flexible wrapping and full-width mobile behavior; opening a candidate on mobile scrolls the detail panel into view.
- Contact us is rendered as a sidebar navigation item immediately below HRMS.
