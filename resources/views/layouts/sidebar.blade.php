<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('dashboard') }}">

        <div class="sidebar-brand-text">Sistem Informasi <sup>Operasional</sup></div>
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item {{ Request::is('dashboard') || Request::is('marketing/dashboard') ? 'active' : '' }}">
        <a class="nav-link {{ Request::is('dashboard') || Request::is('marketing/dashboard') ? '' : 'collapsed' }}" href="#" data-toggle="collapse" data-target="#collapseDashboards"
            aria-expanded="true" aria-controls="collapseDashboards">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Pusat Kendali</span>
        </a>
        <div id="collapseDashboards" class="collapse {{ Request::is('dashboard') || Request::is('marketing/dashboard') ? 'show' : '' }}" aria-labelledby="headingDashboards" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Pilih Dashboard:</h6>
                <a class="collapse-item {{ Request::is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard Utama</a>
                {{-- @if(in_array(auth()->user()->role, ['finance', 'sdm', 'marketing', 'superAdmin']))
                <a class="collapse-item {{ Request::is('marketing/dashboard') ? 'active' : '' }}" href="{{ route('marketing.dashboard') }}">Dashboard Marketing</a>
                @endif --}}
                @if(in_array(auth()->user()->role, ['finance', 'sdm', 'marketing', 'os', 'superAdmin']))
                <a class="collapse-item {{ Request::is('finance/dashboard') ? 'active' : '' }}" href="{{ route('finance.dashboard') }}">Dashboard Finance</a>
                @endif
            </div>
        </div>
    </li>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">Operasional & Data</div>

    @if(in_array(auth()->user()->role, ['sdm', 'superAdmin']))
    <li class="nav-item {{ Request::is('sdm*') ? 'active' : '' }}">
        <a class="nav-link {{ Request::is('sdm*') ? '' : 'collapsed' }}" href="#" data-toggle="collapse" data-target="#collapseSDM"
            aria-expanded="true" aria-controls="collapseSDM">
            <i class="fas fa-fw fa-user-cog"></i>
            <span>Divisi SDM</span>
        </a>
        <div id="collapseSDM" class="collapse {{ Request::is('sdm*') ? 'show' : '' }}" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Penggajian:</h6>
                <a class="collapse-item {{ Request::is('sdm/gaji') ? 'active' : '' }}" href="{{ route('sdm.gaji.index') }}">Data Slip Gaji</a>
                <hr class="sidebar-divider mb-1">
                <h6 class="collapse-header">Target Performa:</h6>
                <a class="collapse-item {{ Request::is('sdm/kpi*') ? 'active' : '' }}" href="{{ route('sdm.target.index') }}">Set Target KPI</a>
            </div>
        </div>
    </li>
    @endif

    <li class="nav-item {{ Request::is('marketing*') ? 'active' : '' }}">
        <a class="nav-link {{ Request::is('marketing*') ? '' : 'collapsed' }}" href="#" data-toggle="collapse" data-target="#collapseMarketing"
            aria-expanded="true" aria-controls="collapseMarketing">
            <i class="fas fa-fw fa-bullhorn"></i>
            <span>Divisi Marketing</span>
        </a>
        <div id="collapseMarketing" class="collapse {{ Request::is('marketing*') ? 'show' : '' }}" aria-labelledby="headingMarketing" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Manajemen Data:</h6>
                @if(in_array(auth()->user()->role, ['finance', 'sdm', 'marketing', 'superAdmin']))
                <a class="collapse-item {{ Request::is('marketing') ? 'active' : '' }}" href="{{ route('marketing.index') }}">Data Majelis</a>
                @endif
                <a class="collapse-item {{ Request::is('marketing/donatur*') ? 'active' : '' }}" href="{{ route('marketing.donatur.index') }}">
                    <span>Data Donatur Pribadi</span>
                </a>
            </div>
        </div>
    </li>

    @if(in_array(auth()->user()->role, ['finance', 'sdm', 'superAdmin']))
    <li class="nav-item {{ Request::is('finance*') ? 'active' : '' }}">
        <a class="nav-link {{ Request::is('finance*') ? '' : 'collapsed' }}" href="#" data-toggle="collapse" data-target="#collapseFinance"
            aria-expanded="true" aria-controls="collapseFinance">
            <i class="fas fa-fw fa-wallet"></i>
            <span>Divisi Finance</span>
        </a>
        <div id="collapseFinance" class="collapse {{ Request::is('finance*') ? 'show' : '' }}" aria-labelledby="headingFinance" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Keuangan Celengan:</h6>
                <a class="collapse-item {{ Request::is('finance/celengan*') ? 'active' : '' }}" href="{{ route('finance.celengan.index') }}">Keuangan Marketing</a>

                <h6 class="collapse-header">Keuangan SPP Bimba:</h6>
                <a class="collapse-item {{ Request::is('finance/spp/siswa*') ? 'active' : '' }}" href="{{ route('finance.spp.siswa.index') }}">Data Siswa</a>
                <a class="collapse-item {{ Request::is('finance/spp/bayar*') ? 'active' : '' }}" href="{{ route('finance.spp.bayar.index') }}">Pembayaran SPP</a>
                <a class="collapse-item {{ Request::is('finance/spp/laporan*') ? 'active' : '' }}" href="{{ route('finance.spp.laporan.index') }}">Laporan Bulanan</a>
            </div>
        </div>
    </li>
    @endif

    @if(in_array(auth()->user()->role, ['admin', 'sdm', 'superAdmin']))
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseAdmin"
            aria-expanded="true" aria-controls="collapseAdmin">
            <i class="fas fa-fw fa-folder"></i>
            <span>Divisi Admin</span>
        </a>
        <div id="collapseAdmin" class="collapse {{ Request::is('admin/pemesanan*') ? 'show' : '' }}" aria-labelledby="headingAdmin" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Logistik:</h6>

                {{-- Menu Unit Reguler (Lama) --}}
                <a class="collapse-item {{ Request::is('admin/pemesanan*') && request('tipe') == 'lama' ? 'active' : '' }}"
                href="{{ route('admin.pemesanan.index', ['tipe' => 'lama']) }}">
                <i class="fas fa-boxes mr-1"></i> Pesanan Barang
                </a>

                {{-- Menu Unit Baru --}}
                <a class="collapse-item {{ Request::is('admin/pemesanan*') && request('tipe') == 'baru' ? 'active' : '' }}"
                href="{{ route('admin.pemesanan.index', ['tipe' => 'baru']) }}">
                <i class="fas fa-store mr-1"></i> Pesanan Unit Baru
                </a>

                <hr class="sidebar-divider mb-1">
                <h6 class="collapse-header">Pelaporan:</h6>
                <a class="collapse-item {{ Request::is('admin/pemesanan/laporan*') ? 'active' : '' }}"
                href="{{ route('admin.pemesanan.laporan') }}">Laporan Pesanan</a>
            </div>
        </div>
    </li>
    @endif

    @if(in_array(auth()->user()->role, ['os', 'sdm', 'superAdmin']))
    <li class="nav-item {{ Request::is('os*') ? 'active' : '' }}">
        <a class="nav-link {{ Request::is('os*') ? '' : 'collapsed' }}" href="#" data-toggle="collapse" data-target="#collapseOS"
            aria-expanded="true" aria-controls="collapseOS">
            <i class="fas fa-fw fa-hand-holding-usd"></i>
            <span>Divisi OS</span>
        </a>
        <div id="collapseOS" class="collapse {{ Request::is('os*') ? 'show' : '' }}" aria-labelledby="headingOS" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Keuangan Celengan:</h6>
                <a class="collapse-item {{ Request::is('os/celengan*') ? 'active' : '' }}" href="{{ route('finance.celengan.index') }}">Penukaran Celengan</a>
            </div>
        </div>
    </li>
    @endif

    @if(in_array(auth()->user()->role, ['surveyor', 'superAdmin']))
    <li class="nav-item {{ Request::is('surveyor*') ? 'active' : '' }}">
        <a class="nav-link {{ Request::is('surveyor*') ? '' : 'collapsed' }}" href="#" data-toggle="collapse" data-target="#collapseSurveyor"
            aria-expanded="true" aria-controls="collapseSurveyor">
            <i class="fas fa-fw fa-map-marked-alt"></i>
            <span>Divisi Surveyor</span>
        </a>
        <div id="collapseSurveyor" class="collapse {{ Request::is('surveyor*') ? 'show' : '' }}" aria-labelledby="headingSurveyor" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Survey lokasi:</h6>
                <a class="collapse-item {{ Request::is('surveyor/bimba*') ? 'active' : '' }}" href="{{ route('surveyor.bimba.index') }}">Lokasi Bimba</a>
                <a class="collapse-item {{ Request::is('surveyor/tk*') ? 'active' : '' }}" href="{{ route('surveyor.tk.index') }}">
                    Survey TK/PAUD
                </a>
            </div>
        </div>
    </li>
    @endif

    @if(in_array(auth()->user()->role, ['admin', 'sdm', 'superAdmin']))
    <hr class="sidebar-divider">
    <div class="sidebar-heading">Pengaturan</div>

    <li class="nav-item {{ Request::is('user*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('user.index') }}">
            <i class="fas fa-fw fa-user"></i>
            <span>Manajemen User</span>
        </a>
    </li>
    @endif

    <hr class="sidebar-divider d-none d-md-block">

    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
