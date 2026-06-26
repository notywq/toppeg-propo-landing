const form = document.querySelector("#lead-form");
const statusNode = document.querySelector("#form-status");

async function submitLeadToBaserow(payload) {
  /*
    BASEROW INTEGRATION BLACKBOX
    Replace this stub once the self-hosted Baserow deployment is ready.
    Suggested shape:
      - POST to a backend endpoint owned by this site.
      - Keep Baserow API tokens server-side only.
      - Map payload fields to the final Baserow table column names.
  */
  console.info("Pending Baserow integration:", payload);
}

function getLeadPayload(formData) {
  return {
    firstName: String(formData.get("firstName") ?? "").trim(),
    lastName: String(formData.get("lastName") ?? "").trim(),
    email: String(formData.get("email") ?? "").trim(),
    mobile: String(formData.get("mobile") ?? "").trim(),
    submittedAt: new Date().toISOString(),
  };
}

function setStatus(message) {
  if (statusNode) {
    statusNode.textContent = message;
  }
}

form?.addEventListener("submit", async (event) => {
  event.preventDefault();

  const submitButton = form.querySelector("button[type='submit']");
  const payload = getLeadPayload(new FormData(form));

  submitButton?.setAttribute("disabled", "true");
  setStatus("Saving your reservation...");

  try {
    await submitLeadToBaserow(payload);
    form.reset();
    setStatus("Reservation received. Baserow connection will be plugged in next.");
  } catch {
    setStatus("We could not submit the form yet. Please try again.");
  } finally {
    submitButton?.removeAttribute("disabled");
  }
});
