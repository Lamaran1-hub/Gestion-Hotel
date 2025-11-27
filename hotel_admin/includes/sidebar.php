<div class="container-fluid position-relative d-flex p-0">
     
        <!-- Sidebar Start -->
        <div class="sidebar pe-4 pb-3">
            <nav class="navbar bg-secondary navbar-dark">
                <a href="index.html" class="navbar-brand mx-4 mb-3">
                    <h3 class="text-primary"><i class="fa fa-user-edit me-2"></i>Awada</h3>
                </a>
                <div class="d-flex align-items-center ms-4 mb-4">
                    <div class="position-relative">
                        <img class="rounded-circle" src="https://static.vecteezy.com/system/resources/previews/000/566/995/original/vector-person-icon.jpg" alt="" style="width: 40px; height: 40px;">
                        <div class="bg-success rounded-circle border border-2 border-white position-absolute end-0 bottom-0 p-1"></div>
                    </div>
                    <div class="ms-3">
                        <h6 class="mb-0"><?=$_SESSION['userNom']." ".$_SESSION['userPrenom']?></h6>
                        <span><?=$_SESSION['userRole']?></span>
                    </div>
                </div>
                <div class="navbar-nav w-100">
                <a href="dash" class="nav-item nav-link"><i class="fa fa-th me-2"></i>DASHBOARD</a>
                    <a href="hotel" class="nav-item nav-link active"><i class="fa fa-tachometer-alt me-2"></i>HOTELS</a>
                    <a href="chambre" class="nav-item nav-link"><i class="fa fa-th me-2"></i>CHAMBRES</a>
                    <a href="reservation" class="nav-item nav-link"><i class="fa fa-th me-2"></i>RESERVATION</a>
                    <a href="Paiement" class="nav-item nav-link"><i class="fa fa-th me-2"></i>PAIEMENTS</a>
                    <a href="Note" class="nav-item nav-link"><i class="fa fa-th me-2"></i>NOTES</a>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class="far fa-file-alt me-2"></i>PARAMETRES</a>
                        <div class="dropdown-menu bg-transparent border-0">
                                <a href="utilisateur" class="dropdown-item">CLIENTS</a>
                                <a href="404.html" class="dropdown-item">404 Error</a>
                            <a href="blank.html" class="dropdown-item">Blank Page</a>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
        <!-- Sidebar End -->