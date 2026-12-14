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


function showRowFieldErrors(tr, errors) {
  const inputs = tr.querySelectorAll("input[type='text']");
  inputs.forEach((input) => {
    input.classList.remove("is-invalid");
  });

  if (!errors) {
    return;
  }

  for (const fieldName in errors) {
    const field = tr.querySelector("input[name='" + fieldName + "']");
    if (field) {
      field.classList.add("is-invalid");
    }
  }
}


/* Read one table row's inputs plus the contact id stored on the <tr>. */
function getRowData(tr) {
  return {
    id: tr.dataset.id, // set in renderContacts from contact.id
    first_name: tr.querySelector("input[name='first_name']").value.trim(),
    last_name: tr.querySelector("input[name='last_name']").value.trim(),
    city: tr.querySelector("input[name='city']").value.trim(),
    address: tr.querySelector("input[name='address']").value.trim(),
    state: tr.querySelector("input[name='state']").value.trim(),
    zip_code: tr.querySelector("input[name='zip_code']").value.trim(),
    phone: tr.querySelector("input[name='phone']").value.trim(),
    email: tr.querySelector("input[name='email']").value.trim()
  };
}


/* Build one read-only table cell. textContent is safe for user data. */
function createTextCell(value) {
  const td = document.createElement("td");
  td.textContent = value;
  return td;
}

/* Build one editable <input type="text"> cell. value is shown; name matches the JSON key. */
function createInputCell(name, value) {
  const td = document.createElement("td");
  const input = document.createElement("input");
  input.type = "text";
  input.classList.add("form-control");
  input.name = name;
  input.value = value; // assigning .value is safe (not innerHTML)
  td.append(input);
  return td;
}

/* Build a table cell that holds an Update or Delete button. */
function createButtonCell(label, className, buttonClass) {
  const td = document.createElement("td");
  const button = document.createElement("button");
  button.type = "button"; // type=button so it does not submit a form
  button.textContent = label;
  button.classList.add("btn", "btn-sm", buttonClass, className);
  td.append(button);
  return td;
}

/* Build table rows from the JSON contacts array.
   data-mode="list"   → plain text (List Contacts page)
   data-mode="update" → inputs + Update/Delete (Update/Delete page)
*/
function renderContacts(contacts) {
  const tbody = document.querySelector("#contactsTableBody");
  const panel = document.querySelector("#contactsPanel");
  const listMessage = document.querySelector("#listMessage");
  const table = document.querySelector("#contactsTable");
  const editable = table && table.dataset.mode === "update";

  tbody.innerHTML = ""; // Clear old rows so a second load does not duplicate them.

  if (!contacts || contacts.length === 0) {
    showMessage(listMessage, "There are no records to display", false);
    if (panel) {
      panel.classList.add("d-none"); // Hide the empty table
    }
    return;
  }

  if (panel) {
    panel.classList.remove("d-none");
  }

  contacts.forEach((contact) => {
    const tr = document.createElement("tr");
    tr.dataset.id = contact.id; // used on the update/delete page

    if (editable) {
      tr.append(createInputCell("first_name", contact.first_name));
      tr.append(createInputCell("last_name", contact.last_name));
      tr.append(createInputCell("address", contact.address));
      tr.append(createInputCell("city", contact.city));
      tr.append(createInputCell("state", contact.state));
      tr.append(createInputCell("zip_code", contact.zip_code));
      tr.append(createInputCell("phone", contact.phone));
      tr.append(createInputCell("email", contact.email));
      tr.append(createButtonCell("Update", "update-btn", "btn-primary"));
      tr.append(createButtonCell("Delete", "delete-btn", "btn-danger"));
    } else {
      tr.append(createTextCell(contact.first_name));
      tr.append(createTextCell(contact.last_name));
      tr.append(createTextCell(contact.address));
      tr.append(createTextCell(contact.city));
      tr.append(createTextCell(contact.state));
      tr.append(createTextCell(contact.zip_code));
      tr.append(createTextCell(contact.phone));
      tr.append(createTextCell(contact.email));
    }

    tbody.append(tr);
  });
}

/* Fetch GET — load every contact when List or Update/Delete opens, and after update/delete.
   keepMessage true means: refresh the rows but leave the success/error sentence in place.
*/
async function loadContacts(keepMessage) {
  const listMessage = document.querySelector("#listMessage");
  if (!keepMessage) {
    showMessage(listMessage, "Loading contacts...", false);
  }

  try {
    // GET is the default Fetch method, so no method/body is needed.
    const response = await fetch("controllers/listContacts.php");
    if (!response.ok) {
      throw new Error("Network response was not ok");
    }

    const data = await response.json();
    if (data.error) {
      showMessage(listMessage, data.message, true);
      return;
    }

    if (!keepMessage) {
      showMessage(listMessage, "", false);
    }
    renderContacts(data.contacts); // Must be data.contacts (the JSON contract key)
  } catch (error) {
    console.error(error);
    showMessage(listMessage, "Could not load contacts.", true);
  }
}

/* Update button on one row: Fetch POST so PHP can check every field, then refresh the table. */
async function updateContact(tr) {
  const listMessage = document.querySelector("#listMessage");
  showRowFieldErrors(tr, {});

  const payload = getRowData(tr);

  // Always Fetch so PHP can flag blank fields and bad formats together.
  try {
    const response = await fetch("controllers/updateContact.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json"
      },
      body: JSON.stringify(payload)
    });

    if (!response.ok) {
      throw new Error("Network response was not ok");
    }

    const data = await response.json();
    if (data.error) {
      showRowFieldErrors(tr, data.errors);
      showMessage(listMessage, data.message, true);
      return; // Keep the user's typed values; do not rebuild the table yet.
    }

    await loadContacts(true); // Rebuild rows from MySQL
    showMessage(listMessage, data.message, false); // "Contact updated successfully"
  } catch (error) {
    console.error(error);
    showMessage(listMessage, "Could not update the contact.", true);
  }
}

/* Delete button on one row: Fetch POST that row's id, then refresh the table. */
async function deleteContact(tr) {
  const listMessage = document.querySelector("#listMessage");
  const id = tr.dataset.id;

  try {
    const response = await fetch("controllers/deleteContact.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json"
      },
      body: JSON.stringify({ id: id }) // one id, not an array
    });

    if (!response.ok) {
      throw new Error("Network response was not ok");
    }

    const data = await response.json();
    if (data.error) {
      showMessage(listMessage, data.message, true);
      return;
    }

    await loadContacts(true);
    showMessage(listMessage, data.message, false); // "Contact deleted successfully"
  } catch (error) {
    console.error(error);
    showMessage(listMessage, "Could not delete the contact.", true);
  }
}

/*
  Event delegation: one listener on the tbody handles every Update/Delete button,
  including buttons created later by renderContacts().
*/
function handleRowAction(event) {
  const button = event.target;
  const tr = button.closest("tr");
  if (!tr) {
    return;
  }

  if (button.classList.contains("update-btn")) {
    updateContact(tr);
  }

  if (button.classList.contains("delete-btn")) {
    deleteContact(tr);
  }
}

const contactsTableBody = document.querySelector("#contactsTableBody");
const contactsTable = document.querySelector("#contactsTable");
if (contactsTableBody) {
  // Only the update/delete page has buttons to click.
  if (contactsTable && contactsTable.dataset.mode === "update") {
    contactsTableBody.addEventListener("click", handleRowAction);
  }
  loadContacts(); // Fill the table as soon as this page loads
}