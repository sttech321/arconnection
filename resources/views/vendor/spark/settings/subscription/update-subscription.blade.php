<spark-update-subscription :user="user" :team="team"
                :plans="plans" :billable-type="billableType" inline-template>
    <div>
        <div class="panel panel-default">
            <div class="panel-heading"style="background-color:#122c3b; color:#fff">
                <div class="pull-left" :class="{'btn-table-align': hasMonthlyAndYearlyPlans}">
                      <div class="col-md-12 col-sm-12 col-xs-12" style="background-color:#fff; color:#000; border-left:10px solid #f90707;">   <h4>Update ARGroup Subscription</h4> </div>

                    <!-- Plan Error Message - In General Will Never Be Shown -->
                    <div class="alert alert-danger" v-if="planForm.errors.has('plan')">
                        @{{ planForm.errors.get('plan') }}
                    </div>

                    <!-- Current Subscription (Active) -->
                    <div class="col-md-12 col-sm-12 col-xs-12" v-if="activePlan.active" >
                      <h4>  This ARGroup is currently subscribed to the
                        <strong style="color:#e8e5db;">@{{ activePlan.name }}</strong> plan. </h4>
                    </div>

                    <!-- Current Subscription (Archived) -->
                    <div class="alert alert-warning m-b-lg" v-if=" ! activePlan.active">
                        You are currently subscribed to the
                        <strong>@{{ activePlan.name }} (@{{ activePlan.interval | capitalize }})</strong> plan.
                        This plan has been discontinued, but you may continue your subscription to this plan as long as you wish.
                        If you cancel your subscription and later want to begin a new subscription, you will need to choose
                        from one of the active plans listed below.
                    </div>

                    <!-- European VAT Notice -->
                    @if (Spark::collectsEuropeanVat())
                        <p class="p-b-lg">
                            All subscription plan prices include applicable VAT.
                        </p>
                    @endif


                    <ui class="col-md-12 col-sm-12 col-xs-12" style="padding-top:5px; color:#000;background-color:#d9e4eb;font-size:1em; list-style:none; display:inline">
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


                       {{-- <div class="progress">
                         <div class="progress-bar progress-bar-info" role="progressbar" aria-valuenow="80"
                           aria-valuemin="0" aria-valuemax="100" style="width:80%">
                           80% Views Remaining (Total views - 2356)
                         </div>
                       </div> --}}


                    </div>


                </div>















                <!-- Interval Selector Button Group -->
                <div class="pull-left">
                    <div class="btn-group" v-if="hasMonthlyAndYearlyPlans">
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
 background-image: linear-gradient(#e6ebf0,#ffffff,#ffffff,#ffffff,#eeeeee,#ffffff); color: #000;border-left:6px solid #42afed;"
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

      <div class="col-md-3 col-sm-3 col-xs-6 pull-right">



          <button class="btn btn-primary btn-plan" v-if="isActivePlan(plan)" disabled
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
          </button>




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
 background-image: linear-gradient(#e6ebf0,#ffffff,#ffffff,#ffffff,#eeeeee,#ffffff); color: #000;border-left:6px solid #122c3b;"
 v-if="plan.name =='MarketerPlus' || plan.name =='BrandVisualizer' || plan.name =='CrownEnterprise'" >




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

      <div class="col-md-3 col-sm-3 col-xs-6 pull-right">



          <button class="btn btn-primary btn-plan" v-if="isActivePlan(plan)" disabled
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
          </button>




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

<div class="">

<div class="row" v-for="plan in plansForActiveInterval"
style="display:block; border:1px solid #bdb8b8; border-radius:10px;padding-top:10px; margin-top:6px;
 background-image: linear-gradient(#e6ebf0,#ffffff,#ffffff,#ffffff,#eeeeee,#ffffff); color: #000;border-left:6px solid #f19800;"
 v-if="plan.name =='VAR-Silver' || plan.name =='VAR-Gold' || plan.name =='VAR-Platinum'" >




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

      <div class="col-md-3 col-sm-3 col-xs-6 pull-right">



          <button class="btn btn-primary btn-plan" v-if="isActivePlan(plan)" disabled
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
          </button>




      </div>


      <div class="col-md-3 col-sm-3 col-xs-6 pull-right">
        <div class="text-center" style=" padding-top:4px; font-weight:600; font-size:1.1em; color:#21523c;">


          <span class="" v-if="plan.price == 0">Free</span>
          {{-- <span  v-else>@{{ priceWithTax(plan) | currency }}</span>    <span style="font-weight:300; font-size:.8em; color:#21523c;">/ @{{ plan.interval | capitalize }}</span> --}}
          <span>  contact </span>    <span style="font-weight:300; font-size:.8em; color:#21523c;">support@arconnex.com</span>
        </div>

      </div>

      {{-- Spacer --}}
              <div class="col-md-12 col-sm-12 col-xs-12" style="padding-top:30px;  "></div>





</div>

</div>
                {{-- <table class="table table-borderless m-b-none">
                      <thead></thead>
                      <tbody>
                          <tr v-for="plan in plansForActiveInterval">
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
                                      <span v-if="plan.price == 0">
                                          Free
                                      </span>
                                      <span v-else>
                                          @{{ priceWithTax(plan) | currency }} / @{{ plan.interval | capitalize }}
                                      </span>
                                  </div>
                              </td>
                              <!-- Plan Select Button -->
                              <td class="text-right">
                                  <button class="btn btn-primary btn-plan" v-if="isActivePlan(plan)" disabled>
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
                                  </button>
                              </td>
                          </tr>
                      </tbody>
                  </table> --}}
            </div>



        </div>

        <!-- Confirm Plan Update Modal -->
        <div class="modal fade" id="modal-confirm-plan-update" tabindex="-2" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content" v-if="confirmingPlan">
                    <!-- Modal Header -->
                    <div class="modal-header">
                        <h4 class="modal-title">
                            Update Subscription
                        </h4>
                    </div>

                    <!-- Modal Body -->
                    <div class="modal-body">
                        <p>
                            Are you sure you want to switch to the
                            <strong>@{{ confirmingPlan.name }} (@{{ confirmingPlan.interval | capitalize }})</strong> plan?
                        </p>
                    </div>

                    <!-- Modal Actions -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">No, Go Back</button>

                        <button type="button" class="btn btn-primary" @click="approvePlanUpdate">Yes, I'm Sure</button>
                    </div>
                </div>
            </div>
        </div>
        <br>
        <p>Add additional views to any plan</p>
        @include('spark::settings.subscription.buy-viewpack')
    </div>
</spark-update-subscription>
