<?php
include "db.php";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    session_destroy();
}
go("index.php");
