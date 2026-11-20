<div class="row border-bottom">
  <nav class="navbar navbar-static-top white-bg" role="navigation" style="margin-bottom: 0">
    <div class="navbar-header">
      <a class="navbar-minimalize minimalize-styl-2 btn btn-primary" href="#"><i class="fa fa-bars"></i> </a>
    </div>
    <ul class="nav navbar-top-links navbar-right">
      <li>
        <span class="m-r-md welcome-message" style="font-weight:bold; margin-right: 15px;">{{auth()->user()?->name ?? 'Guest'}}</span>
      </li>
      <li class="dropdown" style="margin-right: 15px;">
        <a class="dropdown-toggle count-info" data-toggle="dropdown" href="#" style="padding: 14px 10px; position: relative;">
          <i class="fa fa-bell"></i>  
          <span class="label label-danger" style="position: absolute; top: 9px; right: 0;">{{$notificationData['notifications_count'] ?? 0}}</span>
        </a>
        <ul class="dropdown-menu dropdown-alerts">
          @isset($notificationData)
              @if (isset($notificationData['notif_npp_delay_start']) && count($notificationData['notif_npp_delay_start']) != 0)
                  @foreach ($notificationData['notif_npp_delay_start'] as $projectName => $items)
                    @php
                    $arr_id = [];
                    foreach ($items as $key => $value) {
                      array_push($arr_id, $value['id']);
                    }
                    @endphp
                    <li>
                      <a href="{{ (!empty($notificationData['link_delay_npp']) && \Illuminate\Support\Facades\Route::has($notificationData['link_delay_npp'])) ? route($notificationData['link_delay_npp'], ['id' => implode(',', $arr_id) ?? '']) : '#' }}">
                          {{$projectName;}} Delay Start ({{count($items);}})
                      </a>
                    </li>
                  @endforeach
                  <li class="dropdown-divider"></li> 
              @endif
              @if (isset($notificationData['notif_npp_delay_end']) && count($notificationData['notif_npp_delay_end']) != 0)
                  @foreach ($notificationData['notif_npp_delay_end'] as $projectName => $items)
                    @php
                    $arr_id = [];
                    foreach ($items as $key => $value) {
                      array_push($arr_id, $value['id']);
                    }
                    @endphp
                    <li>
                      <a href="{{ (!empty($notificationData['link_delay_npp']) && \Illuminate\Support\Facades\Route::has($notificationData['link_delay_npp'])) ? route($notificationData['link_delay_npp'], ['id' => implode(',', $arr_id) ?? '']) : '#' }}">
                          {{$projectName;}} Delay End ({{count($items);}})
                      </a>
                    </li>
                  @endforeach
                  <li class="dropdown-divider"></li> 
              @endif
              @if (isset($notificationData['notif_npp_closest_start']) && count($notificationData['notif_npp_closest_start']) != 0)
                @foreach ($notificationData['notif_npp_closest_start'] as $projectName => $items)
                  @php
                  $arr_id = [];
                  foreach ($items as $key => $value) {
                    array_push($arr_id, $value['id']);
                  }
                  @endphp
                  <li>
                    <a href="{{ (!empty($notificationData['link_delay_npp']) && \Illuminate\Support\Facades\Route::has($notificationData['link_delay_npp'])) ? route($notificationData['link_delay_npp'], ['id' => implode(',', $arr_id) ?? '']) : '#' }}">
                        {{$projectName;}} will start ({{count($items);}})
                    </a>
                  </li>
                @endforeach
                <li class="dropdown-divider"></li>
              @endif
              @if (isset($notificationData['notif_npp_closest_end']) && count($notificationData['notif_npp_closest_end']) != 0)
                @foreach ($notificationData['notif_npp_closest_end'] as $projectName => $items)
                  @php
                  $arr_id = [];
                  foreach ($items as $key => $value) {
                    array_push($arr_id, $value['id']);
                  }
                  @endphp
                  <li>
                    <a href="{{ (!empty($notificationData['link_delay_npp']) && \Illuminate\Support\Facades\Route::has($notificationData['link_delay_npp'])) ? route($notificationData['link_delay_npp'], ['id' => implode(',', $arr_id) ?? '']) : '#' }}">
                        {{$projectName;}} will end ({{count($items);}})
                    </a>
                  </li>
                @endforeach
                <li class="dropdown-divider"></li> 
              @endif
          @endisset
        </ul>
      </li>

      @auth
      <style>
        .navbar-top-links li.dropdown a.count-info {
          margin-right: 10px;
        }
      </style>
      <li style="margin-left: 10px;">
        <a href="{{ route('to.portal') }}">
          <i class="fa fa-sign-out"></i> Log out
        </a>
      </li>
      @endauth
      @guest
      <li style="margin-left: 10px;">
        <a href="{{ route('login.perform') }}">
          <i class="fa fa-sign-in"></i> Log in
        </a>
      </li>
      @endguest
    </ul>

  </nav>
</div>