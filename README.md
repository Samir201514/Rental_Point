# Rental Point

**Rental Point** is a PHP and MySQL based rental management platform for finding rental properties, roommates, and sublets in Bangladesh. The system provides role-based dashboards for tenants, property owners, and administrators, along with listings, booking requests, owner verification, reports, and support tickets.

**Course:** Web Technologies (CSC 3222)  
**Project Supervisor:** MD. KHAIRUL ALAM MAZUMDER

## Group Members

| No. | Student ID | Name | Role |
|---:|---|---|---|
| 1 | 23-55488-3 | MD. ARAFAT RAHMAN SAMIR | Group Leader |
| 2 | 22-49665-3 | TURJOY SAHA PALAK | Member |
| 3 | 23-50182-1 | REFAYAT ALAM | Member |
| 4 | 23-50906-1 | ISMAM YOUSUF DIPTO | Member |
| 5 | 23-54005-3 | MD. AFSANUR RAHMAN MAZUMDER | Member |

## Project Overview

Rental housing information is commonly shared through unstructured social media groups, where listings may be duplicated, outdated, or fraudulent. Rental Point offers a focused alternative with account-based access, searchable property listings, profile preferences, owner verification, booking management, and administrative moderation.

## User Types

| Role | User Type ID | Main Responsibilities |
|---|---:|---|
| Admin | 1 | Manage users, listings, reports, support tickets, and owner verification requests |
| Property Owner | 2 | Create rental listings, upload verification documents, and approve or reject booking requests |
| Tenant | 3 | Create roommate/sublet listings, save and report posts, submit booking requests, and manage rental preferences |

## Features

### Common Features

- User registration and login
- Logout and session-based authentication
- Change password
- View, edit, and delete account/profile
- Profile photo upload
- Personalized dashboard
- Rental listing search and category filtering
- Support ticket submission

### Tenant Features

- Manage roommate and sublet posts
- Create, edit, and delete posts
- Add location, rent, facilities, tenant preferences, and availability
- Save posts for later viewing
- Submit booking requests with a preferred date and message
- View sent and received booking information
- Manage rental preferences, including:
  - Looking-for option
  - Minimum and maximum budget
  - Preferred location
  - Move-in date
  - Occupation
- Report inappropriate posts

### Property Owner Features

- Create and manage rental listings
- Edit or delete owned posts
- Mark listing availability
- View listing statistics and analytics
- Receive and manage booking requests
- Approve or reject booking requests
- Upload a PDF property verification document
- Submit owner verification for admin review

### Admin Features

- View and remove users
- View and remove listings
- Review and resolve post reports
- Remove posts associated with reports
- View, reply to, and resolve support tickets
- Review owner verification documents
- Approve or reject owner verification requests
- Manage owner verified status

## Technology Stack

- **Frontend:** HTML5, CSS, JavaScript
- **Backend:** PHP
- **Database:** MySQL with `mysqli`
- **Server:** Apache (for example, XAMPP)
- **File Uploads:** Local storage under `storage/` and `Storage/`

## Project Structure

```text
Rental_Point/
|-- index.php
|-- README.md
|-- Controller/
|   |-- adminController.php
|   |-- bookingController.php
|   |-- createAccountController.php
|   |-- loginController.php
|   |-- postController.php
|   |-- reportController.php
|   |-- supportController.php
|   `-- userController.php
|-- Model/
|   |-- dbConnect.php
|   |-- authenticationModel.php
|   |-- postModel.php
|   |-- bookingModel.php
|   |-- userModel.php
|   |-- adminModel.php
|   |-- reportModel.php
|   `-- supportModel.php
|-- View/
|   |-- login.php
|   |-- logout.php
|   |-- admin_views/
|   `-- user_views/
|-- storage/
`-- Storage/
```

## Requirements

- PHP 7.4 or newer
- MySQL 5.7 or newer
- Apache or a PHP-compatible local server
- PHP extensions:
  - `mysqli`
  - `fileinfo`
- A modern web browser

XAMPP is recommended for Windows because it provides Apache and MySQL together.

## Database Configuration

The database connection is configured in [dbConnect.php](Model/dbConnect.php):

```php
$serverName = "localhost";
$userName = "root";
$password = "";
$dbName = "rental_point";
```

Create a MySQL database named `rental_point`, update the connection values if needed, and create/import the required application tables before running the project.

The project currently relies on these main database areas:

- `User`
- `UserType`
- `UserPreference`
- `Post`
- `PostType`
- `Facility`
- `Booking`
- `SavedPost`
- `Report`
- `Support`
- `Verification`

> A SQL schema or seed-data file is not currently included in the repository. A compatible database must be created and populated separately.

## Installation and Running

1. Install XAMPP or an equivalent Apache/MySQL/PHP environment.
2. Start Apache and MySQL.
3. Place this project inside the web server document directory:
   - XAMPP: `C:\xampp\htdocs\Rental_Point`
4. Create and configure the `rental_point` database.
5. Update [dbConnect.php](Model/dbConnect.php) if MySQL credentials differ.
6. Open the project in a browser:

   ```text
   http://localhost/Rental_Point/
   ```

## Usage

1. Open the registration page and create a Tenant or Property Owner account.
2. Sign in through the login page.
3. Tenants can browse posts, save listings, submit reports, and send booking requests.
4. Property Owners can publish listings and manage received booking requests.
5. Owners can upload PDF verification documents for admin approval.
6. Administrators can log in to manage users, posts, reports, support, and verification.

## Upload and Storage Rules

- Profile photos: JPG, JPEG, or PNG; maximum 2 MB
- Owner verification documents: PDF; maximum 10 MB
- Profile images are stored in `storage/user/profile/`
- Verification PDFs are stored in `Storage/Owner/PropertyDocument/`
- Ensure the web server has write permission for these directories

## Security Notes

- Passwords are stored using PHP password hashing
- Database operations use prepared statements
- Authentication actions use PHP sessions
- Admin and owner-only actions check session user type
- Verification documents require valid PDF MIME data and a `%PDF-` signature
