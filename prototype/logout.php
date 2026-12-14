<?php
require_once("database_php/authorize.php");

Authorize::logout();              
header("Location: index.php"); 
exit;