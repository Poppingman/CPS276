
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

/* Wipe per-field messages and red outlines on the Add Contact form. */
function clearFieldErrors() {
  // [id^='error_'] means: any element whose id starts with error_
  const errorBoxes = document.querySelectorAll("[id^='error_']");
  errorBoxes.forEach((box) => {
    box.textContent = "";
  });

  const fields = document.querySelectorAll("#contactForm .form-control, #contactForm .form-select");
  fields.forEach((field) => {
    field.classList.remove("is-invalid"); // Bootstrap red outline
  });
}

/* Put PHP (or client) error messages next to the matching add-form inputs. */
function showFieldErrors(errors) {
  clearFieldErrors();
  if (!errors) {
    return;
  }

  // errors looks like { email: "Enter a valid email address." }
  for (const fieldName in errors) {
    const box = document.querySelector("#error_" + fieldName); // #error_email
    const field = document.querySelector("#" + fieldName);     // #email
    if (box) {
      box.textContent = errors[fieldName];
    }
    if (field) {
      field.classList.add("is-invalid");
    }
  }
}

function getFormData() {
  return {
    first_name: document.querySelector("#first_name").value.trim(),
    last_name: document.querySelector("#last_name").value.trim(),
    address: document.querySelector("#address").value.trim(),
    city: document.querySelector("#city").value.trim(),
    state: document.querySelector("#state").value,
    zip_code: document.querySelector("#zip_code").value.trim(),
    phone: document.querySelector("#phone").value.trim(),
    email: document.querySelector("#email").value.trim()
  };
}

async function addContact(event) {
  event.preventDefault(); // Stay on this page. Without this, the browser reloads.

  const acknowledgment = document.querySelector("#acknowledgment");
  showMessage(acknowledgment, "", false);
  clearFieldErrors();

  const payload = getFormData();

  // Always Fetch. If JS stopped on empty fields, PHP would never report
  // format errors (bad phone/email) on the same click.
  try {
    // Same Fetch POST pattern as Chapter 13. URL is now a controller.
    const response = await fetch("controllers/addContact.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json" // Tells PHP the body is JSON text
      },
      body: JSON.stringify(payload) // Object → string for the network
    });

    if (!response.ok) {
      throw new Error("Network response was not ok"); // 404/500, etc.
    }

    const data = await response.json(); // PHP json_encode → JavaScript object
    showMessage(acknowledgment, data.message, data.error);

    if (data.error) {
      showFieldErrors(data.errors); // Server-side field messages
      return;
    }

    clearFieldErrors();

    document.querySelector("#contactForm").reset();
    

  } catch (error) {
    console.error(error);
    showMessage(acknowledgment, "Could not add the contact.", true);
  }
}


const contactForm = document.querySelector("#contactForm");
if (contactForm) {
  contactForm.addEventListener("submit", addContact);
}

