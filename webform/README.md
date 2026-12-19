# Web Form (HTML + CSS + JS + PHP + MySQL)

## Files
| File | Purpose |
|---|---|
| `index.php` | Form markup (HTML) with a CSRF token |
| `style.css` | Styling and validation states |
| `script.js` | Client-side validation, character counter, AJAX submit |
| `submit.php` | Server-side validation + database insert, returns JSON |
| `config.php` | Database credentials and PDO connection |
| `schema.sql` | Creates the database and `submissions` table |

## Setup (XAMPP / WAMP / LAMP)
1. Install XAMPP (or any PHP 8.1+ and MySQL/MariaDB stack) and start Apache and MySQL.
2. Import the schema:
   `mysql -u root -p < schema.sql` (or paste it into phpMyAdmin's SQL tab).
3. Edit `config.php` with your DB user and password (for local testing, `root` with an empty password works on XAMPP).
4. Copy all files into `htdocs/webform/` (XAMPP) or your web root.
5. Open `http://localhost/webform/`.

## Verify data
`SELECT * FROM submissions ORDER BY id DESC;`

## Security measures included
- Prepared statements (PDO) against SQL injection
- Server-side validation (client-side checks can be bypassed)
- CSRF token, honeypot field, and duplicate-submission guard
- Output escaping with `htmlspecialchars`
- Errors logged server-side, not shown to the user
- Least-privilege DB user suggested in `schema.sql`
