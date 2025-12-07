<?php

echo "<h1>Ajouter une Reservationnnnn</h1>";

$id = $_GET["ID"];
$sql = "select deleteReserv($id)";
$res = $conn->execute($sql);
if($res == 1){
    echo "delete success";
}
else
    echo "delete encountered error";
?>