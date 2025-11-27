<div class="breadcrumb-area bg-img bg-overlay jarallax" style="background-image: url(<?= LINK ?>assets/img/bg-img/12.jpg);" data-img-url="<?= LINK ?>assets/img/bg-img/12.jpg">
    <!-- Welcome Content -->
    <div class="container h-100">
        <div class="row h-100 align-items-center">
            <div class="col-12">
                <div class="breadcrumb-content text-center">
                    <h2 class="page-title">Nos hôtels</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Hôtels</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb Area End -->

<!-- Service Area Start -->
<section class="roberto-service-area section-padding-100-0">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <!-- Section Heading -->
                <div class="section-heading text-center wow fadeInUp" data-wow-delay="100ms">
                    <h6>LE CHOIX DU CONFORT</h6>
                    <h2>Vivre &amp; Profiter de la vie</h2>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Single Service Area -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="single-service-area mb-100 wow fadeInUp" data-wow-delay="300ms">
                    <img src="<?= LINK ?>assets/img/bg-img/21.jpg" alt="Restaurant &amp; Bar">
                    <div class="service-title d-flex align-items-center justify-content-center">
                        <h5>Restaurant &amp; Bar</h5>
                    </div>
                </div>
            </div>
            <!-- Single Service Area -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="single-service-area mb-100 wow fadeInUp" data-wow-delay="500ms">
                    <img src="<?= LINK ?>assets/img/bg-img/22.jpg" alt="Spa &amp; Fitness">
                    <div class="service-title d-flex align-items-center justify-content-center">
                        <h5>Spa &amp; Fitness</h5>
                    </div>
                </div>
            </div>
            <!-- Single Service Area -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="single-service-area mb-100 wow fadeInUp" data-wow-delay="700ms">
                    <img src="<?= LINK ?>assets/img/bg-img/23.jpg" alt="Pool &amp; Party">
                    <div class="service-title d-flex align-items-center justify-content-center">
                        <h5>Pool &amp; Party</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Service Area End -->

<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="section-heading text-center wow fadeInUp" data-wow-delay="100ms">
                <h6>Nos Hôtels</h6>
                <h2>LE BONHEUR &amp; LA TRANQUILLITÉ</h2>
            </div>
        </div>
    </div>
</div>
<div class="container py-5">
    <!-- Ligne d'images -->
    <div class="row g-4">
        <!-- Carte 1 -->
        <?php foreach($hotels as $hotel) :?>
            <div class="col-md-6">
                <div class="hotel-card">
                    <div class="hotel-image">
                        <img src="<?= $racine.htmlspecialchars($hotel["photoHotel"]) ?>" alt="Room Image">
                    </div>
                    <div class="hotel-info text-center">
                        <h5><?= $hotel["nomHotel"] ?></h5>
                        <p><?= $hotel["emailHotel"] ?></p>
                        <div class="hotel-buttons">
                            <a href="detailhot1/<?=$hotel["id"]?>" class="btn btn-primary btn-sm">Détails</a>
                            <a href="chambres/<?=$hotel["id"]?>" class="btn btn-secondary btn-sm">Voir les chambres</a>
                            
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach;?>    
    </div>
</div>

<!-- Styles -->
<style>
    .hotel-card {
        border: 1px solid #ddd;
        border-radius: 8px;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .hotel-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .hotel-image img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .hotel-card:hover .hotel-image img {
        transform: scale(1.1);
    }

    .hotel-info {
        padding: 20px;
    }

    .hotel-buttons .btn {
        margin: 5px;
        font-size: 14px;
    }

    .row.g-4 > * {
        padding-bottom: 1.5rem;
    }
</style>
