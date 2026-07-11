<!-- ===================================================
     NAVBAR KOSTEASE
=================================================== -->

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">

    <div class="container-fluid">

        <!-- Tombol Sidebar (untuk versi mobile, nanti kita aktifkan) -->
        <button class="btn btn-primary d-lg-none me-3">
            <i class="bi bi-list"></i>
        </button>

        <!-- Search -->
        <form class="d-none d-md-flex" role="search">

            <div class="input-group">

                <span class="input-group-text bg-white border-0">
                    <i class="bi bi-search"></i>
                </span>

                <input
                    class="form-control border-0 shadow-none"
                    type="search"
                    placeholder="Cari penghuni, kamar..."
                    aria-label="Search">

            </div>

        </form>

        <!-- Menu kanan -->
        <div class="ms-auto d-flex align-items-center">

            <!-- Jam -->
            <div class="me-4 text-white">

                <i class="bi bi-clock-history"></i>

                <span id="clock"></span>

            </div>

            <!-- Tanggal -->
            <div class="me-4 text-white">

                <i class="bi bi-calendar-event"></i>

                <?php
                date_default_timezone_set("Asia/Jakarta");
                echo date("d F Y");
                ?>

            </div>

            <!-- Notifikasi -->
            <div class="dropdown me-4">

                <a
                    href="#"
                    class="text-white text-decoration-none"
                    data-bs-toggle="dropdown">

                    <i class="bi bi-bell-fill fs-5"></i>

                    <span class="badge bg-danger rounded-pill">

                        3

                    </span>

                </a>

                <ul class="dropdown-menu dropdown-menu-end">

                    <li>

                        <h6 class="dropdown-header">

                            Notifikasi

                        </h6>

                    </li>

                    <li>

                        <a class="dropdown-item">

                            Pembayaran Budi jatuh tempo

                        </a>

                    </li>

                    <li>

                        <a class="dropdown-item">

                            Kamar A02 kosong

                        </a>

                    </li>

                    <li>

                        <a class="dropdown-item">

                            Penghuni baru ditambahkan

                        </a>

                    </li>

                </ul>

            </div>

            <!-- Admin -->
            <div class="dropdown">

                <a
                    href="#"
                    class="d-flex align-items-center text-white text-decoration-none"
                    data-bs-toggle="dropdown">

                    <img
                        src="../assets/img/avatar.png"
                        width="45"
                        height="45"
                        class="rounded-circle border border-3 border-light">

                    <span class="ms-3">

                        Administrator

                    </span>

                </a>

                <ul class="dropdown-menu dropdown-menu-end">

                    <li>

                        <a class="dropdown-item" href="#">

                            <i class="bi bi-person"></i>

                            Profil

                        </a>

                    </li>

                    <li>

                        <a class="dropdown-item" href="#">

                            <i class="bi bi-gear"></i>

                            Pengaturan

                        </a>

                    </li>

                    <li>

                        <hr class="dropdown-divider">

                    </li>

                    <li>

                        <a
                            class="dropdown-item text-danger"
                            href="../auth/logout.php">

                            <i class="bi bi-box-arrow-right"></i>

                            Logout

                        </a>

                    </li>

                </ul>

            </div>

        </div>

    </div>

</nav>