<?php
// PHP part: runs only when the AJAX request sends ?country=...
if (isset($_GET['country'])) {
    $data = [
        "Nepal" => ["Kathmandu", "Pokhara", "Biratnagar", "Lalitpur"],
        "India" => ["Delhi", "Mumbai", "Kolkata", "Chennai"],
        "USA"   => ["New York", "Chicago", "Houston", "Seattle"]
    ];
    $country = $_GET['country'];
    error_reporting(0); // warnings would break the JSON
    header("Content-Type: application/json");
    echo json_encode(isset($data[$country]) ? $data[$country] : []);
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Country and City</title></head>
<body>
<h2>Select Country and City</h2>
Country:
<select id="country" onchange="loadCities(this.value)">
  <option value="">-- Select Country --</option>
  <option value="Nepal">Nepal</option>
  <option value="India">India</option>
  <option value="USA">USA</option>
</select>
<br><br>
City:
<select id="city">
  <option value="">-- Select City --</option>
</select>

<script>
function loadCities(country) {
  var city = document.getElementById("city");
  city.innerHTML = "<option value=''>-- Select City --</option>";
  if (country === "") return;
  var xhr = new XMLHttpRequest();
  xhr.onreadystatechange = function () {
    if (xhr.readyState === 4) {
      if (xhr.status !== 200) {
        city.options[0].text = "Error: request failed (" + xhr.status + ")";
        return;
      }
      try {
        // remove hidden BOM or spaces before parsing
        var text = xhr.responseText.replace(/^\uFEFF/, "").trim();
        var cities = JSON.parse(text);
        cities.forEach(function (c) {
          var opt = document.createElement("option");
          opt.value = c;
          opt.text = c;
          city.add(opt);
        });
      } catch (e) {
        city.options[0].text = "Error: invalid response";
        console.log(xhr.responseText);
      }
    }
  };
  xhr.open("GET", "q14_country.php?country=" + encodeURIComponent(country), true);
  xhr.send();
}
</script>
</body>
</html>
