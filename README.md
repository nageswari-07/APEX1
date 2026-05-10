# Task 1 Project: Foundation & Environment Setup

This is a complete Task 1 web development foundation project. It demonstrates environment setup, Git/GitHub workflow, HTML5, CSS3, JavaScript, PHP, MySQL, phpMyAdmin, forms, tables, and multimedia.

## Project Features

- Responsive portfolio-style landing page.
- Semantic HTML5 structure: `header`, `nav`, `main`, `section`, `article`, `aside`, and `footer`.
- HTML form with input, select, textarea, radio buttons, and checkbox.
- HTML table using `thead`, `tbody`, and `tfoot`.
- Multimedia examples with video, audio, and YouTube iframe.
- CSS examples for external CSS, internal CSS, and inline CSS.
- CSS Grid, Flexbox, colors, shadows, borders, gradients, transitions, and media queries.
- JavaScript variables, arrays, loops, DOM manipulation, events, checklist progress, and form validation.
- PHP `hello.php` page to test PHP installation.
- PHP contact form handler using `$_POST`.
- MySQL database script and contact records viewer.

## Files

- `index.html` - Main Task 1 website.
- `assets/css/style.css` - External CSS stylesheet.
- `assets/js/script.js` - JavaScript interactions and validation.
- `php/hello.php` - PHP installation test page.
- `php/db_connect.php` - MySQL connection and table setup.
- `php/contact.php` - Contact form POST handler.
- `php/view_contacts.php` - Displays saved contact records.
- `database.sql` - Database and table import script for phpMyAdmin.

## Run as Static Website

Open `index.html` directly in a browser to view the HTML, CSS, JavaScript, table, form, and multimedia sections.

The PHP/MySQL form saving feature requires XAMPP, WAMP, or LAMP.

## Run With XAMPP

1. Install XAMPP.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Copy this folder to:

   ```text
   C:\xampp\htdocs\Task1
   ```

4. Open phpMyAdmin:

   ```text
   http://localhost/phpmyadmin
   ```

5. Import `database.sql`.
6. Open the project:

   ```text
   http://localhost/Task1/index.html
   ```

7. Test PHP:

   ```text
   http://localhost/Task1/php/hello.php
   ```

8. Submit the contact form and view saved records:

   ```text
   http://localhost/Task1/php/view_contacts.php
   ```

## Git & GitHub Commands

Use these commands inside the project folder:

```bash
git init
git add .
git commit -m "Initial Task 1 foundation project"
git branch -M main
git remote add origin https://github.com/nageswari-07
git push -u origin main
```

Continue with small commits:

```bash
git pull
git add .
git commit -m "Improve Task 1 sections"
git push
```

## Demo Video Script

Hello, my name is Nageswari Pagidi. This is my Task 1 project on Foundation and Environment Setup.

In this task, I installed and configured a local development environment using XAMPP for Apache, PHP, MySQL, and phpMyAdmin. I used VS Code for coding, Git for version control, and GitHub for publishing the project.

The website uses semantic HTML5 tags, forms, tables, multimedia elements, and an iframe. The CSS file demonstrates external CSS, Flexbox, Grid, shadows, gradients, transitions, borders, and media queries. There is also a small internal CSS example and an inline CSS example.

The JavaScript file demonstrates arrays, loops, DOM manipulation, event handling, an interactive setup checklist, and contact form validation.

For PHP, I created a `hello.php` page to confirm PHP is working. I also created a contact form handler using `$_POST`. For MySQL, I created a contacts table that can be imported through phpMyAdmin, and the saved contacts can be viewed using `view_contacts.php`.

This completes the Task 1 deliverable: a complete foundation project with frontend, PHP, MySQL, Git, and GitHub practice.

## Submission Checklist

- Portfolio website completed.
- HTML, CSS, and JavaScript separated into proper files.
- PHP test file included.
- MySQL database script included.
- phpMyAdmin import instructions included.
- GitHub repository created and pushed.
- At least 10 commits added.
- Demo video recorded for around 5 minutes.
