# Online Application / Registration Form

A basic classroom web application built using **HTML, CSS, JavaScript, jQuery and PHP**. The applicant fills in the student registration form. PHP validates the submitted information and displays a formatted confirmation page after a successful submission.

## Run locally

1. Install PHP on your computer.
2. Open PowerShell or a terminal in this `assignment-2-registration` folder.
3. Start the PHP development server:

   ```bash
   php -S localhost:8000
   ```

4. Open [http://localhost:8000](http://localhost:8000) in your browser.
5. Fill in the form and select **Submit Registration**.

PHP is required. Opening `index.php` directly as a file will not process the form. jQuery is loaded from the official CDN, so the browser needs an internet connection for the phone-number input filter and submit confirmation. PHP also validates the submitted values on the server.

## Host online

GitHub Pages only serves static files and does not execute PHP. Use a PHP-capable host instead. For example, [InfinityFree](https://www.infinityfree.com/) advertises PHP hosting and supports uploading a site using its online File Manager or FTP.

1. Create a PHP hosting account and a website or subdomain in the hosting control panel.
2. Open the website's File Manager and its web root, commonly named `htdocs` or `public_html`.
3. Upload the contents of this Assignment 2 folder into that web root. Keep the following structure:

   ```text
   web root/
     index.php
     css/
       style.css
     js/
       registration.js
   ```

4. Open the website address assigned by the host. The host should load `index.php` as the home page.
5. Submit sample information and check that the confirmation page displays the submitted details.

## Project files

- `index.php` — displays the registration form, validates submitted values with PHP, and prints the confirmation page.
- `css/style.css` — styles the registration form, validation messages and confirmation table.
- `js/registration.js` — uses jQuery to filter the phone number to 10 digits and asks for confirmation before submitting.

## Notes

This sample only displays a successful submission on screen. It does **not** save applications, send email or connect to a database. Avoid entering real sensitive personal details in a classroom demonstration.
