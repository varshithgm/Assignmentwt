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

## Assignment 2 — Online Student Registration Form

**Folder:** `assignment-2-registration/`

- `index.html` — student registration form
- `api/register.js` — server-side validation and formatted confirmation response using a Vercel Node.js Function
- `css/style.css` — form and result styling
- `js/registration.js` — jQuery interactions and client-side behaviour

**Technologies:** HTML, CSS, JavaScript, jQuery and Node.js (Vercel Function).

The form checks the submitted details and displays a formatted confirmation page. Like the original PHP version, it does not save registrations to a database.

### Deploy Assignment 2 on Vercel

1. Import this GitHub repository into Vercel.
2. In the Vercel project settings, set **Root Directory** to `assignment-2-registration`.
3. Keep the framework preset as **Other** and leave the build command and output directory empty.
4. Deploy. Vercel serves `index.html` as the page and `api/register.js` as the `/api/register` serverless endpoint.

If the Vercel project already exists, update its Root Directory to `assignment-2-registration` before redeploying.

## Run locally

Assignment 1 can be opened directly from `assignment-1-resume-biodata/index.html`.

Assignment 2 needs a Node.js serverless-function environment to process submissions. The static HTML file can be previewed locally, but its submission endpoint will only work after deploying to Vercel or running it with the Vercel CLI.

## Viva points

- **HTML:** structures pages, navigation, tables and form controls.
- **CSS:** styles the layout, typography, forms and tables.
- **JavaScript:** adds browser-side interactions and phone-number input filtering.
- **jQuery:** simplifies event handling and DOM interaction.
- **Node.js Function:** receives form data, validates it on the server, and returns the formatted result page.

## Before submission

Review the educational details and project descriptions to make sure they are accurate. The SSLC school and passing-year rows are intentionally omitted as requested. The resume and bio-data pages use the personal details supplied for this assignment.
