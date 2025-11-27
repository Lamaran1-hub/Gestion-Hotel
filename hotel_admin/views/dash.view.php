<div class="container">
    <!-- Header -->
    <div class="card-header bg-dark text-white">
        <h3 class="text-center">DASHBOARD</h3>
    </div>

    <!-- Dashboard Content -->
    <div class="row g-4 mt-4">
        <!-- Clients Card -->
        <div class="col-md-4">
            <div class="card shadow-lg border-0 rounded-3 hover-card">
                <div class="card-header bg-primary bg-primary">
                    <h4 class="mb-0">Clients</h4>
                </div>
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <i class="bi bi-person-fill display-4 text-light"></i>
                    </div>
                    <div class="text-center bg-primary">
                        <h2 class="mb-0"><?=$clients_count?></h2>
                        <p class="mb-0">Total Clients</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hotels Card -->
        <div class="col-md-4">
            <div class="card shadow-lg border-0 rounded-3 hover-card">
                <div class="card-header bg-primary bg-primary">
                    <h4 class="mb-0">Hotels</h4>
                </div>
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <i class="bi bi-house-door-fill display-4 text-light"></i>
                    </div>
                    <div class="text-center bg-primary">
                        <h2 class="mb-0"><?=$hotels_count?></h2>
                        <p class="mb-0">Total Hotels</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rooms Card -->
        <div class="col-md-4">
            <div class="card shadow-lg border-0 rounded-3 hover-card">
                <div class="card-header bg-primary bg-primary">
                    <h4 class="mb-0">Chambres</h4>
                </div>
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <i class="bi bi-house-door-fill display-4 text-light"></i>
                    </div>
                    <div class="text-center bg-primary">
                        <h2 class="mb-0"><?=$chambres_count?></h2>
                        <p class="mb-0">Total Rooms</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Card -->
        <div class="col-md-4">
            <div class="card shadow-lg border-0 rounded-3 hover-card">
                <div class="card-header bg-primary bg-primary">
                    <h4 class="mb-0">Paiements</h4>
                </div>
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <i class="bi bi-credit-card-fill display-4 text-light"></i>
                    </div>
                    <div class="text-center bg-primary">
                        <h2 class="mb-0"><?=$paiements_count?></h2>
                        <p class="mb-0">Total Payments</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Notes Card -->
        <div class="col-md-4">
            <div class="card shadow-lg border-0 rounded-3 hover-card">
                <div class="card-header bg-primary bg-primary">
                    <h4 class="mb-0">Notes</h4>
                </div>
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <i class="bi bi-star-fill display-4 text-light"></i>
                    </div>
                    <div class="text-center bg-primary">
                        <h2 class="mb-0">50</h2>
                        <p class="mb-0">Total Ratings</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reservations Card -->
        <div class="col-md-4">
            <div class="card shadow-lg border-0 rounded-3 hover-card">
                <div class="card-header bg-primary bg-primary">
                    <h4 class="mb-0">Réservations</h4>
                </div>
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <i class="bi bi-calendar-check-fill display-4 text-light"></i>
                    </div>
                    <div class="text-center bg-primary">
                        <h2 class="mb-0"><?=$reservation_count?></h2>
                        <p class="mb-0">Total Reservations</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add CSS for hover effect and animations -->
<style>
    .hover-card {
        transition: transform 0.3s ease-in-out;
    }
    .hover-card:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
    }

    .card-header {
        text-align: center;
        font-size: 1.25rem;
    }

    .text-center p {
        font-size: 1rem;
        color: rgba(255, 255, 255, 0.7);
    }

    .card-body i {
        font-size: 3rem;
    }
</style>
