# Portfolio site

A responsive single-page portfolio built with PHP, custom CSS, and vanilla JavaScript. The contact form stores messages in MySQL using PDO prepared statements. The interface uses a terminal-inspired profile panel and a saved light/dark theme preference.

## Personalize the portfolio

The page and downloadable CV (`assets/Sai_Sai_Oo_Thar_CV.docx`) emphasize red-team practice and backend foundations in Python, SQL, and relational database design. Review all public contact details and project claims before publishing. Project links are included only where a repository URL is available. Add actual LinkedIn profile URLs only if you want those links on the page.

## Run locally

Requirements: PHP 8.1+, the PDO MySQL and mbstring extensions, and MySQL 8 (or compatible MariaDB).

1. Start MariaDB (on Kali/Debian: `sudo systemctl start mariadb`). This project environment has MariaDB installed, but it is currently stopped.
2. Create the database and table using the local administrator socket login: `sudo mariadb < database/schema.sql`. On Kali/Debian, MariaDB's `root` account commonly uses `sudo`/socket authentication, so `mysql -u root -p` may ask for a password you never set.
3. Open MariaDB with `sudo mariadb`, then create a separate account for the PHP site. Replace the example password with one you choose:

   ```sql
   CREATE USER 'portfolio_user'@'localhost' IDENTIFIED BY 'choose-a-password';
   GRANT INSERT ON portfolio.contact_messages TO 'portfolio_user'@'localhost';
   FLUSH PRIVILEGES;
   EXIT;
   ```

4. Copy `config/database.example.php` to `config/database.php`, then set the same password for `portfolio_user`. `database.php` is excluded from version control.
5. From this folder run: `php -S 127.0.0.1:8000`
6. Open `http://127.0.0.1:8000`.

Google Fonts require an internet connection; system font fallbacks are provided. For production, use HTTPS and environment based database credentials. Contact submissions are stored in `contact_messages`; no admin inbox is included.

## Files

- `index.php` — portfolio and accessible contact form
- `submit.php` — server-side validation, CSRF check, honeypot, and safe database insert
- `database/schema.sql` — sample MySQL schema
- `config/database.example.php` — credentials template
- `assets/css/style.css`, `assets/js/main.js` — custom styling and interactions
