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
  const inputs = tr.querySelectorAll("input[type='text'], select");
  inputs.forEach((input) => {
    input.classList.remove("is-invalid");
  });

  if (!errors) {
    return;
  }

  for (const fieldName in errors) {
    const field = tr.querySelector("[name='" + fieldName + "']");
    if (field) {
      field.classList.add("is-invalid");
    }
  }
}


/* Read one table row's inputs plus the admin id stored on the <tr>. */
function getRowData(tr) {
  return {
    id: tr.dataset.id, // set in renderAdmins from admin.id
    first_name: tr.querySelector("input[name='first_name']").value.trim(),
    last_name: tr.querySelector("input[name='last_name']").value.trim(),
    email: tr.querySelector("input[name='email']").value.trim(),
    status: tr.querySelector("select[name='status']").value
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
function createStatusCell(value) {
  const td = document.createElement("td");
  const select = document.createElement("select");
  select.classList.add("form-select");
  select.name = "status";

  ["staff", "admin"].forEach((status) => {
    const option = document.createElement("option");
    option.value = status;
    option.textContent = status;
    select.append(option);
  });

  select.value = value;
  td.append(select);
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

/* Build table rows from the JSON admins array.
   data-mode="list"   → plain text (List Admins page)
   data-mode="update" → inputs + Update/Delete (Update/Delete page)
*/
function renderAdmins(admins) {
  const tbody = document.querySelector("#adminsTableBody");
  const panel = document.querySelector("#adminsPanel");
  const listMessage = document.querySelector("#listMessage");
  const table = document.querySelector("#adminsTable");
  const editable = table && table.dataset.mode === "update";

  tbody.innerHTML = ""; // Clear old rows so a second load does not duplicate them.

  if (!admins || admins.length === 0) {
    showMessage(listMessage, "There are no records to display", false);
    if (panel) {
      panel.classList.add("d-none"); // Hide the empty table
    }
    return;
  }

  if (panel) {
    panel.classList.remove("d-none");
  }

  admins.forEach((admin) => {
    const tr = document.createElement("tr");
    tr.dataset.id = admin.id; // used on the update/delete page

    if (editable) {
      tr.append(createInputCell("first_name", admin.first_name));
      tr.append(createInputCell("last_name", admin.last_name));
      tr.append(createInputCell("email", admin.email));
      tr.append(createStatusCell(admin.status));
      tr.append(createButtonCell("Update", "update-btn", "btn-primary"));
      tr.append(createButtonCell("Delete", "delete-btn", "btn-danger"));
    } else {
      tr.append(createTextCell(admin.first_name));
      tr.append(createTextCell(admin.last_name));
      tr.append(createTextCell(admin.email));
      tr.append(createTextCell(admin.status));
    }

    tbody.append(tr);
  });
}

/* Fetch GET — load every admin when List or Update/Delete opens, and after update/delete.
   keepMessage true means: refresh the rows but leave the success/error sentence in place.
*/
async function loadAdmins(keepMessage) {
  const listMessage = document.querySelector("#listMessage");
  if (!keepMessage) {
    showMessage(listMessage, "Loading admins...", false);
  }

  try {
    // GET is the default Fetch method, so no method/body is needed.
    const response = await fetch("controllers/listAdmins.php");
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
    renderAdmins(data.admins); // Must be data.admins (the JSON contract key)
  } catch (error) {
    console.error(error);
    showMessage(listMessage, "Could not load admins.", true);
  }
}

/* Update button on one row: Fetch POST so PHP can check every field, then refresh the table. */
async function updateAdmin(tr) {
  const listMessage = document.querySelector("#listMessage");
  showRowFieldErrors(tr, {});

  const payload = getRowData(tr);

  // Always Fetch so PHP can flag blank fields and bad formats together.
  try {
    const response = await fetch("controllers/updateAdmin.php", {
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

    await loadAdmins(true); // Rebuild rows from MySQL
    showMessage(listMessage, data.message, false); // "Admin updated successfully"
  } catch (error) {
    console.error(error);
    showMessage(listMessage, "Could not update the admin.", true);
  }
}

/* Delete button on one row: Fetch POST that row's id, then refresh the table. */
async function deleteAdmin(tr) {
  const listMessage = document.querySelector("#listMessage");
  const id = tr.dataset.id;

  try {
    const response = await fetch("controllers/deleteAdmin.php", {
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

    await loadAdmins(true);
    showMessage(listMessage, data.message, false); // "Admin deleted successfully"
  } catch (error) {
    console.error(error);
    showMessage(listMessage, "Could not delete the admin.", true);
  }
}

/*
  Event delegation: one listener on the tbody handles every Update/Delete button,
  including buttons created later by renderadmins().
*/
function handleRowAction(event) {
  const button = event.target;
  const tr = button.closest("tr");
  if (!tr) {
    return;
  }

  if (button.classList.contains("update-btn")) {
    updateAdmin(tr);
  }

  if (button.classList.contains("delete-btn")) {
    deleteAdmin(tr);
  }
}

const adminsTableBody = document.querySelector("#adminsTableBody");
const adminsTable = document.querySelector("#adminsTable");
if (adminsTableBody) {
  // Only the update/delete page has buttons to click.
  if (adminsTable && adminsTable.dataset.mode === "update") {
    adminsTableBody.addEventListener("click", handleRowAction);
  }
  loadAdmins(); // Fill the table as soon as this page loads
}