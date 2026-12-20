# General Purpose Tourist Guide Registration System (PHP + MySQL)

A complete **PHP 8 + MySQL** web application styled like Google Forms for registering, searching, and managing tourist guides.

## Project Structure

- `database.sql` — MySQL database (`tourist_guide_db`), `tourist_guides` table, and sample records.
- `config/db.php` — `mysqli` database connection helper and HTML escaping helper.
- `index.php` — Google-Forms-style Tourist Guide Registration Form.
- `submit_registration.php` — Server-side validation, duplicate email check, and prepared-statement `INSERT`.
- `success.php` — Registration confirmation receipt with unique registration code (`TG-YYYY-XXXX`).
- `guides.php` — Public directory of approved tourist guides with search/filter by keyword, city, and language.
- `admin.php` — Admin dashboard to filter by status and approve, reject, or delete applications.
- `assets/style.css` — Clean, responsive Google-Forms-inspired UI styling.
- `google_form_generator.gs` — Optional Google Apps Script to generate an actual `forms.google.com` Google Form in one click.

## How to Run Locally (PHP + MySQL)

### 1. Import the MySQL Database
Start MySQL (e.g., via XAMPP Control Panel or Windows MySQL service), then run:

```powershell
mysql -u root -p < database.sql
```
*(If your MySQL `root` user has no password, omit `-p` or press Enter.)*

### 2. Configure Database Credentials (if needed)
`config/db.php` defaults to host `127.0.0.1`, user `root`, empty password, port `3306`, database `tourist_guide_db`.
You can either edit `config/db.php` or set environment variables (`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`, `DB_PORT`).

### 3. Start the PHP Server
From this project folder, run:

```powershell
php -S localhost:8000
```

Then open in your browser:
- Registration Form: `http://localhost:8000/index.php`
- Approved Guides Directory: `http://localhost:8000/guides.php`
- Admin Dashboard: `http://localhost:8000/admin.php`

## Optional: Create an Actual Google Form (`forms.google.com`)
If you also need a shareable Google Form link for your project:
1. Open `https://script.new` while signed into your Google account.
2. Copy the code from `google_form_generator.gs` and paste it into the editor.
3. Click **Run** (`createTouristGuideGoogleForm`), grant permissions, and copy the **Published Form URL** from the Execution Log.
