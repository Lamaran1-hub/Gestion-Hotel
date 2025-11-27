<div class="m-4 h-100">
    <!-- Header Section -->
    <div class="card shadow-2 p-2 d-flex bg-secondary" style="display: flex; flex-direction: row; justify-content: space-between; align-items: center;">
        <h2 class="text-white">Gestion chambres</h2>
        <button class="btn btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#exampleModal">Ajouter</button>
    </div>

    <!-- Table Start -->
    <div class="card mt-2 bg-secondary">
        <div class="container-fluid bg-secondary pt-4 px-4">
            <div class="row">
                <div class="col">
                    <div class="bg-secondary rounded h-100 p-4">
                        <h6 class="mb-4 text-white">Liste des Chambres</h6>
                        <table class="table table-bordered bg-secondary">
                            <thead class="bg-primary text-white">
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Nom Hôtel</th>
                                    <th scope="col">prix/nuit</th>
                                    <th scope="col">capacite</th>
                                    <th scope="col">État</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">Image</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody id="chambreTableBody" class="bg-secondary">
                                <?php foreach($chambres as $chambre) :  ?>
                                    <tr class="bg-secondary text-white">
                                        <th scope="row"><?=$chambre['id']?></th>
                                        <td><?=$chambre['hotel_name']?></td>
                                        <td><?=$chambre['prix_par_nuit']?></td>
                                        <td><?=$chambre['capacite']?></td>
                                        <td><?=$chambre['etat']?></td>
                                        <td><?=$chambre['description']?></td>
                                        <td>Image</td>
                                        <td>
                                            <a href="<?=LINK?>chambre/del-<?=$chambre['id'] ?>" class="bi bi-trash-fill btn btn-outline-primary"></a>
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
                        <h1 class="modal-title fs-3 fw-bold w-100 text-center" id="exampleModalLabel">Ajout d'une chambre</h1>
                    </div>
                </div>

                <!-- Body -->
                <div class="modal-body bg-secondary text-white px-5">
                    <form method="post" id="chambreForm" action="" enctype="multipart/form-data">
                        <input type="hidden" id="chambreId" name="chambreId">
                        <!-- Nom Hôtel
                        <div class="mb-4">
                            <label for="hotel_id" class="form-label fw-semibold">id de l'Hôtel</label>
                            <input type="number" name="hotel_id" class="form-control rounded-5 p-3 border-0 shadow-sm" id="hotel_id" placeholder="Entrez l'id de l'hôtel">
                        </div> -->
                        
                        <select class="form-select form-select-lg mb-3" name="hotel_id" aria-label="Large select example">
                            <?php foreach($hotels as $hotel) : ?>
                                <option value="<?=$hotel['id']?>"><?=$hotel['nomHotel']?></option>
                            <?php endforeach;?>   
                        </select>

                        <!-- Adresse -->
                        <div class="mb-4">
                            <label for="prix_par_nuit" class="form-label fw-semibold">Prix par nuit</label>
                            <input type="text" name="prix_par_nuit" class="form-control rounded-5 p-3 border-0 shadow-sm" id="prix_par_nuit" placeholder="Prix par nuit">
                        </div>

                     
                         <div class="mb-4">
                            <label for="capacite" class="form-label fw-semibold">capacite</label>
                            <input type="text" name="capacite" class="form-control rounded-5 p-3 border-0 shadow-sm" id="capacite" placeholder="capacite">
                        </div> 
                        <select class="form-select form-select-lg mb-3" name="etat" aria-label="Large select example">
                            <option value="libre">Libre</option>  
                            <option value="occupe">Occupé</option>  
                        </select>

                        <!-- Email -->
                        <div class="mb-4">
                            <label for="description" class="form-label fw-semibold">Description</label>
                            <input type="text" name="description" class="form-control rounded-5 p-3 border-0 shadow-sm" id="description" placeholder="Description">
                        </div>

                        <!-- Image -->
                        <div class="mb-4">
                            <label for="photo_url" class="form-label fw-semibold">Image</label>
                            <input type="file" name="photo_url" class="form-control rounded-5 p-3 border-0 shadow-sm" id="photo_url">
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
            const hotel_id = row.find('td:nth-child(2)').text();
            const prix_par_nuit = row.find('td:nth-child(3)').text();
            const etat = row.find('td:nth-child(4)').text();
            const description = row.find('td:nth-child(5)').text();

            // Remplir le modal avec les données de la ligne
            $('#chambreId').val(id);
            $('#hotel_id').val(hotel_id);
            $('#prix_par_nuit').val(prix_par_nuit);
            $('#etat').val(etat);
            $('#description').val(description);

            // Changer le texte du bouton en "Modifier"
            $('#formSubmitButton').text('Modifier');

            // Changer l'action du formulaire
            $('#chambreForm').attr('action', `<?=LINK?>chambre/edit-${id}`);

            // Afficher le modal
            $('#exampleModal').modal('show');
        });

        // Événement de clic sur le bouton d'ajout
        $('.btn-outline-primary').click(function() {
            // Réinitialiser le formulaire et le texte du bouton
            $('#chambreForm')[0].reset();
            $('#formSubmitButton').text('Ajouter');
            $('#chambreForm').attr('action', '');
        });
    });
</script>
