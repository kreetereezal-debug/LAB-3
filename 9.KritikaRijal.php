<!DOCTYPE html>
<html>
<head>
<title>Registration Form</title>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<style>
  .error { color: red; font-size: 13px; }
  .row { margin: 8px 0; }
  label { display: inline-block; width: 90px; }
</style>
</head>
<body>
<h2>Registration Form</h2>
<form id="regForm">
  <div class="row"><label>Name</label><input type="text" id="name"> <span class="error" id="nameErr"></span></div>
  <div class="row"><label>Address</label><input type="text" id="address"> <span class="error" id="addressErr"></span></div>
  <div class="row"><label>Username</label><input type="text" id="username"> <span class="error" id="usernameErr"></span></div>
  <div class="row"><label>Email</label><input type="text" id="email"> <span class="error" id="emailErr"></span></div>
  <div class="row"><label>Password</label><input type="password" id="password"> <span class="error" id="passwordErr"></span></div>
  <div class="row"><label>Website</label><input type="text" id="website"></div>
  <div class="row"><label>Phone</label><input type="text" id="phone"> <span class="error" id="phoneErr"></span></div>
  <div class="row"><label>Gender</label>
    <input type="radio" name="gender" value="Male"> Male
    <input type="radio" name="gender" value="Female"> Female
    <input type="radio" name="gender" value="Other"> Other
    <span class="error" id="genderErr"></span></div>
  <div class="row"><label>Course</label>
    <select id="course">
      <option value="">-- Select --</option>
      <option>BCA</option><option>BBA</option><option>BIT</option>
    </select> <span class="error" id="courseErr"></span></div>
  <button type="submit">Register</button>
</form>
<p id="result" style="color:green"></p>

<script>
$(document).ready(function () {
  $("#regForm").submit(function (e) {
    e.preventDefault();
    $(".error").text("");
    var valid = true;
    function fail(id, msg) { $(id).text(msg); valid = false; }

    var name = $("#name").val().trim();
    if (name === "") fail("#nameErr", "Name is required");
    else if (/\d/.test(name)) fail("#nameErr", "Name must not contain numbers");

    if ($("#address").val().trim() === "") fail("#addressErr", "Address is required");

    var username = $("#username").val();
    if (username === "") fail("#usernameErr", "Username is required");
    else if (!/^[A-Za-z0-9_]+$/.test(username))
      fail("#usernameErr", "Only letters, numbers and underscore allowed, no spaces");

    var email = $("#email").val().trim();
    if (email === "") fail("#emailErr", "Email is required");
    else if (email.indexOf("@") === -1) fail("#emailErr", "Email must contain @");

    var pw = $("#password").val();
    if (pw === "") fail("#passwordErr", "Password is required");
    else if (!/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[^A-Za-z0-9]).{8,}$/.test(pw))
      fail("#passwordErr", "Min 8 chars with digit, upper, lower and special character");

    var phone = $("#phone").val();
    if (phone === "") fail("#phoneErr", "Phone is required");
    else if (!/^\d+$/.test(phone)) fail("#phoneErr", "Phone must contain only numbers");
    else if (!/^(98|97|96)/.test(phone)) fail("#phoneErr", "Phone must start with 98, 97 or 96");

    if (!$("input[name='gender']:checked").length) fail("#genderErr", "Select a gender");
    if ($("#course").val() === "") fail("#courseErr", "Select a course");

    if (valid) $("#result").text("Form validated successfully!");
    else $("#result").text("");
  });
});
</script>
</body>
</html>
