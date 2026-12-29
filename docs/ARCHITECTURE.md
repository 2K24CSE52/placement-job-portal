# Placement Job & Application Tracker Portal

## Technical Design Document (TDD / RFC)

**Project:** Placement Job & Application Tracker Portal  
**Repository:** `2K24CSE52/placement-job-portal`  
**Version:** 1.0  
**Sprint:** Week 1 – Project Setup & Database Planning  
**Database:** MySQL 8.4  
**Backend:** Laravel 13  
**Frontend:** Vue 3 + Inertia.js + Tailwind CSS  
**Status:** Proposed Technical Design

---

# 1. Executive Summary

The Placement Job & Application Tracker Portal is a web-based platform that connects candidates with employers and allows employers to publish job opportunities, manage applications, and track recruitment progress.

The platform provides three primary personas:

- Candidate: Creates a professional profile, searches for jobs, and manages applications.
- Employer: Manages company information, publishes job opportunities, and reviews candidate applications.
- Admin: Oversees platform operations, users, companies, opportunities, and activity.

The system will use Laravel for backend business logic, MySQL for persistent data storage, Vue 3 for interactive interfaces, and Inertia.js for server-driven page rendering.

The design prioritizes database normalization, role-based access control, data integrity, application tracking, and security.

# 2. Business Modules and User Stories

The following 12 modules represent the proposed business scope of the portal.

| #   | Module                       | Persona             | User Story                                                                              | Priority  |
| --- | ---------------------------- | ------------------- | --------------------------------------------------------------------------------------- | --------- |
| 1   | Authentication & Accounts    | All                 | Users can register, log in, log out, and securely manage accounts.                      | Mandatory |
| 2   | Candidate Profile Management | Candidate           | Candidates can create and update professional profiles.                                 | Mandatory |
| 3   | Company Management           | Employer, Admin     | Employers can manage company information and administrators can review companies.       | Mandatory |
| 4   | Job Opportunity Management   | Employer, Admin     | Employers can create, edit, publish, close, and manage opportunities.                   | Mandatory |
| 5   | Skills Management            | Candidate, Employer | Candidates can add skills and employers can associate skills with jobs.                 | Mandatory |
| 6   | Job Discovery & Filtering    | Candidate           | Candidates can browse and filter available opportunities.                               | Mandatory |
| 7   | Job Search                   | Candidate           | Candidates can search opportunities by title, location, type, and skills.               | Mandatory |
| 8   | Job Bookmarking              | Candidate           | Candidates can save opportunities for future reference.                                 | Stretch   |
| 9   | Application Management       | Candidate, Employer | Candidates can apply and employers can review applications.                             | Mandatory |
| 10  | Application Status Tracking  | Candidate, Employer | Candidates can track application progress and employers can update statuses.            | Mandatory |
| 11  | Notifications                | All                 | Users can receive notifications about important platform events.                        | Mandatory |
| 12  | Administration & Audit       | Admin               | Administrators can monitor activity, manage platform records, and review system events. | Mandatory |

## 2.1 Stretch Features

The following features are planned after the core portal is functional:

- Saved job alerts and email notifications.
- Advanced candidate filtering.
- Resume file uploads and document previews.
- Employer analytics dashboards.
- Application export functionality.
- Advanced reporting and recruitment statistics.
- Automated matching between candidates and opportunities.

Stretch features will not delay the core six-week implementation.

# 3. Functional Requirements

## 3.1 Candidate Requirements

Candidates must be able to:

1. Register and authenticate.
2. Create and update their profiles.
3. Add skills and professional experience.
4. Browse published job opportunities.
5. Search and filter jobs.
6. Bookmark opportunities (stretch).
7. Apply to opportunities.
8. Track application status.
9. View notifications.
10. View their application history.

## 3.2 Employer Requirements

Employers must be able to:

1. Register an employer account.
2. Create and manage company information.
3. Create and update job opportunities.
4. Publish and close opportunities.
5. View applications for their own opportunities.
6. Review candidate profiles.
7. Update application statuses.
8. Receive notifications about application activity.

## 3.3 Administrator Requirements

Administrators must be able to:

1. View and manage user accounts.
2. Review company records.
3. Monitor job opportunities.
4. Moderate inappropriate content.
5. Monitor application activity.
6. Review audit logs.
7. Manage platform-level operations.

# 4. Database Design – Third Normal Form (3NF)

The database uses relational tables with explicit primary keys, foreign keys, unique constraints, and indexes.

