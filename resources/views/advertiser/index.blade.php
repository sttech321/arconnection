@extends('spark::layouts.app')

@section('content')
    <spark-kiosk :user="user" inline-template>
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
                                <ul class="nav spark-settings-stacked-tabs" role="tablist">
                                    <!-- Announcements Link -->
                                    <li role="presentation" class="active">
                                        <a href="#campaigns" aria-controls="campaigns" role="tab" data-toggle="tab">
                                            <i class="fa fa-fw fa-btn fa-adn" style="color: red"></i>Campaigns Manager
                                        </a>
                                    </li>

                                    <!-- Metrics Link -->
                                    <li role="presentation">
                                        <a href="#ads" aria-controls="ads" role="tab" data-toggle="tab">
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
                        <!-- Campaigns -->
                        <div role="tabpanel" class="tab-pane active" id="campaigns">
                            <a href="#newCampaign" aria-controls="campaigns" role="tab" data-toggle="tab"
                               class="btn btn-primary pull-right m-t-lg m-b-md">New Campaign</a>
                            <campaigns-index :campaigns="{{ $campaigns }}"></campaigns-index>
                        </div>
                        <!-- New campaign -->
                        <div role="tabpanel" class="tab-pane" id="newCampaign">
                            <campaigns-and-ads></campaigns-and-ads>
                        </div>

                        <!-- Ads -->
                        <div role="tabpanel" class="tab-pane" id="ads">
                            <a href="#newAd1" aria-controls="ads" role="tab" data-toggle="tab"
                               class="btn btn-primary pull-right m-t-lg m-b-md">New ad</a>
                            <ads-index></ads-index>
                        </div>

                        <!-- New ad -->
                        <div role="tabpanel" class="tab-pane" id="newAd1">
                            <ads-create></ads-create>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </spark-kiosk>
@endsection
