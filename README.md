# Mayon Portfolio (`mayon-portfolio`)

Dynamic PHP 8.2 + MySQL/MariaDB personal portfolio and **ITEC 311 — Web Systems and Technologies 2** coursework compilation built by **Jake Roi B. Eloreta** (BSIT-3A, Camarines Sur Polytechnic Colleges).

## Highlights

- **Mayon Parallax Intro (`#top`)** — Layered night-scene parallax hero with animated volcanic smoke, twinkling stars, city window lights, and scroll-driven reveal.
- **Interactive Identity Pass (`#home`)** — Swingable, draggable, and flippable 3D lanyard badge displaying portrait, academic details, and live QR codes for LinkedIn and Facebook, paired with dual counter-scrolling technology carousels (`Programming Languages` and `Technologies & Tools`).
- **Database-Backed Pages** — `About` (with contact inbox form), `Services`, `Experiences`, `Skills`, `Projects` (personal projects + chronological **ITEC 311 Finals & Midterms** problem/code/output viewer with live multi-screenshot previews), `Certifications` (credentials + searchable certificate archive), and `Resume`.
- **Auth & Admin Dashboard (`outputs/portfolio/admin/`)** — Password hashing (`bcrypt`), 6-digit email OTP verification on signup & password reset, Google OAuth 2.0 + PKCE login, project bookmarking, and full CRUD management for all sections including ITEC 311 coursework.

## Project Structure

- `outputs/portfolio/` — PHP web application, CSS/JS assets, and admin panel
- `outputs/portfolio_db.sql` — Clean MySQL/MariaDB schema and seed dump (`portfolio_db`)
- `outputs/Start Portfolio.cmd` & `outputs/launch.php` — Isolated Windows XAMPP launcher (PHP on port `18579`, MariaDB on `19382`)
- `outputs/portfolio-preview.html` & `outputs/preview/` — Static offline HTML preview
- `outputs/README.txt` — Detailed installation, database, and OAuth/SMTP setup instructions
- `Configure Gmail.cmd` & `work/Setup-Gmail.ps1` — Optional local Gmail app-password helper (saves credentials outside the tracked web folder)

## Quick Start (Windows + XAMPP)

1. Ensure XAMPP is installed at `C:\xampp` (PHP 8.2 with `pdo_mysql`, `mbstring`, and `sessions`, plus MySQL/MariaDB).
2. Double-click `outputs/Start Portfolio.cmd` to start the isolated local database and PHP server at `http://127.0.0.1:18579/`.
3. For manual Apache/MySQL setup, copy `outputs/portfolio/` into `C:\xampp\htdocs\portfolio` and import `outputs/portfolio_db.sql` into MySQL/MariaDB.
4. Keep real SMTP/OAuth keys in `credentials.local.php` outside `outputs/portfolio/` (or `%LOCALAPPDATA%\EloretaPortfolio-3A\credentials.php`) — never commit credentials to Git.