The core design includes all required entities:

1. users
2. candidate_profiles
3. companies
4. opportunities
5. skills
6. opportunity_skill
7. candidate_skill
8. applications
9. application_status_histories
10. notifications
11. activity_logs

An additional `bookmarks` table supports the optional saved-jobs feature.

## 4.1 Table Definitions

### A. users

Stores authentication and account information for all personas.

| Column            | Type            | Constraint         |
| ----------------- | --------------- | ------------------ |
| id                | BIGINT UNSIGNED | PK, Auto Increment |
| name              | VARCHAR(150)    | NOT NULL           |
| email             | VARCHAR(255)    | UNIQUE, NOT NULL   |
| password          | VARCHAR(255)    | NOT NULL           |
| role              | VARCHAR(20)     | NOT NULL           |
| email_verified_at | TIMESTAMP       | NULL               |
| remember_token    | VARCHAR(100)    | NULL               |
| created_at        | TIMESTAMP       | NULL               |
| updated_at        | TIMESTAMP       | NULL               |

Allowed roles: `candidate`, `employer`, `admin`.

The application will validate role values and prevent unauthorized role assignment.

### B. candidate_profiles

Stores candidate-specific professional information.

| Column           | Type            | Constraint |
| ---------------- | --------------- | ---------- |
| id               | BIGINT UNSIGNED | PK         |
| user_id          | BIGINT UNSIGNED | FK, UNIQUE |
| headline         | VARCHAR(255)    | NULL       |
| bio              | TEXT            | NULL       |
| phone            | VARCHAR(30)     | NULL       |
| location         | VARCHAR(150)    | NULL       |
| experience_years | DECIMAL(4,1)    | DEFAULT 0  |
| resume_path      | VARCHAR(255)    | NULL       |
| created_at       | TIMESTAMP       | NULL       |
| updated_at       | TIMESTAMP       | NULL       |

Relationship: One user has one candidate profile.

### C. companies

Stores employer organization information.

| Column      | Type            | Constraint    |
| ----------- | --------------- | ------------- |
| id          | BIGINT UNSIGNED | PK            |
| name        | VARCHAR(200)    | NOT NULL      |
| slug        | VARCHAR(220)    | UNIQUE        |
| description | TEXT            | NULL          |
| website     | VARCHAR(255)    | NULL          |
| industry    | VARCHAR(120)    | NULL          |
| location    | VARCHAR(150)    | NULL          |
| created_by  | BIGINT UNSIGNED | FK → users.id |
| created_at  | TIMESTAMP       | NULL          |
| updated_at  | TIMESTAMP       | NULL          |

Relationship: One company can publish multiple opportunities.

### D. opportunities

Stores job opportunity information.

| Column          | Type            | Constraint |
| --------------- | --------------- | ---------- |
| id              | BIGINT UNSIGNED | PK         |
| company_id      | BIGINT UNSIGNED | FK         |
| title           | VARCHAR(200)    | NOT NULL   |
| slug            | VARCHAR(220)    | UNIQUE     |
| description     | LONGTEXT        | NOT NULL   |
| requirements    | TEXT            | NULL       |
| location        | VARCHAR(150)    | NULL       |
| employment_type | VARCHAR(30)     | NOT NULL   |
| workplace_type  | VARCHAR(20)     | NOT NULL   |
| salary_min      | DECIMAL(12,2)   | NULL       |
| salary_max      | DECIMAL(12,2)   | NULL       |
| status          | VARCHAR(20)     | NOT NULL   |
| published_at    | TIMESTAMP       | NULL       |
| expires_at      | TIMESTAMP       | NULL       |
| created_at      | TIMESTAMP       | NULL       |
| updated_at      | TIMESTAMP       | NULL       |

Employment types: `full_time`, `part_time`, `contract`, `internship`.

Workplace types: `onsite`, `remote`, `hybrid`.

Opportunity statuses: `draft`, `published`, `closed`.

### E. skills

Stores reusable skill records.

| Column     | Type            | Constraint |
| ---------- | --------------- | ---------- |
| id         | BIGINT UNSIGNED | PK         |
| name       | VARCHAR(100)    | UNIQUE     |
| slug       | VARCHAR(120)    | UNIQUE     |
| created_at | TIMESTAMP       | NULL       |
| updated_at | TIMESTAMP       | NULL       |

### F. opportunity_skill

Many-to-many relationship between opportunities and required skills.

