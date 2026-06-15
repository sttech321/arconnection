@if(!Auth::user()->hasAnyRole([App\User::LICENSED_ROLE, App\User::LICENSED_GOLD_ROLE, App\User::LICENSED_PLATINUM_ROLE]))
<div class="panel panel-default">
    <div class="panel-heading" style="background-color:#122c3b; color:#fff">
        <div class="pull-left" :class="{'btn-table-align': hasMonthlyAndYearlyPlans}">

          <div class="col-md-12 col-sm-12 col-xs-12" style="background-color:#fff; color:#000; border-left:10px solid #f90707;" >  <h4>Subscribe</h4> </div>
            <!-- Subscription Notice -->
            <div class="col-md-12 col-sm-12 col-xs-12 h5 ">
                <h4><span style="font-weight:100;color:#faf2d6">This group is not subscribed to a Publishing plan. </span><br>Choose from the plans below to get started.</h4>
            </div>

            <!-- European VAT Notice -->
            @if (Spark::collectsEuropeanVat())
                <p class="p-b-lg">
                    All subscription plan prices are excluding applicable VAT.
                </p>
            @endif

            <!-- Plan Error Message -->
            <div class="alert alert-danger" v-if="form.errors.has('plan')">
                @{{ form.errors.get('plan') }}
            </div>


            <ui class="col-md-12 col-sm-12 col-xs-12" style="padding-top:5px; color:#000;background-color:#d9e4eb;font-size:1em; list-style:none; display:inline;">
             <h4>Plans include:</h4>
             <h5><span class="glyphicon glyphicon-check"></span><span> Turnkey cloud publishing of your Video or 3D AR experiences, instantly viewable in the free Reality Browser available for iOS and Android.</span></h5>
             <h5><span class="glyphicon glyphicon-check"></span><span> Each AR experience provides a deeplink for mobile AR distribution and encodes your target image for image recognition.</span></h5>
             <h5><span class="glyphicon glyphicon-check"></span><span> Team support so invited members can follow your AR Group in Reality Browser's AR Comunicator, or assign your team members roles to create, edit, and publish experiences.</span></h5>
             <h5><span class="glyphicon glyphicon-check"></span><span> Update your AR experience content and target images any time.</span></h5>
             <h5><span class="glyphicon glyphicon-check"></span><span> All experiences support the upload of a brand logo, custom link graphic connected to your web or deeplink URL.</span></h5>
             <h5><span class="glyphicon glyphicon-check"></span><span> 3D AR experiences can utilize the array of codeless interactive animation capabilities of Unity Software. </span></h5>
             <h5><span class="glyphicon glyphicon-check"></span><span> 3D AR supports real world scale, custom UI elements, touchable 3D model events as well as multiple web and deeplinks.</span></h5>
             <h5><span class="glyphicon glyphicon-check"></span><span> Additionally deeplinks can be used in AR experiences to directly load other experiences for enhanced AR engagement flows.</span></h5>


              <br>
            </ui>

            <p class="col-md-12 col-sm-12 col-xs-12" style="padding-top:10px;font-weight:300;font-size:1em;" >
              Pick a subscription plan for this ARGroup that fits your anticipated audience reach.
            </br>You will be notified if your ARGroup reaches 80% of its plans experience views.
            </br>Plans are pro-rated and can be upgraded or downgraded as needed.
            </br>Plans are connected to your ARGroups not your user account.
            </br>Create multiple ARGroups to organize experiences as needed (by brand, product, department, customer, campaign, budget etc.).
            </br>Each ARGroup utilizes it own plan with unique profile and members.

            </p>

            <div class="col-md-12 col-sm-12 col-xs-12" style="padding-top:10px;" >

          </div>

      </div>























        <!-- Interval Selector Button Group -->
        <div class="pull-right">
            <div class="btn-group" v-if="hasMonthlyAndYearlyPaidPlans">
                <!-- Monthly Plans -->
                <button type="button" class="btn btn-default"
                        @click="showMonthlyPlans"
                        :class="{'active': showingMonthlyPlans}">

                    Monthly
                </button>

                <!-- Yearly Plans -->
                <button type="button" class="btn btn-default"
                        @click="showYearlyPlans"
                        :class="{'active': showingYearlyPlans}">

                    Yearly
                </button>
            </div>
        </div>

        <div class="clearfix"></div>
    </div>










    <div class="panel-body" style="background-color:#d9e4eb">



      <div class="row" v-for="plan in plansForActiveInterval"
      style="display:block; border:1px solid #bdb8b8; border-radius:10px;padding-top:10px; margin-top:6px;
       background-image: linear-gradient(#e6ebf0,#ffffff,#ffffff,#ffffff,#eeeeee,#ffffff); color: #000;  border-left:6px solid #42afed;"
       >
      {{-- <div class="" style="border:1px solid #df1010"> --}}



            <span class="col-md-4 col-sm-4 col-xs-12 pull-left" ><strong>@{{ plan.name }}</strong></span>
            <div class="col-md-3 col-sm-3 col-xs-6 pull-right">
                {{-- <span class="" v-if="plan.price == 0">Free</span>
                <span class="text-right" v-else>@{{ priceWithTax(plan) | currency }} / @{{ plan.interval | capitalize }}</span> --}}
                {{-- <span class="" style="color:rgba(255,255,255,0)">_</span> --}}
            </div>



        <ui class="col-md-3 col-sm-3 col-xs-6 pull-left" style="padding-top:5px; color:#036b07; font-weight:600;list-style:none;font-size:.8em;">
             <li><i class="glyphicon glyphicon-screenshot"></i> @{{plan.features[0]}}</li>
             <li><i class="glyphicon glyphicon-eye-open"></i> @{{plan.features[1]}}</li>
             <li><i class="glyphicon glyphicon-globe"></i> @{{plan.features[2]}}</li>


        </ui>

            <div class="col-md-3 col-sm-3 col-xs-6 pull-right"   >

              <button class="btn btn-primary btn-plan" style="background-color: #41b14f;background-image: linear-gradient(#9ec14c,#41b14f); color: #fff;"
                      v-if="selectedPlan !== plan"
                      @click="selectPlan(plan)"
                      :disabled="form.busy">

                  Select
              </button>

              <button class="btn btn-primary btn-plan"
                      v-if="selectedPlan === plan"
                      disabled>

                  <i class="fa fa-btn fa-check"></i>Selected
              </button>


                {{-- <button class="btn btn-primary btn-plan" v-if="isActivePlan(plan)" disabled
                style="background-color: #41b14f;background-image: linear-gradient(#9ec14c,#41b14f); color: #fff;">
                    <i class="fa fa-btn fa-check"></i>Current Plan
                </button>
                <button class="btn btn-primary-outline btn-plan"
                        v-if=" ! isActivePlan(plan) && selectingPlan !== plan"
                        @click="confirmPlanUpdate(plan)"
                        :disabled="selectingPlan">
                    Switch
                </button>
                <button class="btn btn-primary btn-plan"
                        v-if="selectingPlan && selectingPlan === plan"
                        disabled>
                    <i class="fa fa-btn fa-spinner fa-spin"></i>Updating
                </button> --}}




            </div>


            <div class="col-md-3 col-sm-3 col-xs-6 pull-right">
              <div class="text-center" style=" padding-top:4px; font-weight:600; font-size:1.1em; color:#21523c;">


                <span class="" v-if="plan.price == 0">Free</span>
                <span  v-else>@{{ priceWithTax(plan) | currency }}</span>    <span style="font-weight:300; font-size:.8em; color:#21523c;">/ @{{ plan.interval | capitalize }}</span>
              </div>

            </div>

            {{-- Spacer --}}
                    <div class="col-md-12 col-sm-12 col-xs-12" style="padding-top:30px;  "></div>





      </div>



      <div class="row" v-for="plan in plansForActiveInterval"
      style="display:block; border:1px solid #bdb8b8; border-radius:10px;padding-top:10px; margin-top:6px;
       background-image: linear-gradient(#e6ebf0,#ffffff,#ffffff,#ffffff,#eeeeee,#ffffff); color: #000;  border-left:6px solid #122c3b;"
       v-if="plan.name =='MarketerPlus' || plan.name =='BrandVisualizer' || plan.name =='CrownEnterprise'" >
      {{-- <div class="" style="border:1px solid #df1010"> --}}



            <span class="col-md-4 col-sm-4 col-xs-12 pull-left" ><strong>@{{ plan.name }}</strong></span>
            <div class="col-md-3 col-sm-3 col-xs-6 pull-right">
                {{-- <span class="" v-if="plan.price == 0">Free</span>
                <span class="text-right" v-else>@{{ priceWithTax(plan) | currency }} / @{{ plan.interval | capitalize }}</span> --}}
                {{-- <span class="" style="color:rgba(255,255,255,0)">_</span> --}}
            </div>



        <ui class="col-md-3 col-sm-3 col-xs-6 pull-left" style="padding-top:5px; color:#036b07; font-weight:600;list-style:none;font-size:.8em;">
             <li><i class="glyphicon glyphicon-screenshot"></i> @{{plan.features[0]}}</li>
             <li><i class="glyphicon glyphicon-eye-open"></i> @{{plan.features[1]}}</li>
             <li><i class="glyphicon glyphicon-globe"></i> @{{plan.features[2]}}</li>


        </ui>

            <div class="col-md-3 col-sm-3 col-xs-6 pull-right"   >

              <button class="btn btn-primary btn-plan" style="background-color: #41b14f;background-image: linear-gradient(#9ec14c,#41b14f); color: #fff;"
                      v-if="selectedPlan !== plan"
                      @click="selectPlan(plan)"
                      :disabled="form.busy">

                  Select
              </button>

              <button class="btn btn-primary btn-plan"
                      v-if="selectedPlan === plan"
                      disabled>

                  <i class="fa fa-btn fa-check"></i>Selected
              </button>


                {{-- <button class="btn btn-primary btn-plan" v-if="isActivePlan(plan)" disabled
                style="background-color: #41b14f;background-image: linear-gradient(#9ec14c,#41b14f); color: #fff;">
                    <i class="fa fa-btn fa-check"></i>Current Plan
                </button>
                <button class="btn btn-primary-outline btn-plan"
                        v-if=" ! isActivePlan(plan) && selectingPlan !== plan"
                        @click="confirmPlanUpdate(plan)"
                        :disabled="selectingPlan">
                    Switch
                </button>
                <button class="btn btn-primary btn-plan"
                        v-if="selectingPlan && selectingPlan === plan"
                        disabled>
                    <i class="fa fa-btn fa-spinner fa-spin"></i>Updating
                </button> --}}




            </div>


            <div class="col-md-3 col-sm-3 col-xs-6 pull-right">
              <div class="text-center" style=" padding-top:4px; font-weight:600; font-size:1.1em; color:#21523c;">


                <span class="" v-if="plan.price == 0">Free</span>
                <span  v-else>@{{ priceWithTax(plan) | currency }}</span>    <span style="font-weight:300; font-size:.8em; color:#21523c;">/ @{{ plan.interval | capitalize }}</span>
              </div>

            </div>

            {{-- Spacer --}}
                    <div class="col-md-12 col-sm-12 col-xs-12" style="padding-top:30px;  "></div>





      </div>

{{-- <div class="hidden"> --}}

      <div class="row" v-for="plan in plansForActiveInterval"
      style="display:block; border:1px solid #bdb8b8; border-radius:10px;padding-top:10px; margin-top:6px;
       background-image: linear-gradient(#e6ebf0,#ffffff,#ffffff,#ffffff,#eeeeee,#ffffff); color: #000;  border-left:6px solid #f19800;"
       v-if="plan.name =='VAR-Silver' || plan.name =='VAR-Gold' || plan.name =='VAR-Platinum'" >

      {{-- <div class="" style="border:1px solid #df1010"> --}}



            <span class="col-md-4 col-sm-4 col-xs-12 pull-left" ><strong>@{{ plan.name }}</strong></span>
            <div class="col-md-3 col-sm-3 col-xs-6 pull-right">
                {{-- <span class="" v-if="plan.price == 0">Free</span>
                <span class="text-right" v-else>@{{ priceWithTax(plan) | currency }} / @{{ plan.interval | capitalize }}</span> --}}
                {{-- <span class="" style="color:rgba(255,255,255,0)">_</span> --}}
            </div>



        <ui class="col-md-3 col-sm-3 col-xs-6 pull-left" style="padding-top:5px; color:#036b07; font-weight:600;list-style:none;font-size:.8em;">
             <li><i class="glyphicon glyphicon-screenshot"></i> @{{plan.features[0]}}</li>
             <li><i class="glyphicon glyphicon-eye-open"></i> @{{plan.features[1]}}</li>
             <li><i class="glyphicon glyphicon-globe"></i> @{{plan.features[2]}}</li>


        </ui>

            <div class="col-md-3 col-sm-3 col-xs-6 pull-right"   >

              <button class="btn btn-primary btn-plan" style="background-color: #41b14f;background-image: linear-gradient(#9ec14c,#41b14f); color: #fff;"
                      v-if="selectedPlan !== plan"
                      @click="selectPlan(plan)"
                      :disabled="form.busy">

                  Select
              </button>

              <button class="btn btn-primary btn-plan"
                      v-if="selectedPlan === plan"
                      disabled>

                  <i class="fa fa-btn fa-check"></i>Selected
              </button>


                {{-- <button class="btn btn-primary btn-plan" v-if="isActivePlan(plan)" disabled
                style="background-color: #41b14f;background-image: linear-gradient(#9ec14c,#41b14f); color: #fff;">
                    <i class="fa fa-btn fa-check"></i>Current Plan
                </button>
                <button class="btn btn-primary-outline btn-plan"
                        v-if=" ! isActivePlan(plan) && selectingPlan !== plan"
                        @click="confirmPlanUpdate(plan)"
                        :disabled="selectingPlan">
                    Switch
                </button>
                <button class="btn btn-primary btn-plan"
                        v-if="selectingPlan && selectingPlan === plan"
                        disabled>
                    <i class="fa fa-btn fa-spinner fa-spin"></i>Updating
                </button> --}}




            </div>


            <div class="col-md-3 col-sm-3 col-xs-6 pull-right">
              <div class="text-center" style=" padding-top:4px; font-weight:600; font-size:1.1em; color:#21523c;">


                <span class="" v-if="plan.price == 0">Free</span>
                <span  v-else>@{{ priceWithTax(plan) | currency }}</span>    <span style="font-weight:300; font-size:.8em; color:#21523c;">/ @{{ plan.interval | capitalize }}</span>
              </div>

            </div>

            {{-- Spacer --}}
                    <div class="col-md-12 col-sm-12 col-xs-12" style="padding-top:30px;  "></div>





      </div>


{{-- </div> --}}

        {{-- <table class="table table-borderless m-b-none">
            <thead></thead>
            <tbody>
                <tr v-for="plan in paidPlansForActiveInterval">
                    <!-- Plan Name -->
                    <td>
                        <div class="btn-table-align" @click="showPlanDetails(plan)">
                            <span style="cursor: pointer;">
                                <strong>@{{ plan.name }}</strong>
                            </span>
                        </div>
                    </td>
                    <!-- Plan Features Button -->
                    <td>
                        <button class="btn btn-default m-l-sm" @click="showPlanDetails(plan)">
                            <i class="fa fa-btn fa-star-o"></i>Plan Features
                        </button>
                    </td>
                    <!-- Plan Price -->
                    <td>
                        <div class="btn-table-align">
                            @{{ plan.price | currency }} / @{{ plan.interval | capitalize }}
                        </div>
                    </td>
                    <!-- Trial Days -->
                    <td>
                        <div class="btn-table-align" v-if="plan.trialDays && ! hasSubscribed(plan)">
                            @{{ plan.trialDays}} Day Trial
                        </div>
                    </td>
                    <!-- Plan Select Button -->
                    <td class="text-right">
                        <button class="btn btn-primary-outline btn-plan"
                                v-if="selectedPlan !== plan"
                                @click="selectPlan(plan)"
                                :disabled="form.busy">
                            Select
                        </button>
                        <button class="btn btn-primary btn-plan"
                                v-if="selectedPlan === plan"
                                disabled>
                            <i class="fa fa-btn fa-check"></i>Selected
                        </button>
                    </td>
                </tr>
            </tbody>
        </table> --}}

    </div>




</div>

@endif
