@extends('spark::layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-warning">
                <div class="panel-heading">Where's Your {{ ucfirst(Spark::teamString()) }}?</div>

                <div class="panel-body">
                    It looks like you don't have an {{ Spark::teamString() }}!

                    @if (Spark::createsAdditionalTeams())
                        You can create one in your <a href="/settings#/{{ str_plural(Spark::teamString()) }}">settings</a>.<br>
                        Give your new {{ ucfirst(Spark::teamString()) }} a name, hit Create, and then click CreateAR.
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