| Column         | Type            | Constraint |
| -------------- | --------------- | ---------- |
| opportunity_id | BIGINT UNSIGNED | PK, FK     |
| skill_id       | BIGINT UNSIGNED | PK, FK     |

Composite primary key: `(opportunity_id, skill_id)`.

### G. candidate_skill

Many-to-many relationship between candidate profiles and skills.

| Column               | Type            | Constraint |
| -------------------- | --------------- | ---------- |
| candidate_profile_id | BIGINT UNSIGNED | PK, FK     |
| skill_id             | BIGINT UNSIGNED | PK, FK     |
| proficiency_level    | VARCHAR(30)     | NULL       |

Composite primary key: `(candidate_profile_id, skill_id)`.

### H. applications

Stores candidate applications for opportunities.

| Column         | Type            | Constraint    |
| -------------- | --------------- | ------------- |
| id             | BIGINT UNSIGNED | PK            |
| opportunity_id | BIGINT UNSIGNED | FK            |
| candidate_id   | BIGINT UNSIGNED | FK → users.id |
| cover_letter   | TEXT            | NULL          |
| status         | VARCHAR(30)     | NOT NULL      |
| applied_at     | TIMESTAMP       | NOT NULL      |
| created_at     | TIMESTAMP       | NULL          |
| updated_at     | TIMESTAMP       | NULL          |

Allowed statuses:

- submitted
- under_review
- shortlisted
- interview
- rejected
- accepted
- withdrawn

**Critical database constraint:**

`UNIQUE (opportunity_id, candidate_id)`

This prevents a candidate from submitting duplicate applications for the same opportunity, even if two requests arrive simultaneously.

### I. application_status_histories

An append-only table that records every application status transition.

| Column         | Type            | Constraint                     |
| -------------- | --------------- | ------------------------------ |
| id             | BIGINT UNSIGNED | PK                             |
| application_id | BIGINT UNSIGNED | FK                             |
| from_status    | VARCHAR(30)     | NULL for initial state         |
| to_status      | VARCHAR(30)     | NOT NULL                       |
| changed_by     | BIGINT UNSIGNED | FK → users.id, NULL for system |
| note           | TEXT            | NULL                           |
| created_at     | TIMESTAMP       | NOT NULL                       |

Every status change creates a new record.

The original history records must never be updated or deleted through application functionality.

A transaction will update `applications.status` and insert the corresponding history row together.

### J. notifications

Stores user notifications.

| Column     | Type            | Constraint |
| ---------- | --------------- | ---------- |
| id         | CHAR(36)        | PK         |
| user_id    | BIGINT UNSIGNED | FK         |
| type       | VARCHAR(255)    | NOT NULL   |
| data       | JSON            | NOT NULL   |
| read_at    | TIMESTAMP       | NULL       |
| created_at | TIMESTAMP       | NULL       |
| updated_at | TIMESTAMP       | NULL       |

Notifications will be created for application submissions, status changes, and relevant employer activity.

### K. activity_logs

Records important platform activities for audit purposes.

| Column       | Type            | Constraint |
| ------------ | --------------- | ---------- |
| id           | BIGINT UNSIGNED | PK         |
| user_id      | BIGINT UNSIGNED | FK, NULL   |
| action       | VARCHAR(100)    | NOT NULL   |
| subject_type | VARCHAR(100)    | NULL       |
| subject_id   | BIGINT UNSIGNED | NULL       |
| metadata     | JSON            | NULL       |
| ip_address   | VARCHAR(45)     | NULL       |
| created_at   | TIMESTAMP       | NOT NULL   |

Activity logs should be append-only through normal application operations.

### L. bookmarks (Stretch)

Stores candidate-saved opportunities.

| Column         | Type            | Constraint    |
| -------------- | --------------- | ------------- |
| id             | BIGINT UNSIGNED | PK            |
| candidate_id   | BIGINT UNSIGNED | FK → users.id |
| opportunity_id | BIGINT UNSIGNED | FK            |
| created_at     | TIMESTAMP       | NULL          |

Unique constraint: `(candidate_id, opportunity_id)`.

# 5. Entity Relationship Diagram (ERD)

The following Mermaid ER diagram represents the core relational model.

