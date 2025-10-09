function validateSpecializationForm()
{
  let valid = true;

  document.getElementById("specilization_error").innerText = "";
  const val = document.getElementById("specilization").value.trim();

  if (val === "" || val.length < 3 || val.length > 100) {
    document.getElementById("specilization_error").innerText =
      "Specialization is required (3–100 chars).";
    valid = false;
  }
  return valid;
}
