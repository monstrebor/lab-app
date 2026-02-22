<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm px-3 position-relative">
    <div class="btn btn-sm text-white p-1 position-absolute top-50 start-0 translate-middle-y z-50">
        <button id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
    </div>

    <div class="d-flex align-items-center justify-content-between w-100">
        <a class="navbar-brand fw-bold text-2xl tracking-wide ms-5" href="index.php?url=dashboard">LAB-APP</a>

        <div class="d-none d-md-flex align-items-center rounded p-1 bg-blue-600 transition-all">
            <div id="searchIcon" class="cursor-pointer text-sm text-white me-2 flex items-center">
                <i class="fas fa-search fa-lg"></i><p class="ml-2">Search</p>
            </div>
            <input type="text" id="searchInput"
                class="form-control border-0 shadow-none w-0 opacity-0 transition-all duration-300 ease-in-out"
                placeholder="Search...">
        </div>

        <div class="d-flex align-items-center gap-1">
            <button class="btn btn-sm btn-outline-light p-1" id="darkToggle">
                <i class="fas fa-moon"></i>
            </button>
            <button class="btn btn-sm btn-outline-light p-1" id="fullscreenBtn">
                <i class="fas fa-expand"></i>
            </button>
            <div class="dropdown">
                <button class="btn btn-sm btn-outline-light dropdown-toggle d-flex align-items-center gap-1 p-1"
                    data-bs-toggle="dropdown">
                    <i class="fas fa-user-circle fs-5"></i>
                    <span class="d-none d-md-inline"><?= htmlspecialchars($_SESSION['user']['name'] ?? 'User'); ?></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow">
                    <li><a class="dropdown-item" href="#">Profile</a></li>
                    <li><a class="dropdown-item" href="#">Settings</a></li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>