```mermaid
erDiagram
    USERS ||--o| CANDIDATE_PROFILES : owns
    USERS ||--o{ COMPANIES : creates
    COMPANIES ||--o{ OPPORTUNITIES : publishes

    USERS ||--o{ APPLICATIONS : submits
    OPPORTUNITIES ||--o{ APPLICATIONS : receives

    OPPORTUNITIES ||--o{ OPPORTUNITY_SKILL : requires
    SKILLS ||--o{ OPPORTUNITY_SKILL : included

    CANDIDATE_PROFILES ||--o{ CANDIDATE_SKILL : has
    SKILLS ||--o{ CANDIDATE_SKILL : assigned

    APPLICATIONS ||--o{ APPLICATION_STATUS_HISTORIES : records
    USERS ||--o{ APPLICATION_STATUS_HISTORIES : changes

    USERS ||--o{ NOTIFICATIONS : receives
    USERS ||--o{ ACTIVITY_LOGS : performs

    USERS ||--o{ BOOKMARKS : saves
    OPPORTUNITIES ||--o{ BOOKMARKS : bookmarked
```

# 6. Relationships and Normalization

The design follows Third Normal Form (3NF).

### First Normal Form (1NF)

- Every column stores a single atomic value.
- Repeating groups are eliminated.
- Skills are stored separately instead of comma-separated strings.

### Second Normal Form (2NF)

- Every non-key attribute depends on the complete primary key.
- Junction tables use composite primary keys.
- Candidate and opportunity skill relationships are stored independently.

### Third Normal Form (3NF)

- Non-key attributes depend only on their table's primary key.
- Company information is not duplicated in opportunities.
- Candidate information is separated from authentication records.
- Skill names are maintained in one central table.

### Referential Integrity

- Foreign keys protect relationships.
- Unique constraints prevent duplicate records.
- Appropriate cascading rules will be configured.
- Applications and audit history will use restrictive deletion policies to preserve records.

# 7. Indexing Strategy

Indexes are designed around expected application queries.

| Table                        | Index                                       | Purpose                          |
| ---------------------------- | ------------------------------------------- | -------------------------------- |
| users                        | UNIQUE(email)                               | Authentication                   |
| candidate_profiles           | UNIQUE(user_id)                             | Profile lookup                   |
| candidate_profiles           | INDEX(location, experience_years)           | Candidate filtering              |
| companies                    | UNIQUE(slug)                                | Company lookup                   |
| opportunities                | INDEX(status, published_at)                 | Published job discovery          |
| opportunities                | INDEX(company_id, status)                   | Employer dashboard               |
| opportunities                | INDEX(location, employment_type, status)    | Job filtering                    |
| opportunities                | INDEX(workplace_type, status, published_at) | Remote/hybrid filtering          |
| opportunity_skill            | PRIMARY(opportunity_id, skill_id)           | Required skill lookup            |
| opportunity_skill            | INDEX(skill_id, opportunity_id)             | Skill-based job search           |
| candidate_skill              | PRIMARY(candidate_profile_id, skill_id)     | Candidate skill lookup           |
| candidate_skill              | INDEX(skill_id, candidate_profile_id)       | Candidate skill search           |
| applications                 | UNIQUE(opportunity_id, candidate_id)        | Duplicate application prevention |
| applications                 | INDEX(candidate_id, applied_at)             | Candidate application history    |
| applications                 | INDEX(opportunity_id, status, applied_at)   | Employer application dashboard   |
| application_status_histories | INDEX(application_id, created_at)           | Status history retrieval         |
| notifications                | INDEX(user_id, read_at, created_at)         | Unread notification retrieval    |
| activity_logs                | INDEX(user_id, created_at)                  | User activity auditing           |

For text-based job searches, MySQL FULLTEXT indexing can be introduced on opportunity titles and descriptions after evaluating search requirements and relevance.

Indexes will be validated using `EXPLAIN` against realistic synthetic datasets. Additional indexes will only be introduced when query performance justifies them.

# 8. System Architecture Overview

## 8.1 Technology Stack

| Layer                 | Technology                      |
| --------------------- | ------------------------------- |
| Frontend              | Vue 3                           |
| UI Styling            | Tailwind CSS                    |
| Page Integration      | Inertia.js                      |
| Backend               | Laravel 13                      |
| Database              | MySQL 8.4                       |
| Authentication        | Laravel authentication          |
| Authorization         | Laravel Policies and middleware |
| Background Processing | Laravel Queues                  |
| Testing               | PHPUnit / Laravel tests         |
| Version Control       | Git and GitHub                  |

## 8.2 Request Flow

The application follows a layered architecture:

