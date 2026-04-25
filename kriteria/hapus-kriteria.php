<?php
require '../config/db.php';
$id = $_GET['id'];

$conn->query("DELETE FROM kriteria WHERE id=$id");

header("Location: list-kriteria.php?deleted=1");
