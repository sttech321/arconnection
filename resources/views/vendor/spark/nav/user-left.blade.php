<!-- Left Side Of Navbar -->
<?php $currentTeam = auth()->user()->currentTeam; ?>
@if($currentTeam)
<div class="text-center"
style="font-size:.6em; font-weight:normal; margin-top:18px; width:90px; overflow:wrap;">ARGroup<br>
<strong>{{$currentTeam->name}}</strong>
</div>
@endif
