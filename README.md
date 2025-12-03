# Form-and-Modes-project

# Setup & Usage Instructions (quick)

1. Place all files in your web root (e.g., htdocs/form_app/ for XAMPP) or a subfolder of your web server. Put dark.png and light.png images in the same folder.

2. Import database.sql into your MySQL server (phpMyAdmin / CLI).

  ● Example (CLI): mysql -u root -p < database.sql

3. Edit config.php to match your DB credentials (DB_USER / DB_PASS).

4. Start your web server and visit:

  ● http://localhost/form_app/index.html — to use the form

  ● http://localhost/form_app/login.html — domain login for admin (Admin2007 / Ak2007)

5. After submitting the form, login as admin -> dashboard.php will display entries with the created_at timestamp.

6. The theme toggle persists via localStorage, so the dashboard & form keep the same preference across pages.

# Example usage scenario

This form can be used as a simple profile collection or demo registration page for an event or a small app where you want to capture:

● Username (public handle)

● Email (local part + selectable provider)

● Vanity URL (profile link)

● Amount (for a donation or registration fee)

● Server credentials (demo fields for technical submission)

● Description (bio/notes)

After submission, the admin uses the Domain login to view all submissions (along with timestamps). This is suitable for small internal projects, demos, or prototypes.
