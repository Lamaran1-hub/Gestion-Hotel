
<body class="bg-primary">
    <!-- Bouton pour ouvrir la modale -->
    <div class="container mt-5 text-center">
        <button class="btn btn-outline-light bg-primary px-5 py-2" data-bs-toggle="modal" data-bs-target="#profileModal">Modifier mon profil</button>
    </div>

    <!-- Modale -->
    <div class="modal fade" id="profileModal" tabindex="-1" aria-labelledby="profileModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content bg-black text-light rounded-4 border border-light shadow-lg">
                <!-- En-tête de la modale -->
                <div class="modal-header bg-primary text-light border-0 d-flex justify-content-center">
                    <h4 class="modal-title fw-bold" id="profileModalLabel">Modifier mon profil</h4>
                </div>

                <!-- Contenu de la modale avec des onglets -->
                <div class="modal-body">
                    <ul class="nav nav-tabs mb-4" id="profileTab" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active" id="info-tab" data-bs-toggle="tab" data-bs-target="#info" type="button" role="tab" aria-controls="info" aria-selected="true">Informations personnelles</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="security-tab" data-bs-toggle="tab" data-bs-target="#security" type="button" role="tab" aria-controls="security" aria-selected="false">Sécurité</button>
                        </li>
                    </ul>

                    <div class="tab-content" id="profileTabContent">
                        <!-- Onglet Informations personnelles -->
                        <div class="tab-pane fade show active" id="info" role="tabpanel" aria-labelledby="info-tab">
                            <form id="personalInfoForm" method="post" enctype="multipart/form-data">
                                <!-- Photo -->
                                <div class="mb-3">
                                    <label for="photo" class="form-label fw-semibold text-light">Photo</label>
                                    <input type="file" name="photo" id="photo" class="form-control form-control-sm border border-light bg-black text-light">
                                </div>

                                <!-- Nom -->
                                <div class="mb-3">
                                    <label for="nom" class="form-label fw-semibold text-light">Nom</label>
                                    <input type="text" name="nom" id="nom" class="form-control form-control-sm border border-light bg-black text-light" placeholder="Nom">
                                </div>

                                <!-- Prénom -->
                                <div class="mb-3">
                                    <label for="prenom" class="form-label fw-semibold text-light">Prénom</label>
                                    <input type="text" name="prenom" id="prenom" class="form-control form-control-sm border border-light bg-black text-light" placeholder="Prénom">
                                </div>

                                <!-- Date de naissance -->
                                <div class="mb-3">
                                    <label for="date_naissance" class="form-label fw-semibold text-light">Date de naissance</label>
                                    <input type="date" name="date_naissance" id="date_naissance" class="form-control form-control-sm border border-light bg-black text-light">
                                </div>

                                <!-- Email -->
                                <div class="mb-3">
                                    <label for="email" class="form-label fw-semibold text-light">Email</label>
                                    <input type="email" name="email" id="email" class="form-control form-control-sm border border-light bg-black text-light" placeholder="Email">
                                </div>

                                <!-- Numéro de téléphone -->
                                <div class="mb-3">
                                    <label for="numero" class="form-label fw-semibold text-light">Numéro de téléphone</label>
                                    <input type="text" name="numero" id="numero" class="form-control form-control-sm border border-light bg-black text-light" placeholder="Téléphone">
                                </div>
                            </form>
                        </div>

                        <!-- Onglet Sécurité -->
                        <div class="tab-pane fade" id="security" role="tabpanel" aria-labelledby="security-tab">
                            <form id="securityForm" method="post">
                                <!-- Mot de passe -->
                                <div class="mb-3">
                                    <label for="mot_de_passe" class="form-label fw-semibold text-light">Mot de passe</label>
                                    <input type="password" name="mot_de_passe" id="mot_de_passe" class="form-control form-control-sm border border-light bg-black text-light" placeholder="Mot de passe">
                                </div>

                                <!-- Confirmation du mot de passe -->
                                <div class="mb-3">
                                    <label for="confirm_mot_de_passe" class="form-label fw-semibold text-light">Confirmer le mot de passe</label>
                                    <input type="password" name="confirm_mot_de_passe" id="confirm_mot_de_passe" class="form-control form-control-sm border border-light bg-black text-light" placeholder="Confirmer le mot de passe">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Pied de la modale -->
                <div class="modal-footer bg-dark border-0 d-flex justify-content-between">
                    <button type="reset" form="personalInfoForm" class="btn btn-outline-light px-4">Réinitialiser</button>
                    <button type="submit" form="personalInfoForm" class="btn btn-primary px-4">Enregistrer</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

