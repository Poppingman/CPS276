
function showMessage(element, text, isError) {
  if (!element) {
    return; // Wrong page, or the id is missing in the HTML.
  }
  element.textContent = text; // text, not HTML, so user data cannot inject tags
  element.classList.remove("text-danger", "text-success");
  if (text === "") {
    return; // Clear the line without adding a color class.
  }
  element.classList.add(isError ? "text-danger" : "text-success");
}

function getFormData() {
  return {
    email: document.querySelector("#email").value.trim(),
    password: document.querySelector("#password").value
  };
}

/* Form submit on the Add Contact page. */
async function login(event) {
  event.preventDefault(); // Stay on this page. Without this, the browser reloads.

  const acknowledgment = document.querySelector("#acknowledgment");
  showMessage(acknowledgment, "", false);

  const payload = getFormData();

  // Always Fetch. If JS stopped on empty fields, PHP would never report
  // format errors (bad phone/email) on the same click.
  try {
    // Same Fetch POST pattern as Chapter 13. URL is now a controller.
    const response = await fetch("controllers/loginProc.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json" // Tells PHP the body is JSON text
      },
      body: JSON.stringify(payload) // Object → string for the network
    });

    if (!response.ok) {
      throw new Error("Network response was not ok"); // 404/500, etc.
    }
    const data = await response.json();

    if (data.error) {
        showMessage(acknowledgment, data.message, true);
        return;
    }

    window.location.href = "index.php?page=welcome";
    // Success leaves the typed values in the form so you can see what was sent.
    // You could empty the inputs here if you want a blank form for the next contact.

  } catch (error) {
    showMessage(acknowledgment, "Could not log in.", true);
  }
}

const loginForm = document.querySelector("#loginForm");
if (loginForm) {
  loginForm.addEventListener("submit", login);
}
