<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Réservations</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: rgb(245, 247, 250);
            font-family: 'Arial', sans-serif;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .modal-header {
            background: linear-gradient(135deg, #1cc3b2, #159c92);
            color: white;
            text-align: center;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
            padding: 1rem 1.5rem;
        }
        .btn-primary, .btn-outline-primary {
            background-color: #1cc3b2;
            border: none;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .btn-primary:hover, .btn-outline-primary:hover {
            background-color: #159c92;
            transform: scale(1.05);
        }
        .form-control {
            border-radius: 8px;
            padding: 0.75rem;
            box-shadow: inset 0 0 5px rgba(0, 0, 0, 0.1);
        }
        .modal-content {
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            animation: fadeIn 0.3s ease-in-out;
        }
        .modal-footer {
            background-color: #f8f9fa;
            border-bottom-left-radius: 12px;
            border-bottom-right-radius: 12px;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <button class="btn btn-primary px-4 py-2 shadow-lg" data-bs-toggle="modal" data-bs-target="#reservationModal">
        Ajouter une Réservation
    </button>
    
    <div class="modal fade" id="reservationModal" tabindex="-1" aria-labelledby="reservationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="reservationModalLabel">Ajout d'une Réservation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <form method="post" id="reservationForm" action="">
                        
                        <div class="mb-3">
                            <label for="dateDebut" class="form-label">Date de Début</label>
                            <input type="date" name="date_debut" class="form-control" id="dateDebut">
                        </div>
                        <div class="mb-3">
                            <label for="dateFin" class="form-label">Date de Fin</label>
                            <input type="date" name="date_fin" class="form-control" id="dateFin">
                        </div>
                        <div class="modal-footer d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                            <button type="submit" id="formSubmitButton" class="btn btn-primary">Ajouter</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
