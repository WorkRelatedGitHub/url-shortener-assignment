# URL Shortener — Sembark Tech Backend Assignment

A multi-tenant URL shortener built using **Laravel 11** and **MySQL** with role-based access control, invitation workflow, and company-level URL management.

---

# Assignment Requirements Interpretation

The assignment document contains several contradictory or inverted statements. Based on the overall requirements, expected application behavior, and provided examples, the following interpretations were implemented:

| Assignment Statement                                     | Implemented Behavior                                   |
| -------------------------------------------------------- | ------------------------------------------------------ |
| Service mustn't have multiple companies                  | Service supports multiple companies                    |
| Admin and Member can't create short URLs                 | Admin and Member can create short URLs                 |
| SuperAdmin cannot create short URLs                      | SuperAdmin cannot create short URLs                    |
| SuperAdmin can't see all short URLs                      | SuperAdmin can see all short URLs                      |
| Admin can only see URLs not created in their own company | Admin can see URLs created within their own company    |
| Member can only see URLs not created by themselves       | Member can see URLs created by themselves              |
| Short URLs shouldn't be publicly resolvable              | Short URLs are resolvable only for authenticated users |
| SuperAdmin can't invite an Admin                         | SuperAdmin can invite an Admin                         |
| Admin can't invite another Admin                         | Admin cannot invite another Admin                      |

---

# Tech Stack

* PHP 8.2+
* Laravel 11
* MySQL
* PHPUnit
* Blade Templates

---

# Local Setup

## Clone Repository

```bash
git clone https://github.com/YOUR_USERNAME/url-shortener.git
cd url-shortener
```

## Install Dependencies

```bash
composer install
```

## Configure Environment

```bash
cp .env.example .env
php artisan key:generate
```

Update database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=url_shortener
DB_USERNAME=root
DB_PASSWORD=
```

## Create Database

```sql
CREATE DATABASE url_shortener;
```

## Run Migrations & Seeders

```bash
php artisan migrate
php artisan db:seed
```

### Default Accounts

| Email                                                   | Password | Role       |
| ------------------------------------------------------- | -------- | ---------- |
| [superadmin@example.com](mailto:superadmin@example.com) | password | SuperAdmin |

### Sample Company Accounts

| Email                                     | Password | Role   | Company   |
| ----------------------------------------- | -------- | ------ | --------- |
| [admin@acme.com](mailto:admin@acme.com)   | password | Admin  | Acme Corp |
| [member@acme.com](mailto:member@acme.com) | password | Member | Acme Corp |
| [admin@beta.com](mailto:admin@beta.com)   | password | Admin  | Beta Inc  |
| [member@beta.com](mailto:member@beta.com) | password | Member | Beta Inc  |

## Start Application

```bash
php artisan serve
```

Application URL:

```text
http://localhost:8000
```

---

# Architecture & Design Decisions

To keep the codebase maintainable and scalable, the project follows a layered architecture instead of placing all business logic directly inside controllers.

## Architecture Flow

```text
Request
   ↓
Form Request
   ↓
Controller
   ↓
DTO
   ↓
Service
   ↓
Repository Interface
   ↓
Repository
   ↓
Model
```

---

## Form Requests

Validation logic is extracted from controllers into dedicated request classes.

Examples:

* LoginRequest
* CreateCompanyRequest
* SendInvitationRequest
* StoreShortUrlRequest

Benefits:

* Thin controllers
* Reusable validation rules
* Better separation of concerns

---

## DTO (Data Transfer Objects)

DTOs are used to transfer validated data between layers.

Examples:

* CreateCompanyDTO
* InviteUserDTO
* CreateShortUrlDTO

Benefits:

* Strong typing
* Cleaner service signatures
* Reduced dependency on Request objects

---

## Service Layer

Business logic is separated into dedicated services.

Examples:

* AuthService
* CompanyService
* InvitationService
* ShortUrlService

Benefits:

* Centralized business rules
* Easier testing
* Cleaner controllers

---

## Repository Pattern

Database access is abstracted behind repository interfaces.

Interfaces:

* CompanyRepositoryInterface
* UserRepositoryInterface
* InvitationRepositoryInterface
* ShortUrlRepositoryInterface

Implementations:

* CompanyRepository
* UserRepository
* InvitationRepository
* ShortUrlRepository

Benefits:

* Decouples business logic from persistence
* Easier testing and mocking
* Improved maintainability

---

## Dependency Injection & SOLID

Repositories are injected via interfaces and bound in the Laravel Service Container.

Example:

```php
$this->app->bind(
    CompanyRepositoryInterface::class,
    CompanyRepository::class
);
```

Applied principles:

* Single Responsibility Principle (SRP)
* Dependency Inversion Principle (DIP)
* Separation of Concerns

---

## Query Optimization

Eager loading and aggregate loading are used to prevent N+1 query issues.

Examples:

```php
User::withCount('shortUrls')->get();

ShortUrl::with([
    'user',
    'company'
])->paginate();
```

---

# Features

## Authentication

* Login
* Logout
* Session-based authentication

## Authorization

Supported Roles:

* SuperAdmin
* Admin
* Member
* Sales
* Manager

Role-based access is enforced through middleware.

---

## Invitation Workflow

### SuperAdmin

Can:

* Create companies
* Invite Admin users to any company

### Admin

Can:

* Invite Member users
* Invite Sales users
* Invite Manager users

Cannot:

* Invite another Admin

---

## URL Shortener

### SuperAdmin

* Cannot create URLs
* Can view all URLs across companies

### Admin

* Can create URLs
* Can view URLs belonging to their company

### Member / Sales / Manager

* Can create URLs
* Can view only their own URLs

### URL Resolution

Short URLs are accessible only to authenticated users.

Unauthenticated users are redirected to the login page.


## Event-Driven Architecture

The invitation workflow follows an event-driven approach to decouple business logic from notification logic.

Flow:

```text
InvitationService
      ↓
