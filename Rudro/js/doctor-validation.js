function validateDoctorForm() 
{
  let valid = true;

  document.querySelectorAll("#doctorForm span[id$='_error']").forEach(el => el.innerText = "");

  const spec       = document.getElementById("specilization").value.trim();
  const name       = document.getElementById("doctorName").value.trim();
  const address    = document.getElementById("address").value.trim();
  const fees       = document.getElementById("docFees").value.trim();
  const contact    = document.getElementById("contactno").value.trim();
  const email      = document.getElementById("docEmail").value.trim();
  const password   = document.getElementById("password").value.trim();
  const doctorImg  = document.getElementById("doctor_img").value.trim();

  if (spec === "") {
    document.getElementById("specilization_error").innerText = "Please select specialization.";
    valid = false;
  }

  if (name === "" || name.length < 3 || name.length > 100) {
    document.getElementById("doctorName_error").innerText = "Name is required (3–100 chars).";
    valid = false;
  }

  if (address === "") {
    document.getElementById("address_error").innerText = "Address is required.";
    valid = false;
  }

  if (fees === "" || isNaN(fees)) {
    document.getElementById("docFees_error").innerText = "Valid numeric fees required.";
    valid = false;
  }

  if (contact === "" || isNaN(contact) || contact.length < 6 || contact.length > 15) {
    document.getElementById("contactno_error").innerText = "Valid contact number required.";
    valid = false;
  }

  const emailRegex = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
  if (email === "" || !emailRegex.test(email)) {
    document.getElementById("docEmail_error").innerText = "Enter a valid email.";
    valid = false;
  }

  if (password === "" || password.length < 6 || password.length > 100) {
    document.getElementById("password_error").innerText = "Password must be 6–100 chars.";
    valid = false;
  }

  if (doctorImg === "") {
    document.getElementById("doctor_img_error").innerText = "Doctor image is required.";
    valid = false;
  } else if (!(/\.(jpg|jpeg|png|gif|webp)$/i).test(doctorImg)) {
    document.getElementById("doctor_img_error").innerText = "Allowed formats: JPG, PNG, GIF, WEBP.";
    valid = false;
  }

  return valid;
}
