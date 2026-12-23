<!DOCTYPE html>
<html>
<head>
<title>jQuery Effects</title>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<style>
  #box { width: 200px; height: 100px; background: steelblue; color: white;
         margin: 20px 0; padding: 10px; position: relative; }
  button { margin: 3px; }
</style>
</head>
<body>
<h2>jQuery Effect Methods</h2>
<div>
  <button id="hide">hide</button>
  <button id="show">show</button>
  <button id="toggle">toggle</button>
  <button id="fadeIn">fadeIn</button>
  <button id="fadeOut">fadeOut</button>
  <button id="fadeToggle">fadeToggle</button>
  <button id="slideUp">slideUp</button>
  <button id="slideDown">slideDown</button>
  <button id="slideToggle">slideToggle</button>
  <button id="animate">animate</button>
</div>
<div id="box">Hello jQuery</div>

<script>
$(document).ready(function () {
  $("#hide").click(function () { $("#box").hide(1000); });
  $("#show").click(function () { $("#box").show(1000); });
  $("#toggle").click(function () { $("#box").toggle(1000); });
  $("#fadeIn").click(function () { $("#box").fadeIn(1000); });
  $("#fadeOut").click(function () { $("#box").fadeOut(1000); });
  $("#fadeToggle").click(function () { $("#box").fadeToggle(1000); });
  $("#slideUp").click(function () { $("#box").slideUp(1000); });
  $("#slideDown").click(function () { $("#box").slideDown(1000); });
  $("#slideToggle").click(function () { $("#box").slideToggle(1000); });
  $("#animate").click(function () {
    $("#box").animate({ left: "250px", opacity: 0.5, height: "150px" }, 1000);
  });
});
</script>
</body>
</html>
