# Online Application / Registration Form (HTML Version)

A static classroom web application built using **HTML, CSS, JavaScript and jQuery**. The applicant fills in the registration form, the browser checks the entered values, and JavaScript displays a formatted confirmation page after submission.

This is the separate HTML version of Assignment 2 for static hosting on Vercel. The PHP version remains in the `assignment-2-registration/` folder for PHP hosting such as InfinityFree.

## Run locally

1. Open this `assignment-2-registration-html` folder in Visual Studio Code.
2. Open `index.html` in a browser, or use the VS Code Live Server extension.
3. Fill in the registration form and select **Submit Registration**.
4. The browser validates the required fields and displays the confirmation page.

jQuery is loaded from the official CDN. An internet connection is required for the phone-number filter, character counter and submit interaction.

## Host on Vercel

This version uses only static HTML, CSS and JavaScript, so it can be hosted on Vercel.

1. Sign in to [Vercel](https://vercel.com/) and select **Add New → Project**.
2. Import the `varshithgm/Assignmentwt` GitHub repository.
3. In the project configuration, set **Root Directory** to `assignment-2-registration-html`.
4. Select **Other** as the Framework Preset.
5. Leave the Build Command and Output Directory empty.
6. Deploy the project. Vercel will serve `index.html` from this folder.
7. Open the Vercel URL and test the registration form.

If a Vercel project is already connected to the PHP folder, create a separate Vercel project for this HTML version and choose the new Root Directory.

## Project files

- `index.html` — registration form and confirmation page.
- `css/style.css` — page layout, form and confirmation-table styling.
- `js/registration.js` — jQuery phone filter, character counter, browser validation and confirmation display.

## Important note

This is a **front-end demonstration only**. Validation happens in the browser; there is no PHP or other server-side validation, database, email sending or application storage. The confirmation page displays the values entered in the current browser session. Do not enter real sensitive personal details in this classroom demo.

For the server-side PHP implementation, use the separate [PHP Assignment 2 folder](../assignment-2-registration/).
