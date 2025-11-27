<div class="m-4 h-100">
    <!-- Header Section -->
    <div class="card shadow-2 p-2 d-flex bg-secondary" style="display: flex; flex-direction: row; justify-content: space-between; align-items: center;">
        <h2 class="text-white">Gestion des hôtels</h2>
        <?php if($_SESSION["userRole"] == "admin") : ?>
            <button class="btn btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#exampleModal">Ajouter</button>
        <?php endif; ?>
    </div>

    <!-- Table Start -->
    <div class="card mt-2 bg-secondary">
        <div class="container-fluid bg-secondary pt-4 px-4">
            <div class="row">
                <div class="col">
                    <div class="bg-secondary rounded h-100 p-4">
                        <h6 class="mb-4 text-white">Liste des Hôtels</h6>
                        <table class="table table-bordered bg-secondary">
                            <thead class="bg-primary text-white">
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Nom Hôtel</th>
                                    <th scope="col">Adresse</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">Image</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody id="hotelTableBody" class="bg-secondary">
                                <?php foreach($hotels as $hotel) :  ?>
                                    <tr class="bg-secondary text-white">
                                        <th scope="row"><?=$hotel['id']?></th>
                                        <td><?=$hotel['nomHotel']?></td>
                                        <td><?=$hotel['adresseHotel']?></td>
                                        <td><?=$hotel['emailHotel']?></td>
                                        <td><?=$hotel['descriptionHotel']?></td>
                                        <td>Image</td>
                                        <td>
                                            <a href="<?=LINK?>hotel/del-<?=$hotel['id'] ?>" class="bi bi-trash-fill btn btn-outline-primary"></a>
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
                        <h1 class="modal-title fs-3 fw-bold w-100 text-center" id="exampleModalLabel">Ajout d'un hôtel</h1>
                    </div>
                </div>

                <!-- Body -->
                <div class="modal-body bg-secondary text-white px-5">
                    <form method="post" id="hotelForm" action="" enctype="multipart/form-data">
                        <input type="hidden" id="hotelId" name="hotelId">
                        <!-- Nom Hôtel -->
                        <div class="mb-4">
                            <label for="nomHotel" class="form-label fw-semibold">Nom de l'Hôtel</label>
                            <input type="text" name="nomHotel" class="form-control rounded-5 p-3 border-0 shadow-sm" id="Id_hotel" placeholder="Entrez le nom de l'hôtel">
                        </div>

                        <!-- Adresse -->
                        <div class="mb-4">
                            <label for="adressHotel" class="form-label fw-semibold">Adresse</label>
                            <input type="text" name="adresseHotel" class="form-control rounded-5 p-3 border-0 shadow-sm" id="Adress" placeholder="Entrez l'adresse">
                        </div>

                        <!-- Email -->
                        <div class="mb-4">
                            <label for="emailHotel" class="form-label fw-semibold">Email</label>
                            <input type="email" name="emailHotel" class="form-control rounded-5 p-3 border-0 shadow-sm" id="Email" placeholder="Entrez l'email">
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <label for="descriptionHotel" class="form-label fw-semibold">Description</label>
                            <textarea name="descriptionHotel" class="form-control rounded-5 p-3 border-0 shadow-sm" id="Description" rows="3" placeholder="Décrivez l'hôtel..."></textarea>
                        </div>

                        <!-- Image -->
                        <div class="mb-4">
                            <label for="photoHotel" class="form-label fw-semibold">Image</label>
                            <input type="file" name="photoHotel" class="form-control rounded-5 p-3 border-0 shadow-sm" id="Image">
                        </div>
                        
                        <select class="form-select form-select-lg mb-3" name="gestionnaire_id" aria-label="Large select example">
                            <?php foreach($utilisateurs as $utilisateur) : ?>
                                <option value="<?=$utilisateur['id']?>">
                                    <?= $utilisateur['nom']." ".$utilisateur['prenom'] ?>
                                </option>
                            <?php endforeach;?>   
                        </select>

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
                const nomHotel = row.find('td:nth-child(2)').text();
                const adresseHotel = row.find('td:nth-child(3)').text();
                const emailHotel = row.find('td:nth-child(4)').text();
                const descriptionHotel = row.find('td:nth-child(5)').text();

                // Remplir le modal avec les données de la ligne
                $('#hotelId').val(id); // Ajouter l'ID de l'hôtel au formulaire
                $('#Id_hotel').val(nomHotel);
                $('#Adress').val(adresseHotel);
                $('#Email').val(emailHotel);
                $('#Description').val(descriptionHotel);

                // Changer le texte du bouton en "Modifier"
                $('#formSubmitButton').text('Modifier');
                // Changer l'action du formulaire
                $('#hotelForm').attr('action', `<?=LINK?>hotel/edit-${id}`);

                // Afficher le modal
                $('#exampleModal').modal('show');
            });

            // Événement de clic sur le bouton d'ajout
            $('.btn-outline-primary').click(function() {
                // Réinitialiser le formulaire et le texte du bouton
                $('#hotelForm')[0].reset();
                $('#formSubmitButton').text('Ajouter');
                $('#hotelForm').attr('action', '');
            });
        });
    </script>
