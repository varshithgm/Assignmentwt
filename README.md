# Web Technology Assignments

**Student:** Varshith GM  
**USN:** 1BI24CS234

This repository contains two Web Technology programming assignments.

## Assignment 1 — Resume and Bio-data Website

**Folder:** `assignment-1-resume-biodata/`

A three-page website with:
- `index.html` — home page
- `resume.html` — resume, education, technical skills and academic projects
- `biodata.html` — personal information, education, hobbies and declaration
- `css/style.css` — common styling
- `js/script.js` — jQuery and JavaScript interactions

**Technologies:** HTML, CSS, JavaScript and jQuery.

## Assignment 2 — Online Student Registration Form (PHP)

**Folder:** `assignment-2-registration/`

- `index.php` — registration form, PHP server-side validation and formatted confirmation page
- `css/style.css` — form and result styling
- `js/registration.js` — jQuery phone-number filtering and submit confirmation

**Technologies:** HTML, CSS, JavaScript, jQuery and PHP.

The form validates the submitted details on the server and displays the information in a confirmation table. It does not save registrations to a database because database storage is not required for this assignment.

## Deploy on InfinityFree

1. Create your InfinityFree hosting account and website/subdomain.
2. Open the website's `htdocs` folder using File Manager or FTP.
3. Upload the two assignment folders and the root `index.html` file into `htdocs`. Keep the folder names unchanged.
4. The uploaded structure should look like this:

   ```text
   htdocs/
     index.html
     assignment-1-resume-biodata/
       index.html
       resume.html
       biodata.html
       css/style.css
       js/script.js
     assignment-2-registration/
       index.php
       css/style.css
       js/registration.js
   ```

5. Open your website root to see both assignments.
6. Open `https://YOUR-SUBDOMAIN/assignment-2-registration/` to test the PHP registration form.
7. Submit sample information. Confirm that valid details appear in the confirmation table and invalid details produce validation messages.

**Important:** Assignment 2 must be hosted on a PHP-enabled server. It will not process the form by opening the PHP file directly from your computer or by using a static-only host. Test with sample information rather than real personal information.

## Run locally

- Assignment 1: open `assignment-1-resume-biodata/index.html` in a browser.
- Assignment 2: run it through XAMPP (start Apache and place the repository folder inside `htdocs`) or use the PHP built-in server from inside `assignment-2-registration` with `php -S localhost:8000`.

## Viva points

- **HTML:** structures pages, navigation, tables and form controls.
- **CSS:** styles the layout, typography, forms and tables.
- **JavaScript:** adds browser-side interaction and phone-number input filtering.
- **jQuery:** simplifies event handling and DOM interaction.
- **PHP:** runs on the server, receives form data through `POST`, validates it and displays the submitted details.

## Before submission

Review the educational details and project descriptions to make sure they are accurate. The SSLC school and passing-year rows are intentionally omitted as requested. The resume and bio-data pages use the personal details supplied for this assignment.