1. User interacts with a Vue 3 page.
2. Inertia.js submits a request through Laravel web routes.
3. Middleware authenticates the user and checks the session.
4. Controller validates the incoming request.
5. Laravel Policy checks whether the user is authorized.
6. Service class executes business logic.
7. Eloquent models interact with MySQL.
8. Database transactions protect multi-step operations.
9. Queued Jobs handle asynchronous tasks such as notifications.
10. Controller returns an Inertia response or JSON response.

## 8.3 Web and API Architecture

**Inertia Web Routes**

- Session-based authentication.
- Vue page rendering.
- Form validation and redirects.
- Candidate, employer, and admin dashboards.

**Versioned REST API**

API routes will use the `/api/v1/` prefix.

Examples:

- `GET /api/v1/opportunities`
- `GET /api/v1/opportunities/{id}`
- `POST /api/v1/opportunities/{id}/applications`
- `GET /api/v1/applications`
- `PATCH /api/v1/applications/{id}/status`

API authentication and authorization will be enforced separately from browser-session flows.

## 8.4 Separation of Responsibilities

| Component       | Responsibility                          |
| --------------- | --------------------------------------- |
| Routes          | Define endpoints                        |
| Middleware      | Authentication and request-level access |
| Controllers     | Handle HTTP requests                    |
| Form Requests   | Validate input                          |
| Policies        | Authorize resource access               |
| Services        | Execute business rules                  |
| Eloquent Models | Database interaction and relationships  |
| Jobs            | Asynchronous tasks                      |
| Vue Components  | Reusable interface elements             |
| Vue Pages       | Dashboard and feature screens           |

Controllers should remain thin. Business rules must live in appropriate service classes.

# 9. Role-Based Access Control (RBAC)

## 9.1 Permission Matrix

| Action                      | Candidate | Employer | Admin |
| --------------------------- | --------- | -------- | ----- |
| Manage own profile          | Yes       | No       | Yes   |
| Manage own company          | No        | Yes      | Yes   |
| Publish opportunities       | No        | Yes      | Yes   |
| Browse opportunities        | Yes       | Yes      | Yes   |
| Apply to opportunities      | Yes       | No       | No    |
| View own applications       | Yes       | No       | Yes   |
| Review company applications | No        | Yes      | Yes   |
| Change application status   | No        | Yes      | Yes   |
| View notifications          | Yes       | Yes      | Yes   |
| Manage users                | No        | No       | Yes   |
| Moderate opportunities      | No        | No       | Yes   |
| View audit logs             | No        | No       | Yes   |

## 9.2 Authorization Rules

- Candidates may only edit their own profiles.
- Candidates may only view their own private application records.
- Employers may only manage opportunities belonging to companies they are authorized to manage.
- Employers may only review applications submitted to their own opportunities.
- Employers cannot access another employer's private records.
- Only administrators can perform platform-wide moderation.
- All sensitive operations must be authorized on the server.
- Hiding frontend buttons is not an authorization mechanism.

For multiple employers per company, company membership and role management can be introduced through a dedicated company-user relationship.

# 10. Critical Business Rules and Data Integrity

## 10.1 Duplicate Application Prevention

A candidate cannot apply more than once to the same opportunity.

Database rule:

```sql
ALTER TABLE applications
ADD CONSTRAINT uq_opportunity_candidate
UNIQUE (opportunity_id, candidate_id);
```

The application service must also catch duplicate-key violations and return a clear validation response.

## 10.2 Application Status History

Every status transition must create an immutable history record.

Example:

```text
submitted → under_review
under_review → shortlisted
shortlisted → interview
interview → accepted
```

Both the current status update and history insertion must occur inside one database transaction.

Use authorization policies and a dedicated status-transition service to prevent unauthorized updates.

History records must not be edited or deleted through normal application functionality.

## 10.3 Job Publishing Rules

- Only authorized employers can publish their company's opportunities.
- Only published and unexpired opportunities appear in candidate search.
- Closed opportunities cannot receive new applications.
- Salary minimum must not exceed salary maximum.
- Expired opportunities must be excluded from active job listings.

## 10.4 Data Security

- Passwords must be securely hashed.
- Secrets must remain in environment variables.
- Validation must run on the backend.
- Uploaded resumes must use controlled private storage.
- SQL queries must use parameterized Eloquent or Query Builder operations.
- Sensitive data must not be exposed through API responses.
- Audit records must avoid storing passwords, tokens, or other secrets.

