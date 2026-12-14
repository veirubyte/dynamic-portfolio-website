Dynamic Portfolio Website
Jake Roi B. Eloreta | BSIT-3A | ITEC 311

ADMINISTRATOR
Username    admin
Password    password123

This is the classroom demo account. The SQL dump contains one account, with
a PHP password hash. Keep this README, the SQL dump and launcher outside the
public web folder. Replace the demo credential before publishing on the web.

RUN WITH XAMPP ON WINDOWS
1. Extract the entire archive to a writable folder outside htdocs.
2. With XAMPP installed at C:\xampp, double-click Start Portfolio.cmd.
   The launcher starts its own local MariaDB and PHP processes, opens
   http://127.0.0.1:18579/ and keeps the console open.
3. Scroll through the intro or select Scroll to explore. The direct home
   address is http://127.0.0.1:18579/#home. Choose Sign in for the demo
   account, or visit http://127.0.0.1:18579/admin/login.php.
4. Press Enter in the launcher window to stop both processes.
   The private database persists across launches. The local launcher uses
   port 19382 and stores data under %LOCALAPPDATA%\EloretaPortfolio-3A.
   The original Codex preview workspace uses its adjacent work\running
   folder. Each installation has independent data.

STANDARD APACHE AND MYSQL SETUP
1. Use PHP 8.2 with pdo_mysql, mbstring and sessions enabled. Start Apache
   and MySQL in XAMPP. Copy only the portfolio folder into C:\xampp\htdocs.
2. In phpMyAdmin, import portfolio_db.sql at server level into a fresh
   MySQL or MariaDB installation where portfolio_db does not already exist.
   The dump creates and selects portfolio_db. Import it once.
3. For custom settings, set PORTFOLIO_DB_HOST, PORTFOLIO_DB_PORT,
   PORTFOLIO_DB_USER and PORTFOLIO_DB_PASSWORD for PHP. The XAMPP defaults
   in portfolio/includes/app.php are 127.0.0.1, 3306, root and an empty
   password. The runtime user needs SELECT, INSERT, UPDATE and DELETE on
   portfolio_db. Restart Apache after changing environment settings.
4. Open http://localhost/portfolio/ or http://localhost/portfolio/admin/login.php.

WALKTHROUGH
The glass navigation bar stays at the top of all public pages. On smaller
screens, choose Menu. Home opens the illustrated gallery and the mountain
icon replays the Mayon intro. All eight gallery tiles open separate PHP
pages with direct links. The resume also has a dedicated page.
Projects starts in carousel view. Toggle Grid view to see all projects.
Certifications displays professional credentials. Use Certificates to
search the workshop and event archive by title, issuer, type or year.

Guests can browse every public section without registering. Create account
always assigns the normal user role. Registered users can bookmark project
cards and select Saved. Sign out ends the session. Signing in as the seeded
administrator opens the dashboard. The public contact form delivers to
the admin Inbox, where messages can be marked read or deleted.

Edit personal information, the welcome heading, social links and the
resume through their individual forms. Manage skills, experience, projects,
services, certifications and certificates with Add, Edit and Delete.
Use View portfolio to see saved changes. Refresh an already open public
tab to load the latest records. Deleting a project removes its bookmarks.
Proficiency is optional. When entered, it must be an integer from 1 to 100.
Use HTTPS links or existing local asset paths, e.g. assets/docs/11.pdf.
To attach a local video preview to a project, put an MP4 with the same base
name beside its JPG in assets/projects. A screenshot serves as the fallback.
The preview plays silently while visible. Choose a card to open the live
site. The project reel and logo strip have independent pause controls.

CONTENT AND ASSETS
The public resume, project previews and certificates are included locally.
Live project links open the original deployments and require internet access.
Gemini Certified Educator uses the supplied Google credential and badge.
The 26 certificates include both supplied enhanced NASA Space Apps images.
Employment dates use month precision in the interface. First-of-month values
store the supplied months, and education displays the supplied start year.
Services and descriptions are editable drafts based on the supplied resume.
The illustrated tiles were generated for this portfolio. The four original
Mayon layers were supplied by the owner. Newsreader and Inter are bundled
with their OFL notices in assets/fonts. Technology marks are from Devicon
with the MIT notice under assets/tech. Marks belong to their respective owners.

EMAIL OTP, RECOVERY & GOOGLE OAUTH SETUP
New sign-ups verify with a 6-digit email OTP once (subsequent sign-ins do not
prompt for 2FA), and Forgot Password emails a 6-digit recovery code. Google
Sign-In verifies accounts immediately via OAuth 2.0 + PKCE.

Keep real credentials outside portfolio/ (so packaging never includes secrets)
by creating credentials.local.php beside this README (or credentials.php inside
%LOCALAPPDATA%\EloretaPortfolio-3A) returning:
<?php return [
    'smtp_user' => 'eloretaj@gmail.com',
    'smtp_pass' => '<16-char Google App Password>',
    'google_client_id' => '<Google OAuth Web Client ID>',
    'google_client_secret' => '<Google OAuth Web Client Secret>',
];
Equivalent environment variables (PORTFOLIO_SMTP_USER, PORTFOLIO_SMTP_PASS,
PORTFOLIO_GOOGLE_CLIENT_ID, PORTFOLIO_GOOGLE_CLIENT_SECRET) are also supported.
Authorized Google OAuth redirect URIs:
  http://127.0.0.1:18579/admin/google_callback.php
  http://localhost/portfolio/admin/google_callback.php
