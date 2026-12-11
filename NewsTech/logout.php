<?php
session_start();
session_destroy();   // forget the user or admin
header("Location: index.php");
exit;