# 11. Six-Week Technical Implementation Plan

| Week   | Deliverables                                                             | Main Verification                              |
| ------ | ------------------------------------------------------------------------ | ---------------------------------------------- |
| Week 1 | Environment setup, GitHub workflow, TDD, ERD and schema planning         | Repository, documentation, architecture review |
| Week 2 | MySQL migrations, Eloquent relationships, database queries, backend APIs | Database integrity and API tests               |
| Week 3 | Candidate and employer dashboards, job listings and application flows    | Functional frontend testing                    |
| Week 4 | RBAC, Laravel Policies, search, filters and notifications                | Authorization and feature tests                |
| Week 5 | Automated tests, validation, security review and code review             | Test suite and security checklist              |
| Week 6 | Production configuration, deployment, seed data and final walkthrough    | Release verification and demo                  |

## Weekly Milestones

### Week 1 – Planning

- Complete repository setup.
- Finalize business requirements.
- Approve database structure.
- Document system architecture.

### Week 2 – Backend

- Create database migrations.
- Implement Eloquent relationships.
- Implement job and application APIs.
- Enforce database constraints.

### Week 3 – Frontend

- Build candidate dashboard.
- Build employer dashboard.
- Implement job discovery and application screens.

### Week 4 – Security and Workflow

- Implement role permissions.
- Add job filters and search.
- Add notifications.
- Implement status transition workflows.

### Week 5 – Quality Assurance

- Write automated tests.
- Test duplicate application prevention.
- Verify RBAC boundaries.
- Review input validation and security.

### Week 6 – Release

- Prepare deployment configuration.
- Run final database migrations.
- Load synthetic demo data.
- Record a project walkthrough.
- Complete final documentation.

# 12. Risk Assessment and Mitigation

| Risk                            | Impact             | Mitigation                                   |
| ------------------------------- | ------------------ | -------------------------------------------- |
| Duplicate applications          | Data inconsistency | Database composite unique constraint         |
| Unauthorized employer access    | Privacy breach     | Policies and ownership checks                |
| Incorrect status history        | Audit failure      | Transactional append-only history            |
| Poor query performance          | Slow dashboards    | Composite indexes and EXPLAIN                |
| Invalid user input              | Application errors | Form Requests and backend validation         |
| Notification failures           | Missed updates     | Queue retries and failure monitoring         |
| Scope expansion                 | Delivery delays    | Mandatory vs Stretch prioritization          |
| Real personal data exposure     | Privacy risk       | Synthetic datasets only                      |
| Deployment configuration issues | Release failure    | Environment validation and release checklist |

# 13. Synthetic Dataset Plan

Only fake and synthetic data will be used during development, testing, and demonstrations.

Planned sample dataset:

| Entity          | Target Records |
| --------------- | -------------: |
| Candidate users |             50 |
| Employer users  |             10 |
| Admin users     |              2 |
| Companies       |             10 |
| Opportunities   |             40 |
| Skills          |             30 |
| Applications    |            150 |
| Notifications   |            100 |
| Activity logs   |            200 |

Sample data will use fictional names, email addresses, company information, job descriptions, and application histories.

No real passwords, personal records, private resumes, or production credentials will be included in seed files or Git commits.

Seeders will generate repeatable test data.

# 14. Acceptance Criteria

The design will be considered ready for implementation when:

- All 12 business modules have user stories and priorities.
- Candidate, Employer, and Admin responsibilities are clearly defined.
- All required core database entities are documented.
- Database relationships support a normalized 3NF structure.
- Primary and foreign keys are defined.
- Composite unique constraint prevents duplicate applications.
- Application status histories record every transition.
- History records are protected from modification and deletion through normal application functionality.
- Candidate search and opportunity filtering have an explicit indexing strategy.
- Architecture clearly separates Controllers, Services, Policies, Queued Jobs, APIs, and Vue pages.
- A six-week implementation plan is documented.
- Risks and synthetic dataset policies are defined.

# 15. Conclusion

This technical specification establishes a scalable foundation for the Placement Job & Application Tracker Portal.

The proposed design prioritizes relational integrity, normalized data structures, secure role-based access, reliable application tracking, and maintainable backend/frontend separation.

The implementation will proceed incrementally across six weeks, with mandatory features delivered first and stretch features considered after the core system is stable.

**Document Status:** Proposed – Ready for Technical Review  
**Next Milestone:** Week 2 – Database Queries & Backend APIs
