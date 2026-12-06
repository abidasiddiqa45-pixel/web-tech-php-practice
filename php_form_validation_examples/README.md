# PHP Form Submission and Validation (CSC 3215 - Week 09)

Seven scenario-based examples and one MVC project. Every scenario uses the same pattern:

`index.php` (form) -> `process.php` (4 steps: clean, collect, validate, result) -> `success.php`

| Folder | Topic |
|---|---|
| `00_lecture_basics/` | small demos: GET/POST, `$GLOBALS`, `$_SERVER`, `$_FILES`, XSS, filters |
| `01_feedback_form/` | required fields, `preg_match`, `filter_var`, sticky form |
| `02_book_search/` | GET method, whitelist, INT range, pagination |
| `03_job_application/` | file upload, `$_FILES`, phone pattern |
| `04_course_registration/` | ID pattern, unique check, `Registration` class |
| `05_product_order/` | INT/FLOAT filters, date check, checkbox array |
| `06_staff_account/` | password rules, IP, `$GLOBALS`, `password_hash()` |
| `07_guestbook/` | escaping output, `mb_strlen`, honeypot |
| `08_mvc_student_app/` | MVC Student Manager (model, view, controller) |

## How to run
1. Copy the folder into `C:\xampp\htdocs\` and start Apache.
2. Open `http://localhost/php_form_validation_examples/`.

Or, with PHP installed: `php -S localhost:8000` inside this folder, then open `http://localhost:8000/`.

No database is needed. Saved data goes into small text / JSON files (`data/` folders).
