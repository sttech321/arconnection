<!-- Teams -->
<li class="dropdown-header">{{ ucfirst(str_plural(Spark::teamString())) }}</li>

<!-- Create Team -->
@if (Spark::createsAdditionalTeams())
    <li  style="font-size:1.2em;">
        <a href="/settings#/{{str_plural(Spark::teamString())}}">
            <i class="fa fa-fw fa-btn fa-plus"></i>Create {{ ucfirst(Spark::teamString()) }}
        </a>
    </li>
@endif



<!-- Switch Current Team -->
@if (Spark::showsTeamSwitcher())
  <div style="overflow-y:auto; min-height:50px; max-height:450px; min-width:300px; max-width:360px; padding-left:10px; color:rgb(30,30,30);text-decoration: none;">
    <li v-for="team in teams" class="" style="font-size:1.2em;">

        <a :href="'/{{ str_plural(Spark::teamString()) }}/'+ team.id +'/switch'">
            <span v-if="user.current_team_id == team.id" style="color:rgb(50,50,50); font-weight:500; ">
                <i class="fa fa-fw fa-btn fa-check text-success"></i>@{{ team.name }}
            </span>

            <span v-else style="color:rgb(30,30,30); text-decoration: none;">
                <img :src="team.photo_url" class="spark-team-photo-xs"><i class="fa fa-btn"></i>@{{ team.name }}
            </span>
        </a>

    </li>
</div>
@endif

<li class="divider"></li>
