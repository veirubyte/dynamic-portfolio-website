DYNAMIC PORTFOLIO WEBSITE
ITEC 311 | Web Systems and Technologies 2 | Final Project
Jake Roi B. Eloreta | BSIT-3A | Camarines Sur Polytechnic Colleges

LIVE DEPLOYMENT (VERCEL + RAILWAY MYSQL)
----------------------------------------
Portfolio URL   https://dynamic-portfolio-website-mu.vercel.app/
Admin login     https://dynamic-portfolio-website-mu.vercel.app/admin/login.php
GitHub repo     https://github.com/veirubyte/dynamic-portfolio-website

ADMINISTRATOR LOGIN
-------------------
Username    admin
Password    password123

After starting the site, select Sign in and use the account above to
open the dashboard. The included portfolio_db.sql provides this account.
No registration, email code or Google account is needed for the demo.

This login is for local classroom review. Change the demo password before
deployment. Keep this file, the SQL dump and all private settings outside
the public web folder.

QUICK START ON WINDOWS
----------------------
1. Install XAMPP with PHP 8.2 and MariaDB in C:\xampp. Extract the entire
   ZIP to a writable folder outside htdocs. Keep the portfolio folder,
   Start Portfolio.cmd, launch.php and portfolio_db.sql together.
2. Double-click Start Portfolio.cmd. It starts its own database and PHP
   server and imports the SQL dump on the first run. You do not need to
   start Apache or MySQL in the XAMPP Control Panel for this option.
3. Keep the command window open. Use these addresses in your browser.

   Public portfolio     http://127.0.0.1:18579/
   Administrator login  http://127.0.0.1:18579/admin/login.php
   Dashboard            http://127.0.0.1:18579/admin/dashboard.php
   ITEC 311 coursework  http://127.0.0.1:18579/projects.php#itec311

4. Select Sign out when you finish. Press Enter in the launcher window
   to stop the servers. Your saved changes remain for the next launch.

The launcher uses port 18579 for PHP and 19382 for MariaDB. If startup
fails, check that both ports are free and review server.log in the local
data directory. A fresh installation uses %LOCALAPPDATA%\EloretaPortfolio-3A.
A development checkout with an initialized work\running folder uses that
folder instead. The launcher and a manual Apache setup use separate data.

DASHBOARD WALKTHROUGH
---------------------
Select View portfolio to open the public site in another tab. Refresh
that tab after saving a change. On a small screen, select Menu to open
the dashboard navigation. The Skills example below covers all four
operations using one temporary record.

Personal info
  Edit the single profile record. Change the location and save it. On
  index.php, scroll past the Mayon intro to the interactive ID section
  or open http://127.0.0.1:18579/#home. Check the new location, then
  restore the original value. The biography appears on About.

Skills
  Select Add skill. Enter "Demo skill", choose Professional, enter 75
  for proficiency and save. Find it on Skills. Edit the value to 90,
  save and refresh the public page. Delete the demo skill and confirm
  removal. Proficiency is optional and accepts whole numbers from 1 to 100.

Projects
  Add, view, edit or delete a personal project. Supply a name, category,
  description and live URL. Use Choose image or drag a screenshot into
  the upload area. On the public Projects page, switch between the
  carousel and grid. Deleting a project also removes its bookmarks.

  Use ITEC 311 coursework in the Projects manager for class activities.
  On the public page, choose ITEC 311 to browse Finals and Midterms.
  Select an activity and problem to compare the task, output and source
  code. Open the original brief or screenshot where available.

Experience
  Add, edit or delete a work, leadership or education entry. Enter the
  role, organization, type, start date and highlights. Leave the end date
  blank for an ongoing role. Check the timeline on Experiences.

Other controls
  Manage services, certifications, certificates and the resume. Use Inbox
  for messages from About. Use Users to search, edit or delete regular
  accounts. Google-linked email addresses are read-only. A separate
  confirmation page identifies the account before permanent deletion.

To check access control, sign out and reopen the dashboard URL. It should
return you to the login page. Guests can browse the public pages. Regular
users can save personal projects and manage their own accounts.

MANUAL SETUP WITH APACHE AND MYSQL OR MARIADB
---------------------------------------------
Use this option instead of the Windows launcher.

1. Enable PHP sessions, pdo_mysql, mbstring and fileinfo. Start Apache
   and MySQL in XAMPP. Copy only the portfolio folder to
   C:\xampp\htdocs\portfolio.
2. Open http://localhost/phpmyadmin/ and import portfolio_db.sql from the
   server-level Import tab. The file creates and selects portfolio_db.
   Use a fresh database. Importing over existing data can replace tables.
3. The local defaults are 127.0.0.1, port 3306, user root and a blank
   database password. For a different installation, set PORTFOLIO_DB_HOST,
   PORTFOLIO_DB_PORT, PORTFOLIO_DB_USER and PORTFOLIO_DB_PASSWORD in the
   PHP server environment. Restart Apache after changing these settings.
4. Open http://localhost/portfolio/ or sign in at
   http://localhost/portfolio/admin/login.php.

For uploads, PHP needs write access to portfolio/assets/uploads. The
application accepts images up to 12 MB and PDFs in document fields.
PHP's upload_max_filesize and post_max_size may impose lower limits.

OPTIONAL EMAIL AND GOOGLE SIGN-IN
---------------------------------
The demo account works without these services. Email registration and
password recovery send six-digit codes that expire after 15 minutes.
Set PORTFOLIO_SMTP_USER and PORTFOLIO_SMTP_PASS in the server environment
for Gmail delivery. Use a Gmail app password. The default SMTP server is
smtp.gmail.com on port 587 with STARTTLS. PHP needs OpenSSL.

Google sign-in requires PHP cURL and a Google OAuth web client. Set
PORTFOLIO_GOOGLE_CLIENT_ID and PORTFOLIO_GOOGLE_CLIENT_SECRET. Register
the exact callback for the address used to open the site.

   Launcher  http://127.0.0.1:18579/admin/google_callback.php
   Apache    http://localhost/portfolio/admin/google_callback.php

Restart the server after setting environment variables. Keep real service
credentials, local database files, sessions and logs out of the ZIP.

PROJECT FILES
-------------
portfolio/index.php       Public portfolio and Mayon intro
portfolio/admin/          Login, dashboard and management forms
portfolio/includes/       Database connection, sessions and shared logic
portfolio/assets/         Styles, scripts, images and documents
portfolio_db.sql          Database structure, content and one administrator
Start Portfolio.cmd       Starts launch.php for the Windows demo

IMPLEMENTATION NOTES
--------------------
The portfolio_db tables personal_info, skills, projects and experience
supply the core public content. The users table stores account roles and
hashed local passwords. PHP checks the session and administrator role
before opening management pages. The shared form handler validates input,
checks a form token, uses PDO prepared statements for record changes and
redirects with a success or error message.

The portfolio includes locally stored project previews, certificates and
a resume. External project links require internet access. Font license
notices for Inter and Newsreader are in portfolio/assets/fonts. The Devicon
license is in portfolio/assets/tech/LICENSE.txt.
