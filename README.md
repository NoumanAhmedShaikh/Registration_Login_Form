# PHP Login & Registration System
 
A simple user authentication system built with PHP and MySQL, featuring a registration form, login form, and session-based authentication.
 
## Features
 
- User registration with name, father's name, email, and password
- Secure password hashing using `password_hash()` / `password_verify()`
- Login with email and password
- Session management (`$_SESSION`)
- Duplicate email check on registration
- Styled, responsive login/registration forms
## Tech Stack
 
- **Backend:** PHP
- **Database:** MySQL (via `mysqli`)
- **Frontend:** HTML, CSS (inline styles in `login.php` / `registration.php`, plus a separate `style.css` for a dashboard-style UI)
## File Structure
 
```
├── config.php         # Database connection settings
├── login.php          # Login form + authentication logic
├── registration.php   # Registration form + user creation logic
├── style.css           # Dashboard / sidebar UI styling (theme variables, nav, tables, modals)
└── README.md           # This file
```
 
## Database Setup
 
1. Create a MySQL database named `registration`.
2. Create a `registered` table with the following structure:
```sql
CREATE TABLE registered (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    father_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);
```
 
3. Update credentials in `config.php` if your MySQL setup differs from the defaults:
```php
$conn = mysqli_connect("localhost", "root", "", "registration");
```
 
| Parameter | Default Value |
|-----------|---------------|
| Host      | `localhost`   |
| Username  | `root`        |
| Password  | *(empty)*     |
| Database  | `registration` |
 
## Installation
 
1. Place all project files in your web server's root directory (e.g., `htdocs` for XAMPP, `www` for WAMP).
2. Start Apache and MySQL (e.g., via XAMPP/WAMP control panel).
3. Create the database and table as described above.
4. Open `registration.php` in your browser to create a new account.
5. Open `login.php` to log in with your registered credentials.
## How It Works
 
### Registration (`registration.php`)
- Collects `name`, `father_name`, `email`, and `password` from the form.
- Checks if the email already exists in the `registered` table.
- Hashes the password with `password_hash()` before storing it.
- Inserts the new user record into the database.
### Login (`login.php`)
- Collects `email` and `password` from the form.
- Looks up the user by email.
- Verifies the submitted password against the stored hash using `password_verify()`.
- On success, starts a session (`$_SESSION['user_id']`, `$_SESSION['user_name']`) and redirects to `dashboard.php`.
> **Note:** `dashboard.php` is referenced as the post-login redirect target but is not included in this set of files. You'll need to create it separately to render the authenticated user's dashboard.
 
## Known Issues & Recommended Improvements
 
This project is functional but has a few rough edges worth fixing before any real-world use:
 
1. **SQL Injection risk in registration/login queries**
   While `mysqli_real_escape_string()` is used, the queries still use string concatenation. Switch to **prepared statements** (`mysqli_prepare` / `bind_param`) for stronger protection.
2. **No input validation**
   Email format, password strength, and name fields aren't validated server-side beyond the `required` HTML attribute (which can be bypassed).
3. **Plaintext error messages**
   Messages like `"User not found!"` or `"Email already exists!"` can leak account existence info. Consider more generic messaging for production.
4. **No CSRF protection**
   Forms don't include CSRF tokens, leaving them open to cross-site request forgery.
5. **Database credentials hardcoded**
   Move credentials to environment variables or a `.env` file excluded from version control.
6. **Missing `dashboard.php` and logout logic**
   The login flow redirects to a page not included here; a corresponding logout script (destroying the session) should also be added.
## License
 
This project is provided as-is for educational purposes. Add a license of your choice if distributing publicly.
