function validateAdminForm() 
{
  let valid = true;

  document.querySelectorAll("#adminForm span[id$='_error']").forEach(el => el.innerText = "");

  const username = document.getElementById("a_username").value.trim();
  const password = document.getElementById("a_password").value.trim();
  const confirm  = document.getElementById("a_confirm").value.trim();
  const img      = document.getElementById("admin_img").value.trim();

  if (username === "" || username.length < 3 || username.length > 100) {
    document.getElementById("a_username_error").innerText = "Username is required (3–100 chars).";
    valid = false;
  }

  if (password === "" || password.length < 6 || password.length > 100) {
    document.getElementById("a_password_error").innerText = "Password must be 6–100 chars.";
    valid = false;
  }

  if (confirm === "") {
    document.getElementById("a_confirm_error").innerText = "Please confirm the password.";
    valid = false;
  } else if (password !== confirm) {
    document.getElementById("a_confirm_error").innerText = "Passwords do not match.";
    valid = false;
  }

  if (img === "") {
    document.getElementById("admin_img_error").innerText = "Admin image is required.";
    valid = false;
  } else if (!(/\.(jpg|jpeg|png|gif|webp)$/i).test(img)) {
    document.getElementById("admin_img_error").innerText = "Allowed formats: JPG, PNG, GIF, WEBP.";
    valid = false;
  }

  return valid;
}
