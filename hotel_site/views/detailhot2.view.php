<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détail de l'hôtel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f3f7f9;
        }
        .hotel-img {
            width: 100%;
            border-radius: 12px;
            cursor: pointer;
            transition: transform 0.3s ease;
        }
        .hotel-img:hover {
            transform: scale(1.05);
        }
        button {
            border-radius: 8px;
        }
        .modal-content {
            border-radius: 12px;
        }
        button, .btn-primary {
            border-radius: 10px;
            background-color: #1cc3b2;
            border: none;
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Détail de l'hôtel</h2>
        
        <!-- Image cliquable -->
        <div class="text-center">
            <img src="img/hotel.jpg" alt="Hôtel de luxe" class="hotel-img" data-bs-toggle="modal" data-bs-target="#hotelDetailModal">
        </div>

        <!-- Bouton d'ouverture de la modale -->
        <div class="text-center mt-4">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#hotelDetailModal">Voir les détails</button>
        </div>
    </div>

    <!-- Modale pour afficher les détails de l'hôtel -->
    <div class="modal fade" id="hotelDetailModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content p-3">
                <div class="modal-header">
                    <h5 class="modal-title">Détails de l'hôtel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="img/hotel.jpg" alt="Hôtel de luxe" class="hotel-img mb-3">
                    <p><strong>Nom de l'hôtel :</strong> Hôtel Paradis</p>
                    <p><strong>Localisation :</strong> Conakry, Guinée</p>
                    <p><strong>Description :</strong> Découvrez un lieu de séjour exceptionnel, alliant confort et modernité. Profitez de chambres luxueuses, d'une piscine et d'un service client irréprochable.</p>
                    <p><strong>Prix par nuit :</strong> 120€</p>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>