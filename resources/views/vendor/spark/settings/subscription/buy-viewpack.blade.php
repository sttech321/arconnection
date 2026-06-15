<div class="panel-body">
            <div class="row" style="display:block; border:1px solid #bdb8b8; border-radius:10px;padding-top:10px; margin-top:6px; background-image: linear-gradient(#e6ebf0,#ffffff,#ffffff,#ffffff,#eeeeee,#ffffff); color: #000;  border-left:6px solid #42afed;">
                <span class="col-md-4 col-sm-4 col-xs-12 pull-left"><strong>Viewpacks</strong></span>

                <ui class="col-md-3 col-sm-3 col-xs-6 pull-left" style="padding-top:5px; color:#036b07; font-weight:600;list-style:none;font-size:.8em;">
                    <li><i class="glyphicon glyphicon-eye-open"></i> Adds 200 experience views to this ARGroup for each ViewPack purchased</li>
                </ui>

                <span>Quantity: </span>
                <select name="" id="quantity" @change="calculatePrice()">

                    @for($i=1; $i <= 20; $i++)
                        <option value="{{$i}}" >{{$i}}</option>
                    @endfor
                </select>

                <div class="col-md-3 col-sm-3 col-xs-6 pull-right" style="padding-top: 4px;font-weight: 600;font-size: 1.1em;color: rgb(33, 82, 60);">

                    <button class="btn btn-primary btn-plan" style="background-color: #41b14f;width: 130px;background-image: linear-gradient(#9ec14c,#41b14f); color: #fff;" @click="calculatePrice(); confirmViewPackPurchase();" v-if='!processing'>
                        Buy
                    </button>
                    <button class="btn btn-primary btn-plan" style="background-color: #41b14f; width: 130px;background-image: linear-gradient(#9ec14c,#41b14f); color: #fff;" @click="buyViewPack()" v-if='processing' :disabled='disabled'>
                        Processing...
                    </button>

                    <div class="text-center">  <span>  $9.99</span> <span style="font-weight:300; font-size:.8em; color:#21523c;">  / each</span></div>
                </div>

                <div class="col-md-3 col-sm-3 col-xs-6 pull-right">
                    <div class="text-center" style=" padding-top:4px; font-weight:600; font-size:1.1em; color:#21523c;">
                    </div>
                </div>

                {{-- Spacer --}}
                <div class="col-md-12 col-sm-12 col-xs-12" style="padding-top:30px;  "></div>
            </div>
        </div>

        <!-- Confirm Viewpack -->
        <div class="modal fade" id="modal-confirm-buy-viewpack" tabindex="-2" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <!-- Modal Header -->
                    <div class="modal-header">
                        <h4 class="modal-title">
                            Purchase ViewPacks for the {{ ucfirst(Spark::teamString()) }} @{{ team.name }}
                        </h4>
                    </div>

                    <!-- Modal Body -->
                    <div class="modal-body">
                        <p>
                            Confirm your purchase:

                            <strong> <span v-text="viewsTotal"></span> views / $<span v-text="priceTotal"></strong>
                        </p>
                    </div>

                    <!-- Modal Actions -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">No, Go Back</button>

                        <button type="button" class="btn btn-primary" @click="buyViewPack()">Yes, buy it!</button>
                    </div>
                </div>
            </div>
        </div>
