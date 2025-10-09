
function validatePatientSearchForm() 
{
  let valid = true;

  document.querySelectorAll("#patientSearchForm span[id$='_error']").forEach(el => el.innerText = "");

  const patientId = document.getElementById("patient_id").value.trim();

  if (patientId === "" || isNaN(patientId) || parseInt(patientId) <= 0) {
    document.getElementById("patient_id_error").innerText = "Enter a valid Patient ID (positive number).";
    valid = false;
  }

  return valid;
}
