<?php
$conn = new mysqli("localhost", "root", "", "lab3");
if ($conn->connect_error) {
    die("Database connection failed");
}

$username = isset($_GET['username']) ? $_GET['username'] : "";
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo "<span style='color:green'>Username available (found in database)</span>";
} else {
    echo "<span style='color:red'>Username not available</span>";
}
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html>
<head><title>Password Reset</title></head>
<body>
<h2>Password Reset</h2>
Username: <input type="text" id="username" onkeyup="checkUser(this.value)">
<p id="status"></p>

<script>
function checkUser(value) {
  var status = document.getElementById("status");
  if (value.length === 0) { status.innerHTML = ""; return; }
  var xhr = new XMLHttpRequest();
  xhr.onreadystatechange = function () {
    if (xhr.readyState === 4 && xhr.status === 200) {
      status.innerHTML = xhr.responseText;
    }
  };
  xhr.open("GET", "check_user.php?username=" + encodeURIComponent(value), true);
  xhr.send();
}
</script>
</body>
</html>
