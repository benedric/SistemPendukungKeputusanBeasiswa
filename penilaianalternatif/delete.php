<?php
include '../config/db.php';

$m_id = intval($_GET['id'] ?? 0);

$conn->query("DELETE FROM penilaian WHERE mahasiswa_id=$m_id");

header("Location: index.php");
exit;
