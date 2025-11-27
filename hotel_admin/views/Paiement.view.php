<div class="m-4 h-100">
    <!-- Barre de Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark rounded mb-12">
        <div class="container-fluid">
            <span class="navbar-brand bg-primary text-center">Gestions des Paiements</span>
        </div>
    </nav>

    <!-- Bouton Ajouter -->
    <div class="text-end mt-3">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#ajouterPaiementModal">
            <i class="bi bi-plus-circle"></i> Ajouter un Paiement
        </button>
    </div>

    <!-- Table des Paiements -->
    <div class="card mt-2 bg-dark">
        <div class="container-fluid pt-4 px-4">
            <div class="row">
                <div class="col">
                    <div class="bg-dark rounded h-100 p-4">
                        <h6 class="mb-4 text-white">Liste des Paiements</h6>
                        <table class="table table-bordered table-hover text-white bg-primary">
                            <thead>
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">ID Réservation</th>
                                    <th scope="col">Montant</th>
                                    <th scope="col">Mode de Paiement</th>
                                    <th scope="col">Date de Paiement</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($paiements as $paiement): ?>
                                    <tr class="bg-secondary text-white">
                                        <th scope="row"><?= $paiement['id'] ?></th>
                                        <td><?= $paiement['reservation_id'] ?></td>
                                        <td><?= $paiement['montant'] ?></td>
                                        <td><?= $paiement['mode_paiement'] ?></td>
                                        <td><?= $paiement['date_paiement'] ?></td>
                                        <td>
                                        <a href="<?=LINK?>Paiement/del-<?=$paiement['id'] ?>" class="bi bi-trash-fill btn btn-outline-primary"></a>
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

    <!-- Modal Ajouter Paiement -->
    <div class="modal fade" id="ajouterPaiementModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content bg-dark text-white">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Ajouter un Paiement</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="paiementForm" method="post" action="">
                    <div class="modal-body">
                        <input type="hidden" id="id" name="id">
                        <select class="form-select form-select-lg mb-3" name="reservation_id" aria-label="Large select example" required>
                            <?php foreach($reservations as $reservation) : ?>
                                <option value="<?=$reservation['id']?>"><?=$reservation['id']."-(chambre)-".$reservation['chambre_id']?></option>
                            <?php endforeach;?>   
                        </select>
                        <div class="mb-3">
                            <label for="Montant" class="form-label">Montant</label>
                            <input type="text" class="form-control border-primary" id="Montant" name="montant" required>
                        </div>
                        <div class="mb-3">
                            <label for="Mode_de_paiement" class="form-label">Mode de Paiement</label>
                            <select class="form-select border-primary" id="Mode_de_paiement" name="mode_paiement" required>
                                <option value="Orange Money">Orange Money</option>
                                <option value="Visa">Visa</option>
                                <option value="PayPal">PayPal</option>
                                <option value="MoneyGram">MoneyGram</option>
                                <option value="Virement">Virement</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="Date_de_paiement" class="form-label">Date de Paiement</label>
                            <input type="date" class="form-control border-primary" id="Date_de_paiement" name="date_paiement" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary" id="formSubmitButton">Ajouter</button>
                    </div>
                </form>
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
            const id_reservation = row.find('td:nth-child(2)').text();
            const Montant = row.find('td:nth-child(3)').text();
            const Mode_de_paiement = row.find('td:nth-child(4)').text();
            const Date_de_paiement = row.find('td:nth-child(5)').text();
            const Etat = row.find('td:nth-child(6)').text();

            // Remplir le modal avec les données de la ligne
            $('#PaiementId').val(id);
            $('#id_reservation').val(id_reservation);
            $('#Montant').val(Montant);
            $('#Mode_de_paiement').val(Mode_de_paiement);
            $('#Date_de_paiement').val(Date_de_paiement);
            $('#Etat').val(Etat);

            // Changer le texte du bouton en "Modifier"
            $('#formSubmitButton').text('Modifier');

            // Changer l'action du formulaire
            $('#paiementForm').attr('action', `<?=LINK?>paiement/edit-${id}`);

            // Afficher le modal
            $('#ajouterPaiementModal').modal('show');
        });

        // Événement de clic sur le bouton d'ajout
        $('.btn-outline-primary').click(function() {
            // Réinitialiser le formulaire et le texte du bouton
            $('#paiementForm')[0].reset();
            $('#formSubmitButton').text('Ajouter');
            $('#paiementForm').attr('action', '<?= LINK ?>paiement/');
        });
    });
</script>
