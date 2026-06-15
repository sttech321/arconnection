<spark-resume-subscription :user="user" :team="team" :plans="plans" :billable-type="billableType" inline-template>
    <div class="panel panel-default">
        <div class="panel-heading">
            <div class="pull-left" :class="{'btn-table-align': hasMonthlyAndYearlyPlans}">
                Resume Subscription
            </div>

            <!-- Interval Selector Button Group -->
            <div class="pull-right">
                <div class="btn-group" v-if="hasMonthlyAndYearlyPlans">
                    <!-- Monthly Plans -->
                    <button type="button" class="btn btn-default" @click="showMonthlyPlans" :class="{'active': showingMonthlyPlans}">

                        Monthly
                    </button>

                    <!-- Yearly Plans -->
                    <button type="button" class="btn btn-default" @click="showYearlyPlans" :class="{'active': showingYearlyPlans}">

                        Yearly
                    </button>
                </div>
            </div>

            <div class="clearfix"></div>
        </div>

        <div class="panel-body table-responsive">
            <!-- Plan Error Message - In General Will Never Be Shown -->
            <div class="alert alert-danger" v-if="planForm.errors.has('plan')">
                @{{ planForm.errors.get('plan') }}
            </div>

            <!-- Cancellation Information -->
            <div class="p-b-lg">
                You have cancelled your subscription to the
                <strong>@{{ activePlan.name }} (@{{ activePlan.interval | capitalize }})</strong> plan.
            </div>

            <div class="p-b-lg">
                The benefits of your subscription will continue until your current billing period ends on
                <strong>@{{ activeSubscription.ends_at | date }}</strong>. You may resume your subscription at no
                extra cost until the end of the billing period.
            </div>

            <!-- European VAT Notice -->
            @if (Spark::collectsEuropeanVat())
            <p class="p-b-lg">
                All subscription plan prices include applicable VAT.
            </p>
            @endif

            <div class="panel-body" style="background-color:#d9e4eb">

                <div class="row" v-for="plan in plansForActiveInterval" style="display:block; border:1px solid #bdb8b8; border-radius:10px;padding-top:10px; margin-top:6px; background-image: linear-gradient(#e6ebf0,#ffffff,#ffffff,#ffffff,#eeeeee,#ffffff); color: #000;border-left:6px solid #122c3b;">

                    <span class="col-md-4 col-sm-4 col-xs-12 pull-left"><strong>@{{ plan.name }}</strong></span>

                    <div class="col-md-3 col-sm-3 col-xs-6 pull-right"></div>

                    <ui class="col-md-3 col-sm-3 col-xs-6 pull-left" style="padding-top:5px; color:#036b07; font-weight:600;list-style:none;font-size:.8em;">
                        <li v-if="plan.features[0]"><i class="glyphicon glyphicon-screenshot"></i> @{{plan.features[0]}}</li>
                        <li v-if="plan.features[1]"><i class="glyphicon glyphicon-user"></i> @{{plan.features[1]}}</li>
                        <li v-if="plan.features[2]"><i class="glyphicon glyphicon-flag"></i> @{{plan.features[2]}}</li>
                        <li v-if="plan.features[3]"><i class="glyphicon glyphicon-ok"></i> @{{plan.features[3]}}</li>
                        <li v-if="plan.features[4]"><i class="glyphicon glyphicon-eye-open"></i> @{{plan.features[4]}}</li>
                    </ui>

                    <div class="col-md-3 col-sm-3 col-xs-6 pull-right">
                        <button class="btn btn-plan" v-bind:class="{'btn-warning-outline': ! isActivePlan(plan), 'btn-warning': isActivePlan(plan)}" @click="updateSubscription(plan)" :disabled="selectingPlan">
                            <span v-if="selectingPlan === plan">
                                <i class="fa fa-btn fa-spinner fa-spin"></i>Resuming
                            </span>

                            <span v-if="! isActivePlan(plan) && selectingPlan !== plan">
                                Switch
                            </span>

                            <span v-if="isActivePlan(plan) && selectingPlan !== plan">
                                Resume
                            </span>
                        </button>
                    </div>

                    <div class="col-md-3 col-sm-3 col-xs-6 pull-right">
                        <div class="text-center" style=" padding-top:4px; font-weight:600; font-size:1.1em; color:#21523c;">
                            <span class="" v-if="plan.price == 0">Free</span>
                            <span v-else>@{{ priceWithTax(plan) | currency }}</span> <span style="font-weight:300; font-size:.8em; color:#21523c;">/ @{{ plan.interval | capitalize }}</span>
                        </div>
                    </div>

                    {{-- Spacer --}}
                    <div class="col-md-12 col-sm-12 col-xs-12" style="padding-top:30px;  "></div>
                </div>
            </div>
        </div>

        <br>
        <p>Add additional views to any plan</p>
        @include('spark::settings.subscription.buy-viewpack')

    </div>
</spark-resume-subscription>
