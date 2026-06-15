@extends('spark::layouts.app')

@section('content')
    <ads-show :ad-id="{{ $adId }}"></ads-show>
@endsection