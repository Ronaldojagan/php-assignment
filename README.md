# PHP Assignments

A collection of 6 web development assignments built with PHP, MySQL, HTML, JavaScript, and Bootstrap 5.

## Assignments Included

1. **Student Details** (`assignment1/index.php`) — Student registration form with client- and server-side validation, automatic age calculation from date of birth, AJAX submission (`assignment1/api.php`), and MySQL persistence (`assignment1/db.php`, `assignment1/database.sql`).
2. **Todo List** (`assignment2/index.html`) — Client-side todo list using a JavaScript array with add, edit, complete, and delete actions.
3. **String Placeholder Replacement** (`assignment3/index.php`) — Replaces `@Name@`, `@email@`, `@mobile@`, and `@designation@` placeholders in a template string.
4. **Days Between Two Dates** (`assignment4/index.php`) — Calculates the number of days between two dates and displays the result in both digits and words.
5. **HTML Content Find & Replace** (`assignment5/index.php`) — Finds and replaces text inside HTML content, including text split across inline HTML tags.
6. **Triplet Sum Finder** (`assignment6/index.php`) — Checks whether a triplet of numbers in an array sums to a target value and displays the result.

## Requirements

- **PHP** 7.4+ (with the `mysqli` extension enabled)
- **MySQL** or **MariaDB** (required for Assignment 1)
- A local PHP server such as **XAMPP**, **WAMP**, **Laragon**, or PHP's built-in development server
- Internet access for Bootstrap 5 CDN assets (loaded via `cdn.jsdelivr.net`)

## How to Run Locally

### Option 1: Using XAMPP (Recommended)

1. **Clone the repository** into your XAMPP `htdocs` directory:
   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/Ronaldojagan/php-assignment.git "Php Assignment"
   ```
2. **Start Apache and MySQL** from the **XAMPP Control Panel**.
3. **Open the application** in your browser:
   ```text
   http://localhost/Php%20Assignment/
   ```
   From the home page (`index.php`), you can navigate to all 6 assignments.

### Option 2: Using PHP Built-in Server

1. **Clone the repository** and move into the project folder:
   ```bash
   git clone https://github.com/Ronaldojagan/php-assignment.git
   cd php-assignment
   ```
2. Make sure your **MySQL** server is running (for Assignment 1).
3. Start PHP's built-in server:
   ```bash
   php -S localhost:8000
   ```
4. Open `http://localhost:8000/` in your browser.

## Database Setup (Assignment 1)

Assignment 1 uses `assignment1/db.php` with default XAMPP MySQL settings:

- **Host:** `localhost`
- **Username:** `root`
- **Password:** *(empty)*
- **Database:** `student_assignments`
- **Table:** `students`

The `getDbConnection()` function in `assignment1/db.php` automatically creates the `student_assignments` database and `students` table if they do not already exist.

If you prefer to create them manually, import `assignment1/database.sql` via **phpMyAdmin** or the MySQL CLI:

```bash
mysql -u root -p < assignment1/database.sql
```

If your local MySQL server uses a different username or password, update `$host`, `$user`, and `$pass` in `assignment1/db.php`.

## Project Structure

```text
.
├── index.php                  # Home dashboard linking to all assignments
├── README.md
├── assignment1/
│   ├── index.php              # Student Details UI
│   ├── api.php                # JSON API for listing, adding, and deleting students
│   ├── db.php                 # MySQLi connection & auto schema setup
│   └── database.sql           # SQL schema for student_assignments.students
├── assignment2/
│   └── index.html             # Todo List app
├── assignment3/
│   └── index.php              # String placeholder replacement
├── assignment4/
│   └── index.php              # Days between two dates
├── assignment5/
│   └── index.php              # HTML content find & replace
└── assignment6/
    └── index.php              # Triplet sum finder
```
