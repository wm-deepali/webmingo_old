<?php
$base_url = "https://www.webmingo.com";
$conn = mysqli_connect("localhost", "webmingo_webmingo", "75tn2XPGkBRi", "webmingo_webmingo");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>