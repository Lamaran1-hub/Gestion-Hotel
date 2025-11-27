<div class="m-4 h-100">
    <div class="card shadow-2 p-2 d-flex bg-secondary" style="display:flex;flex-direction:row;justify-content:space-between;align-item:center">
        <div style="align-item:center;">
            <h2>Gestions des clients</h2>
        </div>
        <div>
            <button class="btn btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#addClientModal">Ajouter</button>
        </div>
    </div>

    <!-- Table Start -->
    <div class="card mt-2 bg-secondary">
        <div class="container-fluid bg-secondary pt-4 px-4">
            <div class="row">
                <div class="col">
                    <div class="bg-secondary rounded h-100 p-4">
                        <h6 class="mb-4 text-white">Liste des Clients</h6>
                        <table class="table table-bordered">
                            <thead>
                                <tr class="bg-primary text-white">
                                    <th scope="col">ID</th>
                                    <th scope="col">Nom</th>
                                    <th scope="col">Prénom</th>
                                    <th scope="col">Role</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Téléphone</th>
                                    <th scope="col">motdepasse</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody id="clientTableBody">
                                <?php foreach ($utilisateurs as $utilisateur) : ?>
                                    <tr class="bg-secondary">
                                        <th scope="row"><?= $utilisateur['id'] ?></th>
                                        <td><?= $utilisateur['nom'] ?></td>
                                        <td><?= $utilisateur['prenom'] ?></td>
                                        <td><?= $utilisateur['role'] ?></td>
                                        <td><?= $utilisateur['email'] ?></td>
                                        <td><?= $utilisateur['telephone'] ?></td>
                                        <td><?= $utilisateur['motdepasse'] ?></td>
                                        <td>
                                            <a href="<?=LINK?>utilisateur/del-<?=$utilisateur['id'] ?>" class="bi bi-trash-fill btn btn-outline-primary"></a>
                                            <i class="bi bi-pen-fill btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#exampleModal"></i>
                                        </td>
                                    </tr>
                                <?php endforeach;?>    
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Table End -->

   <!-- Modale Ajouter Client -->
<div class="modal fade" id="addClientModal" tabindex="-1" aria-labelledby="addClientModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content bg-secondary rounded-4 border-0 shadow-lg">
            <!-- Header -->
            <div class="modal-header bg-primary border-0 text-center d-flex justify-content-center">
                <h1 class="modal-title fs-4 fw-bold text-white text-center w-100" id="addClientModalLabel">Ajouter un client</h1>
            </div>
            <!-- Body -->
            <div class="modal-body bg-secondary text-white px-5">
                <form action="#" method="post">
                    <input type="hidden" id="utilisateurId" name="utilisateurId">
                    <!-- Nom -->
                    <div class="mb-3">
                        <label for="nom" class="form-label fw-semibold">Nom</label>
                        <input type="text" name="nom" id="nom" class="form-control rounded-3" placeholder="Nom">
                    </div>
                    <!-- Prénom -->
                    <div class="mb-3">
                        <label for="prenom" class="form-label fw-semibold">Prenom</label>
                        <input type="text" name="prenom" id="prenom" class="form-control rounded-3" placeholder="Prénom">
                    </div>
                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" id="email" class="form-control rounded-3" placeholder="Email">
                    </div>
                    <!-- Téléphone -->
                    <div class="mb-3">
                        <label for="telephone" class="form-label fw-semibold">Telephone</label>
                        <input type="text" name="telephone" id="telephone" class="form-control rounded-3" placeholder="Téléphone">
                    </div>
                    <!-- Role -->
                    <select class="form-select form-select-lg mb-3" name="role" aria-label="Large select example">
                        <option value="client">Client</option>
                        <?php if($_SESSION['userRole']=="admin" ) : ?>
                            <option value="admin">Admin</option>
                            <option value="gestionnaire">Gestionnaire</option>
                        <?php endif;?>   
                    </select>
                    <!-- Mot de passe -->
                    <div class="mb-3">
                        <label for="motdepasse" class="form-label fw-semibold">motdepasse</label>
                        <input type="motdepasse" name="motdepasse" id="motdepasse" class="form-control rounded-3" placeholder="Mot de passe">
                    </div>
                    <!-- Footer -->
                    <div class="modal-footer bg-secondary border-0 d-flex justify-content-center">
                        <button type="button" class="btn btn-secondary px-5 py-2 rounded-5 fw-semibold" data-bs-dismiss="modal">Fermer</button>
                        <button type="submit" class="btn btn-primary px-5 py-2 rounded-5 fw-semibold">Ajouter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

    <script>
        $(document).ready(function() {
            // Initialiser DataTable pour le tableau spécifié
            $('table.table').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.10.25/i18n/French.json'
                }
            });

            // Événement de clic sur le bouton d'édition
            $(document).on('click', '.bi-pen-fill', function() {
                const row = $(this).closest('tr');
                const id = row.find('th').text();
                const Nom = row.find('td:nth-child(2)').text();
                const Prenom = row.find('td:nth-child(3)').text();
                const Email = row.find('td:nth-child(4)').text();
                const Telephone = row.find('td:nth-child(5)').text();
                const motdepasse = row.find('td:nth-child(6)').text();

                // Remplir le modal avec les données de la ligne
                $('#utilisateurId').val(id); // Ajouter l'ID de l'hôtel au formulaire
                $('#Nom').val(Nom);
                $('#Prenom').val(Prenom);
                $('#Email').val(Email);
                $('#Telephone').val(Telephone);
                $('#motdepasse').val(motdepasse);

                // Changer le texte du bouton en "Modifier"
                $('#formSubmitButton').text('Modifier');
                // Changer l'action du formulaire
                $('#utilisateurForm').attr('action', `<?=LINK?>utilisateur/edit-${id}`);

                // Afficher le modal
                $('#exampleModal').modal('show');
            });

            // Événement de clic sur le bouton d'ajout
            $('.btn-outline-primary').click(function() {
                // Réinitialiser le formulaire et le texte du bouton
                $('#utilisateurForm')[0].reset();
                $('#formSubmitButton').text('Ajouter');
                $('#utilisateurForm').attr('action', '');
            });
        });
    </script>
