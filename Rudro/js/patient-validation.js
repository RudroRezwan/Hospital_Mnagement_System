function validatePatientForm()
{
  let valid = true;

  document.querySelectorAll("#patientForm span[id$='_error']").forEach(el => el.innerText = "");

  const Docid         = document.getElementById("Docid").value.trim();
  const PatientName   = document.getElementById("PatientName").value.trim();
  const PatientContno = document.getElementById("PatientContno").value.trim();
  const PatientEmail  = document.getElementById("PatientEmail").value.trim();
  const PatientGender = document.getElementById("PatientGender").value.trim();
  const PatientAdd    = document.getElementById("PatientAdd").value.trim();
  const PatientAge    = document.getElementById("PatientAge").value.trim();
  const PatientMedhis = document.getElementById("PatientMedhis").value.trim();
  const patientImg    = document.getElementById("patient_img").value.trim();

  if (Docid === "" || isNaN(Docid)) {
    document.getElementById("Docid_error").innerText = "Doctor ID must be numeric";
    valid = false;
  }
  if (PatientName === "") {
    document.getElementById("PatientName_error").innerText = "Patient name is required";
    valid = false;
  }
  if (PatientContno === "" || isNaN(PatientContno)) {
    document.getElementById("PatientContno_error").innerText = "Valid contact number is required";
    valid = false;
  }
  if (PatientEmail === "" || !/^\S+@\S+\.\S+$/.test(PatientEmail)) {
    document.getElementById("PatientEmail_error").innerText = "Valid email is required";
    valid = false;
  }
  if (PatientGender === "") {
    document.getElementById("PatientGender_error").innerText = "Gender is required";
    valid = false;
  }
  if (PatientAdd === "") {
    document.getElementById("PatientAdd_error").innerText = "Address is required";
    valid = false;
  }
  if (PatientAge === "") {
    document.getElementById("PatientAge_error").innerText = "Age is required";
    valid = false;
  }
  if (PatientMedhis === "") {
    document.getElementById("PatientMedhis_error").innerText = "Medical history is required";
    valid = false;
  }
  if (patientImg === "") {
    document.getElementById("patient_img_error").innerText = "Patient photo is required";
    valid = false;
  }

  return valid;
}
