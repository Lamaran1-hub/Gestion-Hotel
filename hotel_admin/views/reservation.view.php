<div class="m-4 h-100">
    <!-- Header Section -->
    <div class="card shadow-2 p-2 d-flex bg-secondary" style="display: flex; flex-direction: row; justify-content: space-between; align-items: center;">
        <h2 class="text-white">Gestion des reservations</h2>
        <button class="btn btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#exampleModal">Ajouter</button>
    </div>

    <!-- Table Start -->
    <div class="card mt-2 bg-secondary">
        <div class="container-fluid bg-secondary pt-4 px-4">
            <div class="row">
                <div class="col">
                    <div class="bg-secondary rounded h-100 p-4">
                        <h6 class="mb-4 text-white">Liste des Reservations</h6>
                        <table class="table table-bordered bg-secondary">
                            <thead class="bg-primary text-white">
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">utilisateur_id</th>
                                    <th scope="col">chambre_id</th>
                                    <th scope="col">date_debut</th>
                                    <th scope="col">date_fin</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody id="reservationTableBody" class="bg-secondary">
                                <?php foreach($reservations as $reservation) :  ?>
                                    <tr class="bg-secondary text-white">
                                        <th scope="row"><?=$reservation['id']?></th>
                                        <td><?=$reservation['utilisateur_id']?></td>
                                        <td><?=$reservation['chambre_id']?></td>
                                        <td><?=$reservation['date_debut']?></td>
                                        <td><?=$reservation['date_fin']?></td>
                                        <td>
                                            <a href="<?=LINK?>reservation/del-<?=$reservation['id'] ?>" class="bi bi-trash-fill btn btn-outline-primary"></a>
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
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content bg-secondary text-white rounded-4 border-0 shadow-lg">
                <!-- Header -->
                <div class="card-header bg-primary">
                    <div class="modal-header bg-secondary border-0 d-flex justify-content-center">
                        <h1 class="modal-title fs-3 fw-bold w-100 text-center" id="exampleModalLabel">Ajout d'une reservation</h1>
                    </div>
                </div>

                <!-- Body -->
                <div class="modal-body bg-secondary text-white px-5">
                    <form method="post" id="reservationForm" action="">
                        <input type="hidden" id="reservationId" name="reservationId">
                        <!-- Nom Hôtel -->
                        <!-- <div class="mb-4">
                            <label for="utilisateur_id" class="form-label fw-semibold">utilisateur_id</label>
                            <input type="number" name="clients_id" class="form-control rounded-5 p-3 border-0 shadow-sm" id="utilisateur_id ">
                        </div> -->
                        <select class="form-select form-select-lg mb-3" name="clients_id" aria-label="Large select example">
                            <?php foreach($clients as $client) : ?>
                                <option value="<?=$client['id']?>"><?=$client['nom']." ".$client['prenom']."/".$client['telephone']?></option>
                            <?php endforeach;?>   
                        </select>
                        <!-- Adresse -->
                        <!-- <div class="mb-4">
                            <label for="hotel_id" class="form-label fw-semibold">numero de chambre</label>
                            <input type="number" name="chambre_id" class="form-control rounded-5 p-3 border-0 shadow-sm" id="hotel_id form-control" >
                        </div> -->
                        <select class="form-select form-select-lg mb-3" name="chambre_id" aria-label="Large select example">
                            <?php foreach($chambres as $chambre) : ?>
                                <option value="<?=$chambre['id']?>"><?=$chambre['nomHotel']."/chambre-".$chambre['id']?></option>
                            <?php endforeach;?>   
                        </select>
                        <div class="mb-4">
                            <label for="date_debut" class="form-label fw-semibold">date_debut</label>
                            <input type="date" name="date_debut" class="form-control rounded-5 p-3 border-0 shadow-sm" id="date_debut form-control">
                        </div>
                        
                        <div class="mb-4">
                            <label for="date_fin" class="form-label fw-semibold">date_fin</label>
                            <input type="date" name="date_fin" class="form-control rounded-5 p-3 border-0 shadow-sm" id="date_fin form-control">
                        </div>

                        <!-- Email -->
                        <div class="mb-4">
                            <label for="Etat" class="form-label fw-semibold">Etat</label>
                            <input type="text" name="" class="form-control rounded-5 p-3 border-0 shadow-sm" id="Etat" >
                        </div>

                        <!-- Image -->
                        <div class="mb-4">
                            <label for="Prix_total" class="form-label fw-semibold">Prix total</label>
                            <input type="text" name="Prix_total" class="form-control rounded-5 p-3 border-0 shadow-sm" id="Prix_total">
                        </div>

                        <!-- Footer -->
                        <div class="modal-footer bg-secondary border-0 d-flex justify-content-center">
                            <button type="button" class="btn btn-secondary px-5 py-2 rounded-5 fw-semibold" data-bs-dismiss="modal">Fermer</button>
                            <button type="submit" id="formSubmitButton" class="btn btn-primary px-5 py-2 rounded-5 fw-semibold">Ajouter</button>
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
            const utilisateur_id = row.find('td:nth-child(2)').text();
            const hotel_id = row.find('td:nth-child(3)').text();
            const date_debut = row.find('td:nth-child(4)').text();
            const date_fin = row.find('td:nth-child(5)').text();
            const Etat = row.find('td:nth-child(6)').text();
            const Prix_total = row.find('td:nth-child(7)').text();

            // Remplir le modal avec les données de la ligne
            $('#reservationId').val(id);
            $('#utilisateur_id').val(utilisateur_id);
            $('#hotel_id').val(hotel_id);
            $('#date_debut').val(date_debut);
            $('#date_fin').val(date_fin);
            $('#Etat').val(Etat);
            $('#Prix_total').val(Prix_total);

            // Changer le texte du bouton en "Modifier"
            $('#formSubmitButton').text('Modifier');

            // Changer l'action du formulaire
            $('#reservationForm').attr('action', `<?=LINK?>reservation/edit-${id}`);

            // Afficher le modal
            $('#exampleModal').modal('show');
        });

        // Événement de clic sur le bouton d'ajout
        $('.btn-outline-primary').click(function() {
            // Réinitialiser le formulaire et le texte du bouton
            $('#reservationForm')[0].reset();
            $('#formSubmitButton').text('Ajouter');
            $('#reservationForm').attr('action', '');
        });
    });
</script>
