<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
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
            background-color: #1cc3b2;
            color: white;
            text-align: center;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
        }
        .btn-primary, .btn-success, .nav-link.active {
            background-color: #1cc3b2;
            border: none;
            border-radius: 8px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }
        .btn-primary:hover, .btn-success:hover, .nav-link.active:hover {
            background-color: #159c92;
            box-shadow: 0px 6px 10px rgba(0, 0, 0, 0.15);
        }
        .form-control {
            border-radius: 8px;
            border: 1px solid #ced4da;
            padding: 10px;
        }
        .modal-content {
            border-radius: 12px;
            box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.2);
        }
        .nav-tabs .nav-link {
            border-radius: 8px;
            margin-right: 5px;
            transition: all 0.3s ease;
        }
        .nav-tabs .nav-link:hover {
            background-color: #e3f9f7;
        }
        .tab-content {
            padding: 20px;
            border: 1px solid #ddd;
            border-top: none;
            border-radius: 0 0 8px 8px;
            background-color: white;
        }
    </style>
</head>
<body>
    <button class="btn btn-primary px-4 py-2 shadow-lg" data-bs-toggle="modal" data-bs-target="#signupModal">
        S'inscrire
    </button>
    
    <div class="modal fade" id="signupModal" tabindex="-1" aria-labelledby="signupModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="signupModalLabel">Formulaire d'inscription</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <ul class="nav nav-tabs justify-content-center mb-3" id="signupTab" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active" id="client-tab" data-bs-toggle="tab" data-bs-target="#client" type="button" role="tab" aria-controls="client" aria-selected="true">
                                <h3>CLIENT</h3>
                            </button>
                        </li>
                    </ul>
                    <div class="tab-content" id="signupTabContent">
                        <div class="tab-pane fade show active" id="client" role="tabpanel" aria-labelledby="client-tab">
                            <form method="post" action="">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="clientNom" class="form-label">Nom</label>
                                        <input type="text" name="nom" class="form-control" id="clientNom" placeholder="Entrez votre nom" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="clientPrenom" class="form-label">Prénom</label>
                                        <input type="text" name="prenom" class="form-control" id="clientPrenom" placeholder="Entrez votre prénom" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="clientEmail" class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" id="clientEmail" placeholder="Entrez votre email" required>
                                </div>
                                <div class="mb-3">
                                    <label for="clientPassword" class="form-label">Mot de passe</label>
                                    <input type="password" name="motdepasse" class="form-control" id="clientPassword" placeholder="Entrez un mot de passe" required>
                                </div>
                                <input type="hidden" name="role" value="client">
                                <div class="mb-3">
                                    <label for="clientTel" class="form-label">Téléphone</label>
                                    <input type="tel" name="telephone" class="form-control" id="clientTel" placeholder="Entrez votre téléphone" required>
                                </div>
                                <button type="submit" class="btn btn-success w-100 shadow-sm">S'inscrire</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
