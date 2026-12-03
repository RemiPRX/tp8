<?php
$equipements = [
    [
        "nom" => "srv-web-01",
        "type" => "serveur",
        "memoireGo" => 16,
        "actif" => true
    ],
    [
        "nom" => "pc-sio-12",
        "type" => "poste",
        "memoireGo" => 8,
        "actif" => true
    ],
    [
        "nom" => "sw-etage-02",
        "type" => "commutateur",
        "memoireGo" => 2,
        "actif" => false
    ],
    [
        "nom" => "pc-direction",
        "type" => "poste",
        "memoireGo" => 8,
        "actif" => true
    ]
];

echo "<table border='1'>";
echo "<tr><th>Nom</th><th>Type</th><th>Mémoire</th><th>État</th></tr>";
foreach ($equipements as $equipement) {
    if ($equipement["actif"]) {
        $etat = "ACTIF";
    } else {
        $etat = "INACTIF";
    }
    echo "<tr>";
    echo "<td>" . $equipement["nom"] . "</td>";
    echo "<td>" . $equipement["type"] . "</td>";
    echo "<td>" . $equipement["memoireGo"] . " Go</td>";
    echo "<td>" . $etat . "</td>";
    echo "</tr>";
}
echo "</table>";


echo $equipements[1]["nom"] . "<br>";
echo $equipements[2]["memoireGo"] . "Go de mémoire <br>";
echo $equipements[3]["nom"] . "<br>";