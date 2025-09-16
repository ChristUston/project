<div class="sidenav-menu">
    <div class="nav accordion" id="accordionSidenav">
        <div class="sidenav-menu-heading d-sm-none">Akun</div>
        <div class="sidenav-menu-heading">Core</div>

        <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseDashboards" aria-expanded="false" aria-controls="collapseDashboards">
            <div class="nav-link-icon"><i data-feather="activity"></i></div>
            Dashboards
            <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
        </a>
        <div class="collapse" id="collapseDashboards" data-bs-parent="#accordionSidenav">
            <nav class="sidenav-menu-nested nav accordion" id="accordionSidenavPages">
                <a class="nav-link" href="dashboard-1.html">
                    Leaderboard
                </a>
                <a class="nav-link" href="dashboard-2.html">Poin Driver</a>
            </nav>
        </div>

        <div class="sidenav-menu-heading">Custom</div>

        <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseApps" aria-expanded="false" aria-controls="collapseApps">
            <div class="nav-link-icon"><i data-feather="globe"></i></div>
            Applications
            <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
        </a>
        <div class="collapse" id="collapseApps" data-bs-parent="#accordionSidenav">
            <nav class="sidenav-menu-nested nav accordion" id="accordionSidenavAppsMenu">
                <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#appsCollapsePostsManagement" aria-expanded="false" aria-controls="appsCollapsePostsManagement">
                    Kelola Driver
                    <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="appsCollapsePostsManagement" data-bs-parent="#accordionSidenavAppsMenu">
                    <nav class="sidenav-menu-nested nav">
                        <a class="nav-link" href="{{ route('drivers.index') }}">Kelola Data Driver</a>
                        <a class="nav-link" href="{{ route('perjalanans.index') }}">Perjalanan Driver</a>
                    </nav>
                </div>
                
                <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#appsCollapseUserManagement" aria-expanded="false" aria-controls="appsCollapseUserManagement">
                    Kelola Pengguna
                    <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="appsCollapseUserManagement" data-bs-parent="#accordionSidenavAppsMenu">
                    <nav class="sidenav-menu-nested nav">
                        <a class="nav-link" href="{{ route('usermanagement') }}">Kelola Akun Pengguna</a>
                        <a class="nav-link" href="{{ route('aksesmanagement') }}">Kelola Akses Pengguna</a>
                    </nav>
                </div>
            </nav>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const currentUrl = window.location.href.split('?')[0];
        const navLinks = document.querySelectorAll('.sidenav-menu .nav-link');

        navLinks.forEach(link => {
            if (link.href === currentUrl) {
                link.classList.add('active');

                // Dapatkan elemen induk terdekat dengan kelas .collapse
                let collapseParent = link.closest('.collapse');
                
                // Iterasi ke atas untuk membuka semua collapse yang diperlukan
                while (collapseParent) {
                    // Tambahkan kelas 'show' untuk membuka collapse
                    collapseParent.classList.add('show');
                    
                    // Dapatkan tautan yang mengontrol collapse ini
                    const parentLink = document.querySelector(`a[data-bs-target="#${collapseParent.id}"]`);
                    
                    if (parentLink) {
                        // Hapus kelas 'collapsed' dan atur 'aria-expanded' menjadi true
                        parentLink.classList.remove('collapsed');
                        parentLink.setAttribute('aria-expanded', 'true');
                    }
                    
                    // Pindah ke elemen kakek (grandparent) collapse
                    collapseParent = collapseParent.parentElement.closest('.collapse');
                }
            }
        });
        
        feather.replace();
    });
</script>