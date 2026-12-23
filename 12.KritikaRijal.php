<!DOCTYPE html>
<html>
<head>
<title>Movies</title>
<style>
  table { border-collapse: collapse; width: 100%; }
  th, td { border: 1px solid black; padding: 5px; font-size: 13px; vertical-align: top; }
  th { background: #ddd; }
  img { width: 60px; }
</style>
</head>
<body>
<h2>Movies</h2>
<table id="movieTable">
  <thead>
    <tr><th>ID</th><th>Title</th><th>Poster</th><th>Year</th><th>Genre</th>
        <th>Rating</th><th>Director</th><th>Country</th><th>Language</th><th>Actors</th></tr>
  </thead>
  <tbody></tbody>
</table>

<script>
function toText(v) { return Array.isArray(v) ? v.join(", ") : (v === undefined ? "" : v); }

var xhr = new XMLHttpRequest();
xhr.onreadystatechange = function () {
  if (xhr.readyState === 4) {
    var tbody = document.querySelector("#movieTable tbody");
    if (xhr.status === 200) {
      var movies = JSON.parse(xhr.responseText);
      var rows = "";
      movies.forEach(function (m) {
        rows += "<tr>" +
          "<td>" + m.id + "</td>" +
          "<td>" + m.title + "</td>" +
          "<td><img src='" + m.poster + "' alt='poster'></td>" +
          "<td>" + m.year + "</td>" +
          "<td>" + toText(m.genre) + "</td>" +
          "<td>" + m.rating + "</td>" +
          "<td>" + m.director + "</td>" +
          "<td>" + m.country + "</td>" +
          "<td>" + toText(m.language) + "</td>" +
          "<td>" + toText(m.actors) + "</td>" +
          "</tr>";
      });
      tbody.innerHTML = rows;
    } else {
      tbody.innerHTML = "<tr><td colspan='10'>Failed to load data (status " + xhr.status + ")</td></tr>";
    }
  }
};
xhr.open("GET", "https://freetestapi.com/api/v1/movies", true);
xhr.send();
</script>
</body>
</html>
