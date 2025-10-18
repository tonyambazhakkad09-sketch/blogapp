<nav class="navbar navbar-fixed-top">
    <div class="container-fluid">
        <div class="navbar-btn">
            <button type="button" class="btn-toggle-offcanvas"><i class="lnr lnr-menu fa fa-bars"></i></button>
        </div>

        <div class="navbar-brand">
          
        </div>
        
        <div class="navbar-right">
            <!-- <form id="navbar-search" class="navbar-form search-form">
                <input value="" class="form-control" placeholder="Search here..." type="text">
                <button type="button" class="btn btn-default"><i class="icon-magnifier"></i></button>
            </form>                 -->

            <div id="navbar-menu">
                <ul class="nav navbar-nav">
      
              
                    <li class="dropdown">
                        <a href="javascript:void(0);" class="dropdown-toggle icon-menu" data-toggle="dropdown">
                            <i class="icon-bell"></i>
                            <span class="notification-dot"></span>
                        </a>
              
                    </li>
                    
                    <li class="dropdown">
                        <a href="javascript:void(0);" class="dropdown-toggle icon-menu" data-toggle="dropdown"><i class="icon-equalizer"></i></a>
                        <ul class="dropdown-menu user-menu menu-icon">
                            <li class="menu-heading"> SETTINGS</li>
                            <!-- <li><a href="javascript:void(0);"><i class="icon-note"></i> <span>Basic</span></a></li> -->

                            <!-- <li><a href="javascript:void(0);"><i class="icon-login"></i> <span>Log Out</span></a></li> -->

                            <li>
                        <a href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();"  title="Logout">
                            <i class="icon-login"> Logout </i>
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>

                    </li>

      
                        </ul>
                    </li>
               
                </ul>
            </div>
        </div>
    </div>
</nav>
