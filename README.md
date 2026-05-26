"# lions-membership-portal" 

A full-stack web application designed to manage membership registrations, secure logins, and credential recovery processes.

## Key Features
- **Secure Authentication:** User verification utilizing PHP sessions and safe password hashing via `PASSWORD_BCRYPT`.
- **Dual-Layer Storage Engine:** Synchronizes registration inputs into both a relational **MySQL database** and a parallel **JSON ledger (`lion_membership.json`)** for backup logging.
- **Robust Security Policies:** Enforces strong password complexity rules (length, symbols, casing) using Regex server-side validation.
- **Direct Credential Override:** Fast-track identity verification mapping via verified Email and Phone coordinates.
- **Responsive UI:** Clean front-end interface built with Bootstrap 5.