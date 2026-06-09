<?php

include("./querys/conexion.php");

session_unset();
session_destroy();

header("Location: index.php");
exit();