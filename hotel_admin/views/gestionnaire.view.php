<div class="m-4 h-100">
    <div class="card shadow-2 p-2 d-flex bg-secondary" style="display:flex;flex-direction:row;justify-content:space-between;align-item:center">
        <div style="align-item:center;">
            <h2>Gestions des gestionnaires</h2>
        </div>
        <div>
            <button class="btn btn-outline-primary  type="button"  data-bs-toggle="modal" data-bs-target="#exampleModal"">Ajouter</button>
        </div>
    </div>
    <div class="card mt-2 bg-secondary">
          <!-- Table Start -->
          <div class="container-fluid pt-4 px-4">
                <div class="row">
                    <div class="">
                        <div class="bg-secondary rounded h-100 p-4">
                            <h6 class="mb-4">Bordered Table</h6>
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Nom Hotel</th>
                                        <th scope="col">Adress</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Description</th>
                                        <th scope="col">Image</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php foreach($gestionnaires as $gestionnaire) :  ?>
                                        <tr>
                                            <th scope="row"><?=$gestionnaire['id']?></th>
                                            <td><?=$gestionnaire['nomHotel']?></td>
                                            <td><?=$gestionnaire['adresseHotel']?></td>
                                            <td><?=$gestionnaire['emailHotel']?></td>
                                            <td><?=$gestionnaire['descriptionHotel']?></td>
                                            <td>ImaGE</td>
                                            <td>
                                                <a href="<?=LINK?>ge$gestionnaire/del-<?=$gestionnaire['id'] ?>" class="bi bi-trash-fill btn btn-outline-primary"></a>
                                                <a href="ge$gestionnaire-edit<?=$gestionnaire['id'] ?>" class="bi bi-pen-fill btn btn-outline-primary"></a>
                                            </td>
                                        </tr>
                                    <?php endforeach;?>   
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Table End -->
    </div>
</div>
<!-- Modal -->
<div class="modal fade " id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog bg-secondary">
    <div class="modal-content bg-secondary">
      <div class="modal-header bg-secondary">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Ajout d'un gestionnaire</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body bg-secondary">
        ...
      </div>
      <div class="modal-footer bg-secondary">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div>
  </div>
</div>