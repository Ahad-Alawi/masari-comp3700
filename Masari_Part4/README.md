# Masari - COMP3700 Part IV

Masari is a website that helps students explore university majors and possible careers in Oman.

In Part IV, I added PHP and MySQL to the website from Part III. I also kept the Bootstrap design and JavaScript features.

## How to Run

1. Start Apache and MySQL using MAMP.
2. Copy the `Masari_Part4` folder to `/Applications/MAMP/htdocs/`.
3. Open phpMyAdmin and import `database.sql`.
4. Check the database connection in `db.php`.
5. Open `http://localhost:8888/Masari_Part4/` in the browser.

## Database

I used three MySQL tables:

- `majors` - stores major names, fields and descriptions.
- `careers` - stores career names, skills and courses.
- `employment` - stores sample employment data for different majors.

The SQL file includes at least five records for each table.

## Part IV Features

- JavaScript validation for the Register and Feedback forms.
- PHP form processing using `process.php`.
- Search for majors, careers and employment data using MySQL.
- Add new records using SQL INSERT.
- Edit career information using SQL UPDATE.
- A PHP `Career` class with an array of objects.
- Three JavaScript object types related to the database tables.

## Other Features

I kept the main features from Part III, including the game, calculator, comparison page, homepage slideshow and live clock.

## Notes

- The employment numbers are sample data, not official statistics.
- Login and registration are demos only. They do not create real accounts.
- PHP and MySQL are needed to run the database features.
