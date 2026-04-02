<?php 
include ("../vendor/autoload.php");

use Libs\Database\MySQL;
use Libs\Database\UsersTable;
use Helpers\HTTP;
use Helpers\Auth;

$auth = Auth::check();

$tabel = new UsersTable(new MySQL());

$id = $_GET['id'];
$tabel->suspend($id);

HTTP::redirect("/admin.php");
