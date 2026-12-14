# Dynamic Portfolio Website

**ITEC 311 · Web Systems and Technologies 2 · Final Project**

Jake Roi B. Eloreta · BSIT-3A · Camarines Sur Polytechnic Colleges

Mayon Portfolio pairs a public portfolio with a PHP administration dashboard. The owner can update the profile, skills, projects and experience in MySQL or MariaDB. Each public page reads the saved records when it loads.

## Live deployment

- **Portfolio:** https://dynamic-portfolio-website-mu.vercel.app/
- **Administrator login:** https://dynamic-portfolio-website-mu.vercel.app/admin/login.php
- **Infrastructure:** PHP 8.2 Apache container (`Dockerfile.vercel`) on Vercel connected to Railway MySQL (`portfolio_db`, with database-backed sessions and uploads)

## Run the classroom demo

1. Install XAMPP with PHP 8.2 and MariaDB at `C:\xampp`. Extract the project to a writable folder outside `htdocs`.
2. Open `outputs` and double-click [Start Portfolio.cmd](outputs/Start%20Portfolio.cmd). Keep the console open. The launcher starts PHP and MariaDB and imports [portfolio_db.sql](outputs/portfolio_db.sql) on the first run.
3. Open the [portfolio](http://127.0.0.1:18579/) or [administrator login](http://127.0.0.1:18579/admin/login.php). Use the classroom credentials at the top of [README.txt](outputs/README.txt). The admin account works without email or Google setup.
4. When finished, sign out and press Enter in the launcher window. The database persists between launches.

For manual Apache setup, upload limits, database settings and optional email or Google sign-in, see [the installation guide](outputs/README.txt). Use the PHP site for evaluation. The static HTML preview cannot save edits or authenticate users.

## Review the dashboard

Sign in as the administrator and select **View portfolio** to open a second tab. After saving a change, refresh the corresponding public page. Try adding a temporary skill, changing its proficiency and deleting that same skill to see the full workflow.

| Dashboard section | What the administrator can do | Public result |
| --- | --- | --- |
| [Personal info](outputs/portfolio/admin/manage_personal_info.php) | Edit the single profile record, including the welcome heading, location and biography | [Home and interactive ID](http://127.0.0.1:18579/#home) and [About](http://127.0.0.1:18579/about.php) |
| [Skills](outputs/portfolio/admin/manage_skills.php) | List, add, edit and delete skills. Optional proficiency accepts integers from 1 to 100. | [Skills by category](http://127.0.0.1:18579/skills.php) |
| [Projects](outputs/portfolio/admin/manage_projects.php) | List, add, edit and delete personal projects, including links and screenshots | [Project carousel and grid](http://127.0.0.1:18579/projects.php) |
| [Experience](outputs/portfolio/admin/manage_experience.php) | List, add, edit and delete work, leadership and education entries | [Experiences timeline](http://127.0.0.1:18579/experience.php) |

The dashboard also manages services, certifications, certificates, the résumé, regular user accounts and contact messages. On smaller screens, select **Menu** to open the navigation.

### ITEC 311 coursework

Open [Projects → ITEC 311](http://127.0.0.1:18579/projects.php#itec311) to browse Finals and Midterms separately from personal projects. Each entry pairs a problem with its output and source code. Original briefs and screenshots are linked where available. Administrators can edit entries and individual exercises under **Projects → ITEC 311 coursework**.

## How the application works

- **Access control.** [Login](outputs/portfolio/admin/login.php) verifies local passwords against hashes in `users`. The [admin layout](outputs/portfolio/admin/layout.php) checks the PHP session and administrator role. [Sign out](outputs/portfolio/admin/logout.php) destroys the session and returns to the login page.
- **Record changes.** [Management forms](outputs/portfolio/admin/manage.php) load existing values for edits. The [form handler](outputs/portfolio/admin/process.php) checks the administrator session and form token, validates submitted values, then redirects with a success or error message. The [database helper](outputs/portfolio/includes/app.php) uses PDO prepared statements.
- **Public pages.** [index.php](outputs/portfolio/index.php) opens on the Mayon scene at `#top`. Scrolling reveals the interactive ID at `#home`. Guests can browse all public sections. Registered users can bookmark personal projects and manage their profiles.
- **Dashboard interface.** [admin_style.css](outputs/portfolio/admin/admin_style.css) adapts navigation, forms and tables to smaller screens. [admin.js](outputs/portfolio/admin/admin.js) handles search, uploads and confirmation dialogs.

## Submission contents

The required archive name for BSIT-3A is `FinalProject_BSIT-3A&Eloreta.zip`. Place the following items from `outputs/` at the archive root, keeping the application directory intact.

| Item | Purpose |
| --- | --- |
| `README.txt` | Administrator credentials, setup instructions and review steps |
| `portfolio/` | Public PHP pages, `admin/`, `includes/`, styles, scripts, images and documents |
| `portfolio_db.sql` | Database schema, portfolio records and one classroom administrator |
| `Start Portfolio.cmd` and `launch.php` | Windows launcher for the local demo |

Keep the `work/` directory, personal credentials, OAuth client files, logs and live database files out of the submission. Change the classroom password before deploying the site publicly.
