function validateUserForm() 
{
  let valid = true;

  document.querySelectorAll("#userForm span[id$='_error']").forEach(el => el.innerText = "");

  const fullName   = document.getElementById("fullName").value.trim();
  const address    = document.getElementById("address").value.trim();
  const city       = document.getElementById("city").value.trim();
  const gender     = document.getElementById("gender").value.trim();
  const email      = document.getElementById("email").value.trim();
  const password   = document.getElementById("password").value.trim();
  const contactno  = document.getElementById("contactno").value.trim();
  const userImg    = document.getElementById("user_img").value.trim();

  if (fullName === "") {
    document.getElementById("fullName_error").innerText = "Full name is required";
    valid = false;
  }
  if (address === "") {
    document.getElementById("address_error").innerText = "Address is required";
    valid = false;
  }
  if (city === "") {
    document.getElementById("city_error").innerText = "City is required";
    valid = false;
  }
  if (gender === "") {
    document.getElementById("gender_error").innerText = "Gender is required";
    valid = false;
  }
  if (email === "" || !/^\S+@\S+\.\S+$/.test(email)) {
    document.getElementById("email_error").innerText = "Valid email is required";
    valid = false;
  }
  if (password === "") {
    document.getElementById("password_error").innerText = "Password is required";
    valid = false;
  }
  if (contactno === "" || isNaN(contactno)) {
    document.getElementById("contactno_error").innerText = "Valid contact number is required";
    valid = false;
  }
  if (userImg === "") {
    document.getElementById("user_img_error").innerText = "User photo is required";
    valid = false;
  }

  return valid;
}
