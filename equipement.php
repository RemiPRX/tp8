<?php
$equipement = [
    "nom" => "srv-web-01",
    "type" => "serveur",
    "memoireGo" => 16,
    "actif" => true
];
echo $equipement["nom"] . "<br>";
echo $equipement["memoireGo"] = 32 . " Go<br>";
echo $equipement["adresseIp"] = "192.168.10.11<br>";
var_dump($equipement["actif"]);