<nav class="navbar-default navbar-static-side" role="navigation">
  <div class="sidebar-collapse">
    <ul class="nav metismenu" id="side-menu">
      <li class="nav-header">
        <div class="dropdown profile-element">
          <img alt="image" class="rounded-circle" src="{{asset('image/user.png')}}"/>
          <a data-toggle="dropdown" class="dropdown-toggle" href="#">
            <span class="block m-t-xs font-bold">{{auth()->user()->name}}</span>
            <span class="text-muted text-xs block">
              {{ optional(auth()->user()->detail_department)->code ?? optional(auth()->user()->department)->name ?? '' }}
              @if(!empty(auth()->user()->npk))
                {{ auth()->user()->npk }}
              @endif
            </span>
          </a>
        </div>
        <div class="logo-element">KP</div>
      </li>

    @auth

        <!-- DASHBOARD (SINGLE MENU) -->
        <li class="{{ request()->routeIs('home.dashboard') ? 'active' : '' }}">
            <a href="{{ route('home.dashboard') }}">
                <i class="fa fa-area-chart"></i>
                <span class="nav-label">Dashboard</span>
            </a>
        </li>

        <!-- TECHNICAL DOCUMENT (TOP-LEVEL DROPDOWN) -->
        <li class="{{ request()->routeIs(['dfmea.*', 'pfmea.*', 'qcpc.*']) ? 'active' : '' }}">
            <a href="#">
                <i class="fa fa-folder-open"></i>
                <span class="nav-label">Technical Document</span>
                <span class="fa arrow"></span>
            </a>
            <ul class="nav nav-second-level collapse {{ request()->routeIs(['dfmea.*', 'pfmea.*', 'qcpc.*']) ? 'in' : '' }}">
                <li class="{{ request()->routeIs('dfmea.*') ? 'active' : '' }}">
                    <a href="{{ route('dfmea.index') }}">
                        <i class="fa fa-circle-o"></i> DFMEA
                    </a>
                </li>
                <li class="{{ request()->routeIs('pfmea.*') ? 'active' : '' }}">
                    <a href="{{ route('pfmea.index') }}">
                        <i class="fa fa-circle-o"></i> PFMEA
                    </a>
                </li>
                <li class="{{ request()->routeIs('qcpc.*') ? 'active' : '' }}">
                    <a href="{{ route('qcpc.index') }}">
                        <i class="fa fa-circle-o"></i> QCPC
                    </a>
                </li>
            </ul>
        </li>



        <!-- MANAGE DATA (SINGLE MENU - UNIFIED MASTER HUB) -->
        @if(\App\Http\Controllers\Master\ManageDataController::canUserAccessManageData())
        <li class="{{ request()->routeIs('claim.manage-data.*') ? 'active' : '' }}">
            <a href="{{ route('claim.manage-data.index') }}">
                <i class="fa fa-database"></i>
                <span class="nav-label">Manage Data</span>
            </a>
        </li>
        @endif

    @endauth

    </ul>
  </div>
</nav>
