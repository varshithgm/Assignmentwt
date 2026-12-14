function escapeHtml(value) {
  return String(value ?? "").replace(/[&<>"']/g, (character) => ({
    "&": "&amp;",
    "<": "&lt;",
    ">": "&gt;",
    '"': "&quot;",
    "'": "&#39;"
  })[character]);
}

function getFormFields(body = {}) {
  const allowed = ["full_name", "usn", "email", "phone", "dob", "course", "gender", "address"];
  const fields = {};
  for (const key of allowed) {
    const value = body[key];
    fields[key] = (Array.isArray(value) ? value[0] : value ?? "").toString().trim();
  }
  return fields;
}

function renderPage({ title, message, content, cssPath, homePath }) {
  return `<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>${escapeHtml(title)}</title>
<link rel="stylesheet" href="${cssPath}">
</head>
<body>
<main class="container">
  <h1>Student Registration Form</h1>
  <section class="panel">
    <h2>${escapeHtml(title)}</h2>
    <p>${escapeHtml(message)}</p>
    ${content}
    <a href="${homePath}">Back to Registration Form</a>
  </section>
</main>
</body>
</html>`;
}

module.exports = async function handler(req, res) {
  if (req.method !== "POST") {
    res.setHeader("Allow", "POST");
    res.statusCode = 405;
    return res.end("Method Not Allowed");
  }

  const requestUrl = new URL(req.url, `https://${req.headers.host || "localhost"}`);
  const basePath = requestUrl.pathname.replace(/\/api\/register\/?$/, "");
  const prefix = basePath === "/" ? "" : basePath;
  const cssPath = `${prefix}/css/style.css`;
  const homePath = `${prefix}/`;

  const fields = getFormFields(req.body);
  const errors = [];

  if (!fields.full_name) errors.push("Enter your full name.");
  if (!fields.usn) errors.push("Enter your USN.");
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(fields.email)) errors.push("Enter a valid email address.");
  if (!/^\d{10}$/.test(fields.phone)) errors.push("Enter a valid 10-digit phone number.");
  if (!/^\d{4}-\d{2}-\d{2}$/.test(fields.dob) || Number.isNaN(Date.parse(fields.dob))) {
    errors.push("Select a valid date of birth.");
  }
  if (!["Computer Science", "Information Science", "Electronics", "Other"].includes(fields.course)) {
    errors.push("Select a course.");
  }
  if (!["Male", "Female", "Other"].includes(fields.gender)) errors.push("Select a gender.");
  if (!fields.address) errors.push("Enter your address.");

  if (errors.length) {
    const errorList = errors.map((error) => `<li>${escapeHtml(error)}</li>`).join("");
    const page = renderPage({
      title: "Please Correct the Form",
      message: "Some information is missing or invalid:",
      content: `<div class="error"><ul>${errorList}</ul></div>`,
      cssPath,
      homePath
    });
    res.statusCode = 400;
    res.setHeader("Content-Type", "text/html; charset=utf-8");
    return res.end(page);
  }

  const labels = {
    full_name: "Full Name",
    usn: "USN",
    email: "Email",
    phone: "Phone",
    dob: "Date of Birth",
    course: "Course",
    gender: "Gender",
    address: "Address"
  };
  const rows = Object.entries(labels).map(([key, label]) =>
    `<tr><th>${label}</th><td>${escapeHtml(fields[key]).replace(/\n/g, "<br>")}</td></tr>`
  ).join("");

  const page = renderPage({
    title: "Registration Successful",
    message: `Thank you, ${fields.full_name}. Your details are shown below.`,
    content: `<table><tbody>${rows}</tbody></table>`,
    cssPath,
    homePath
  });

  res.setHeader("Cache-Control", "no-store");
  res.statusCode = 200;
  res.setHeader("Content-Type", "text/html; charset=utf-8");
  return res.end(page);
};
