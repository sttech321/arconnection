@extends('spark::layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <!-- Tabs -->
            <div class="col-md-4">
                <div class="panel panel-default panel-flush">
                    <div class="panel-heading">
                        Campaign and Ad Manager
                    </div>

                    <div class="panel-body">
                        <div class="spark-settings-tabs">
                            <ul class="nav spark-settings-stacked-tabs">
                                <!-- Announcements Link -->
                                <li class="active">
                                    <a href="{{ route('advertisers.index') }}#/campaigns">
                                        <i class="fa fa-fw fa-btn fa-adn" style="color: red"></i>Campaigns Manager
                                    </a>
                                </li>

                                <!-- Metrics Link -->
                                <li>
                                    <a href="{{ route('advertisers.index') }}#/ads">
                                        <i class="fa fa-fw fa-btn fa-play-circle-o" style="color: red"></i>Ads Manager
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Tab Panels -->
            <div class="col-md-8">
                <div class="tab-content">
                    <!-- Edit campaign -->
                    <div role="tabpanel" class="tab-pane active" id="editCampaign">
                        <campaigns-and-ads :campaign-id="{{ $campaignId }}"></campaigns-and-ads>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection