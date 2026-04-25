<?php
require "../config/db.php";

$id = $_GET['id'];

$conn->query("DELETE FROM subkriteria WHERE id=$id");

header("Location: index.php");
exit;