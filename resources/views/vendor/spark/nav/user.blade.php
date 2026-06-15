<!-- NavBar For Authenticated Users -->
<spark-navbar
    :user="user"
    :teams="teams"
    :current-team="currentTeam"
    :has-unread-notifications="hasUnreadNotifications"
    :has-unread-announcements="hasUnreadAnnouncements"
    inline-template>

    <nav class="navbar navbar-inverse navbar-fixed-top">
        <div class="container" v-if="user">
            <div class="navbar-header">
                <!-- Collapsed Hamburger -->
                <div class="hamburger" style="color:#df0000">
                    <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#spark-navbar-collapse">
                        <span class="sr-only">Toggle Navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                </div>

                <!-- Branding Image -->
                @include('spark::nav.brand')
            </div>

            <div class="collapse navbar-collapse" id="spark-navbar-collapse" style="font-size:1.2em;">
                <!-- Left Side Of Navbar -->
                <ul class="nav navbar-nav">
                @if(!Auth::user()->isAdmin())
                    @includeIf('spark::nav.user-left')
                    @endif
                </ul>

                <!-- Right Side Of Navbar -->
                <ul class="nav navbar-nav navbar-right">
                    @includeIf('spark::nav.user-right')

                    <!-- Notifications -->
                    @if(!Auth::user()->isAdmin())
                        <li style="background-color:rgb(245, 245, 252)">
                            <a @click="showNotifications" class="has-activity-indicator">
                                <div class="navbar-icon">
                                    <i class="activity-indicator" v-if="hasUnreadNotifications || hasUnreadAnnouncements" style="background-color:#31a832"></i>
                                    <i class="icon fa fa-bell"></i>
                                </div>
                            </a>
                        </li>
                    @endif
                    <li class="dropdown" style="background-color:rgb(252, 252, 252)">
                        <!-- User Photo / Name -->
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false">
                            <img :src="user.photo_url" class="spark-nav-profile-photo m-r-xs">
                            <span class="caret"> </span> <span style="padding-left:5px;font-size:.6em"> {{ Auth::user()->name }}</span >
                        </a>

                        <ul class="dropdown-menu" role="menu">
                            <!-- Impersonation -->
                            @if (session('spark:impersonator'))
                                <li class="dropdown-header">Impersonation</li>

                                <!-- Stop Impersonating -->
                                <li>
                                    <a href="/spark/kiosk/users/stop-impersonating">
                                        <i class="fa fa-fw fa-btn fa-user-secret"></i>Back To My Account
                                    </a>
                                </li>

                                <li class="divider"></li>
                            @endif

                            <!-- Developer -->
                            @if (Spark::developer(Auth::user()->email))
                                @include('spark::nav.developer')
                            @endif

                            @if (!Auth::user()->hasAnyRole([App\User::LICENSED_ROLE, App\User::LICENSED_GOLD_ROLE, App\User::LICENSED_PLATINUM_ROLE]))
                                <!-- Subscription Reminders -->
                                @if(!Auth::user()->isAdmin())
                                    @include('spark::nav.subscriptions')
                                @endif
                            @endif

                            <!-- Settings -->
                            <li class="dropdown-header">Settings</li>

                            <!-- Your Settings -->
                            <li>
                                <a href="/settings">
                                    <i class="fa fa-fw fa-btn fa-cog"></i>Your Settings
                                </a>
                            </li>

                            <li class="divider"></li>

                            @if(auth()->user()->hasRole('advertiser'))
                                @include('spark::nav.advertiser')
                            @endif

                            @if (Spark::usesTeams() && (Spark::createsAdditionalTeams() || Spark::showsTeamSwitcher()))
                                <!-- Team Settings -->
                                @if(!Auth::user()->isAdmin())
                                 @include('spark::nav.teams')
                                @endif
                            @endif

                            @if (Spark::hasSupportAddress())
                                <!-- Support -->
                                @include('spark::nav.support')
                            @endif

                            <!-- Logout -->
                            <li>
                                <a href="/logout">
                                    <i class="fa fa-fw fa-btn fa-sign-out"></i>Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</spark-navbar>
