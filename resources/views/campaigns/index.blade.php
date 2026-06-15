@extends('spark::layouts.app')

@section('content')
    <div>
        <a href="{{ route('advertisers.index') }}" class="btn btn-primary pull-right m-t-lg m-b-md m-r-lg">New Campaign</a>
        <campaigns-index></campaigns-index>
    </div>
@endsection