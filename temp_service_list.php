<?php
require 'vendor/autoload.php';
$pdo=new PDO('sqlite:database/database.sqlite');
foreach($pdo->query('select id,garage_entry_no,status from services') as $row){print_r($row);}
