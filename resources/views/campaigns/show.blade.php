@extends('spark::layouts.app')

@section('content')
    <campaigns-show :campaign-id="{{ $campaignId }}"></campaigns-show>
@endsection