Invitation Created
      ↓
InvitationCreated Event
      ↓
SendInvitationEmail Listener
      ↓
InvitationMail
      ↓
SMTP Provider
```

Benefits:

* Loose coupling between business operations and notifications
* Improved maintainability
* Easier future expansion (SMS, Slack, Push Notifications)
* Supports queue-based processing without modifying business logic

---

## Email Notifications

When an invitation is successfully created, an `InvitationCreated` event is dispatched.

A dedicated listener (`SendInvitationEmail`) listens for the event and sends an email using Laravel Mailables.

Components:

* InvitationCreated (Event)
* SendInvitationEmail (Listener)
* InvitationMail (Mailable)
* Blade Email Template

This design keeps email delivery separate from core invitation business logic.
## Additional Environment Configuration

The application requires configuration for database, mail services, and queue processing.

### Mail Configuration

Update the following mail settings in `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=no-reply@example.com
MAIL_FROM_NAME="${APP_NAME}"
```

### Queue Configuration

For future asynchronous processing support:

```env
QUEUE_CONNECTION=database
```

Generate queue tables:

```bash
php artisan queue:table
php artisan migrate
```

Run queue worker:

```bash
php artisan queue:work
```

> Note: Queue support has been configured for future scalability, although invitation emails are currently sent synchronously through Laravel Events and Listeners.



---


# Project Structure

```text
app
├── Contracts
│   └── Repositories
│       ├── CompanyRepositoryInterface.php
│       ├── InvitationRepositoryInterface.php
│       ├── ShortUrlRepositoryInterface.php
│       └── UserRepositoryInterface.php
│
├── DTOs
│   ├── CreateCompanyDTO.php
│   ├── CreateShortUrlDTO.php
│   └── InviteUserDTO.php
│
├── Events
│   └── InvitationCreated.php
│
├── Listeners
│   └── SendInvitationEmail.php
│
├── Mail
│   └── InvitationMail.php
│
├── Services
│   ├── AuthService.php
│   ├── CompanyService.php
│   ├── InvitationService.php
│   └── ShortUrlService.php
│
├── Repositories
│   ├── CompanyRepository.php
│   ├── InvitationRepository.php
│   ├── ShortUrlRepository.php
│   └── UserRepository.php
│
├── Http
│   ├── Controllers
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── SuperAdminController.php
│   │   ├── AdminController.php
│   │   ├── MemberController.php
│   │   ├── ShortUrlController.php
│   │   └── InvitationController.php
│   │
│   ├── Requests
│   │   ├── LoginRequest.php
│   │   ├── CreateCompanyRequest.php
│   │   ├── SendInvitationRequest.php
│   │   └── StoreShortUrlRequest.php
│   │
│   └── Middleware
│       └── RoleMiddleware.php
│
├── Models
│   ├── User.php
│   ├── Company.php
│   ├── Invitation.php
│   └── ShortUrl.php
│
└── Providers
    └── AppServiceProvider.php

database
├── factories
├── migrations
└── seeders

resources
├── views
│   ├── auth
│   ├── admin
│   ├── member
│   ├── superadmin
│   └── emails
│       └── invitation.blade.php

routes
└── web.php

tests
└── Feature
    ├── AuthTest.php
    ├── InvitationTest.php
    ├── RoleAccessTest.php
    └── ShortUrlTest.php
```


---

# Running Tests

Run all tests:

```bash
php artisan test
```

Run tests with readable output:

```bash
php artisan test --testdox
```

## Current Feature Test Coverage

### Authentication

* test_user_can_login_with_valid_credentials
* test_user_cannot_login_with_invalid_credentials
* test_authenticated_user_can_logout

### Invitation Management

* test_superadmin_can_invite_admin_to_company
* test_admin_can_invite_member_to_their_company

### Role-Based Authorization

* test_member_cannot_access_admin_dashboard
* test_admin_cannot_access_superadmin_dashboard
* test_guest_is_redirected_to_login_for_admin_dashboard
* test_guest_is_redirected_to_login_for_superadmin_dashboard
* test_superadmin_can_access_superadmin_dashboard

### URL Permissions

* test_admin_can_create_short_url
* test_member_can_create_short_url
* test_superadmin_cannot_create_short_url

---

# Roles Summary

| Role       | Create URLs | View URLs     | Invite Users             |
| ---------- | ----------- | ------------- | ------------------------ |
| SuperAdmin | ❌           | All Companies | ✅                        |
| Admin      | ✅           | Own Company   | Member / Sales / Manager |
| Member     | ✅           | Own URLs      | ❌                        |
| Sales      | ✅           | Own URLs      | ❌                        |
| Manager    | ✅           | Own URLs      | ❌                        |

---

# AI Tools Used

The following AI tools were used for syntax references, debugging assistance, architecture discussions, and implementation guidance:

* Claude (Anthropic)
* ChatGPT (OpenAI)

AI tools were used for guidance, syntax references, debugging, and architecture discussions. Final implementation, integration, testing, and project decisions were reviewed and completed manually by the author.
