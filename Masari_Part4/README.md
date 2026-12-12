# Masari - COMP3700 Part IV

This version adds a MySQL database and PHP form processing to the Part III Bootstrap website.

## Run locally (PHP + MySQL required)
1. Start Apache and MySQL in MAMP.
2. Put this folder inside `/Applications/MAMP/htdocs/`.
3. Open phpMyAdmin, choose **Import**, and import `database.sql`.
4. Check the MySQL settings in `db.php`. For MAMP: host `127.0.0.1`, username `root`, password `root`, port `8889`, database `masari`.
5. Open `http://localhost:8888/Masari_Part4/index.html` from the browser. Do not open files by double-clicking.
6. Test `majors.php`, `careers.php`, `trends.php`, and `edit_career.php` through the Careers table.

## Database tables
- `majors` (six sample records)
- `careers` (six sample records)
- `employment` (five sample records; figures are not real Oman employment statistics)

## Assignment features
- JavaScript validation: Register and Questionnaire use two commented functions in `js/validation4.js`.
- PHP: other forms submit to `process.php`, which prints the submitted values in an XHTML-style table and retrieves majors from MySQL.
- MySQL SELECT/search: `majors.php`, `careers.php`, `trends.php`.
- INSERT: Add Major, Add Career and Add Employment.
- UPDATE: edit a career's short course using `edit_career.php`.
- PHP class and object array: `career_class.php`, used in `careers.php`.
- Part III features (home gallery, clock, game) are retained.

## Important
- **Cloudflare Workers static hosting cannot execute this ordinary PHP/MySQL website.** Use a local PHP/MySQL environment or separate PHP/MySQL-capable hosting for Part IV.
- Account forms are coursework demonstrations, not real authentication. Do not use real passwords.
- PHP and MySQL must be running for server-side functions. The database is not included as a running service.
- For the final report, take real screenshots of the MySQL populated tables, form validation errors, PHP result pages, search, insert, update, and GitHub commits after testing.

## Part III features kept
- Compare Majors shows a simple preview and also submits to PHP.
- Calculator shows a JavaScript estimate or sends the form to PHP.
- The skills list and sample employment sector table are kept from Part III.
