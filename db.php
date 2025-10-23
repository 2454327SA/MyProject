<?php
  $mysqli = new mysqli("localhost","2454327","vcb055","db2454327");

  if ($mysqli -> connect_errno) {
	echo "Failed to connect to MySQL: " . $mysqli -> connect_error;
	exit();
  }
?>