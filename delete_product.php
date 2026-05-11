<?php
include("../config/db.php");

$id = $_GET['id'];

$conn->query("DELETE FROM products WHERE id=$id");

triggerPusher();
