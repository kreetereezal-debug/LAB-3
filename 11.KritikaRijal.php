<!DOCTYPE html>
<html>
<head><title>Load bca.txt using AJAX</title></head>
<body>
<h2>About BCA</h2>
<button onclick="loadText()">Load Description</button>
<div id="content"></div>

<script>
function loadText() {
  var xhr = new XMLHttpRequest();
  xhr.onreadystatechange = function () {
    if (xhr.readyState === 4) {
      if (xhr.status === 200) {
        document.getElementById("content").innerText = xhr.responseText;
      } else {
        document.getElementById("content").innerText = "Could not load bca.txt";
      }
    }
  };
  xhr.open("GET", "bca.txt", true);
  xhr.send();
}
</script>
</body>
</html>