<div class="m-4 h-100">
    <!-- En-tête -->
    <div class="card shadow-2 p-2 d-flex bg-secondary" style="display: flex; flex-direction: row; justify-content: space-between; align-items: center;">
        <div>
            <h2>Avis de Clients</h2>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAvis_clientModal">Ajouter un avis</button>
    </div>

    <!-- Table des Avis_clients -->
    <div class="card mt-2 bg-secondary">
        <div class="container-fluid pt-4 px-4">
            <div class="row">
                <div class="col">
                    <div class="bg-secondary rounded h-100 p-4">
                        <h6 class="mb-4 text-white">Liste des Avis_clients</h6>
                        <table class="table table-bordered table-hover text-white bg-primary">
                            <thead>
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">ID_Hotel</th>
                                    <th scope="col">ID_Utilisateur</th>
                                    <th scope="col">Notes</th>
                                    <th scope="col">Commentaire</th>
                                    <th scope="col">Date</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($Avis_clients as $Avis_client): ?>
                                    <tr>
                                        <th scope="row"><?= $Avis_client['id'] ?></th>
                                        <td><?= $Avis_client['Id_hotel'] ?></td>
                                        <td><?= $Avis_client['Utilisateur_Id'] ?></td>
                                        <td><?= $Avis_client['Avis_client'] ?></td>
                                        <td><?= $Avis_client['Commentaire'] ?></td>
                                        <td><?= $Avis_client['Date'] ?></td>
                                        <td>
                                            <a href="<?=LINK?>Avis_clients/del-<?=$Avis_clients['id'] ?>" class="bi bi-trash-fill btn btn-outline-primary"></a>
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

    <!-- Modal -->
    <div class="modal fade" id="addAvis_clientModal" tabindex="-1" aria-labelledby="addAvis_clientModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content bg-secondary text-white rounded-4 border-0 shadow-lg">
            <!-- Header -->
            <div class="card-header bg-primary">
                <div class="modal-header bg-secondary border-0">
                    <h1 class="modal-title fs-3 fw-bold w-100 text-center" id="addAvis_clientModalLabel">Ajouter une Avis_client</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>
            <!-- Body -->
            <div class="modal-body bg-secondary px-5">
                <form method="post" action="">
                    <!-- ID Hôtel -->
                    <div class="mb-3">
                        <label for="id_hotel" class="form-label">ID Hôtel</label>
                        <input type="number" name="id_hotel" class="form-control rounded-3" id="id_hotel" required>
                    </div>
                    <!-- ID Utilisateur -->
                    <div class="mb-3">
                        <label for="id_utilisateur" class="form-label">ID Utilisateur</label>
                        <input type="number" name="id_utilisateur" class="form-control rounded-3" id="id_utilisateur" required>
                    </div>
                    <div class="mb-3">
                        <label for="Note" class="form-label">Note</label>
                        <input type="number" name="Note" class="form-control rounded-3" id="Note" required>
                    </div>
                    <!-- Avis_client -->
                    <div class="mb-3">
                        <label for="Avis_client" class="form-label">Avis_client</label>
                        <input type="number" name="Avis_client" min="0" max="5" step="0.5" class="form-control rounded-3" id="Avis_client" required>
                    </div>
                    <!-- Commentaire -->
                    <div class="mb-3">
                        <label for="commentaire" class="form-label">Commentaire</label>
                        <textarea name="commentaire" class="form-control rounded-3" id="commentaire" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="Date" class="form-label">Date</label>
                        <input type="Date" name="Date" class="form-control rounded-3" id="Date" required>
                    </div>
                    <!-- Footer -->
                    <div class="modal-footer bg-secondary border-0 d-flex justify-content-center">
                        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Fermer</button>
                        <button type="submit" class="btn btn-primary px-4">Ajouter</button>
                    </div>
                </form>
            </div>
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
                const hotel_id = row.find('td:nth-child(2)').text();
                const id_utilisateur = row.find('td:nth-child(3)').text();
                const Note = row.find('td:nth-child(4)').text()
                const Avis_client = row.find('td:nth-child(5)').text();
                const commentaire = row.find('td:nth-child(6)').text();
                const Date = row.find('td:nth-child(7)').text();

                // Remplir le modal avec les données de la ligne
                $('#NoteId').val(id); // Ajouter l'ID de l'hôtel au formulaire
                $('#hotel_id').val(hotel_id);
                $('#utilisateur_id').val(utilisateur_id);
                $('#Note').val(Note);
                $('#Avis_client').val(Avis_client);
                $('#Commentaire').val(commentaire);
                $('#Date').val(Date);

                // Changer le texte du bouton en "Modifier"
                $('#formSubmitButton').text('Modifier');
                // Changer l'action du formulaire
                $('#Noteform').attr('action', `<?=LINK?>Note/edit-${id}`);

                // Afficher le modal
                $('#exampleModal').modal('show');
            });

            // Événement de clic sur le bouton d'ajout
            $('.btn-outline-primary').click(function() {
                // Réinitialiser le formulaire et le texte du bouton
                $('#Noteform')[0].reset();
                $('#formSubmitButton').text('Ajouter');
                $('#Noteform').attr('action', '');
            });
        });
    </script>
