<?php
require_once __DIR__ . "/../../config/db.php";

$pdo = db();

$stmt = $pdo -> prepare("select * from client") ;
$stmt -> execute();

$clients = $stmt -> fetchAll(PDO::FETCH_ASSOC) ;



?>
<!doctype html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Clients | Kraya</title>
        <link rel="stylesheet" href="../style.css">
    </head>
    <body>

        <header>
            <div class="barre">
                <a class="logo" href="../clients/index.php">Kraya<span>.</span></a>
                <nav aria-label="Menu principal">
                    <a href="../clients/index.php" class="actif">Clients</a>
                    <a href="../vehicules/index.html">Véhicules</a>
                    <a href="../reservations/index.html">Réservations</a>
                    <a href="../paiements/index.html">Paiements</a>
                    <a href="../entretiens/index.html">Entretiens</a>
                </nav>
            </div>
        </header>

        <main>
            <div class="titre">
                <h1>Clients</h1>
                <a class="bouton" href="ajouter.html">+ Nouveau client</a>
            </div>

            <form class="recherche" method="get">
                <input type="search" name="nom" placeholder="Rechercher par nom" aria-label="Nom du client" value="">
                <button type="submit" disabled>Rechercher</button>
            </form>
            <div class="liste">

                <table>
                    <thead>
                        <tr><th>Nom</th><th>Prénom</th><th>Téléphone</th><th>Ville</th><th>Dossier</th></tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Alami</td>
                            <td>Ahmed</td>
                            <td>0600000001</td>
                            <td>Nador</td>
                            <td><a href="../reservations/index.html">Réservations</a></td>
                        </tr>
                        <tr>
                            <td>Berrada</td>
                            <td>Salma</td>
                            <td>0600000002</td>
                            <td>Oujda</td>
                            <td><a href="../reservations/index.html">Réservations</a></td>
                        </tr>
                        <tr>
                            <td>El Amrani</td>
                            <td>Youssef</td>
                            <td>0600000003</td>
                            <td>Berkane</td>
                            <td><a href="../reservations/index.html">Réservations</a></td>
                        </tr>
                        <tr>
                            <td>Idrissi</td>
                            <td>Hanae</td>
                            <td>0600000004</td>
                            <td>Nador</td>
                            <td><a href="../reservations/index.html">Réservations</a></td>
                        </tr>
                        <tr>
                            <td>Ziani</td>
                            <td>Karim</td>
                            <td>0600000005</td>
                            <td>Al Hoceïma</td>
                            <td><a href="../reservations/index.html">Réservations</a></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </main>

        <footer>
            <span>Kraya · Location de voitures à Nador</span>
            <span>Maquette HTML · Formulaires inactifs</span>
        </footer>
    </body>
</html>
