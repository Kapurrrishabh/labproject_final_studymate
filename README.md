# StudyMate JIIT

A website where students of Jaypee Institute of Information Technology (JIIT) find study material by semester, subject and chapter: videos, tutorials, slides and previous-year questions. It is a PHP and MySQL lab project from November 2024.

An earlier version without a database is in [labproject_studymat_jiit](https://github.com/Kapurrrishabh/labproject_studymat_jiit).

## Features

- Landing page, sign-up and login
- Home page with courses and subjects
- Computer Science page by semester. The chapters of Physics 1 come from the database
- A page per chapter with videos, tutorials, slides and previous-year questions, loaded without leaving the page
- A form to add new videos, tutorials and PDFs

**Stack:** PHP, MySQL or MariaDB, JavaScript, Bootstrap 5

## Run it

You need [XAMPP](https://www.apachefriends.org), or any setup with Apache, PHP 8 and MySQL.

1. Clone the repository into XAMPP's `htdocs` folder (on a Mac `/Applications/XAMPP/xamppfiles/htdocs`):

   ```bash
   git clone https://github.com/Kapurrrishabh/labproject_final_studymate.git studymatejiit
   ```

2. Start Apache and MySQL in XAMPP.
3. Open http://localhost/phpmyadmin and create a database called `studymatejiit`.
4. In the file `strudymatejiit(database)`, delete line 127, which is only dashes. MySQL does not accept it as a comment. Then import the file.
5. Open http://localhost/studymatejiit/landingpage/ and create an account.

The pages connect as `root` without a password, which is XAMPP's default. If yours is different, change it in `partials/dbconnect.php`, `signin/index.php`, `sem1/physics1/resource.php` and the PHP files in `resources/`.

## Structure

```
landingpage/     first page
signin/          sign-up and login
homepage/        courses and subjects
CSE/             Computer Science by semester
resources/       chapter pages, and adding resources
sem1/physics1/   older version of the chapter page
partials/        database connection and shared header
uploads/pdf/     uploaded slides
strudymatejiit(database)   database tables and sample data
```

## Known issues

- **Do not put this online as it is.** Passwords are stored as plain text, and some queries insert user input directly, which allows SQL injection. Use `password_hash()` and prepared statements first.
- Login saves the user in `$_SERVER` instead of `$_SESSION`, so other pages do not know who is logged in.
- PDF upload fails, because `add_resource.php` reads `temp_name` instead of `tmp_name`. PDF links also point to a folder called `labproject/`.
- Only Physics 1 is connected to the database.
