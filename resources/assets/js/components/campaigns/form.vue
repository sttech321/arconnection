<template>
    <form class="form-horizontal" style="margin-left: 20px; margin-top: 50px;">
        <fieldset>
            <div class="form-group" :class="{'has-error': hasNameError}">
                <label for="campaign_name" class="control-label col-md-2">Campaign Name</label>
                <div class="col-md-6">
                   <input id="campaign_name"
                          name="campaign_name"
                          type="text"
                          placeholder="Campaign Name"
                          required="required"
                          v-model="name"
                          class="form-control input-md">
                    <p v-if="hasNameError" class="help-block alert-danger" v-text="nameError"></p>
                </div>
            </div>
            <div class="form-group" :class="{'has-error': hasStartDateError || hasEndDateError}">
                <label for="date_range" class="col-md-2 control-label">Date Range</label>
                <div class="col-md-6">
                    <date-picker id="date_range"
                                 v-model="dateRange"
                                 valueType="format"
                                 :format="pickerDateFormat"
                                 :shortcuts="false"
                                 :lang="'en'"
                                 range
                                 :not-before="isUpdate ? '' : $moment()"
                                 :input-attr="{required: true}">
                    </date-picker>
                    <p class="help-block alert-danger" v-if="hasStartDateError" v-text="startDateError"></p>
                    <p class="help-block alert-danger" v-if="hasEndDateError" v-text="endDateError"></p>
                </div>
            </div>
            <div class="form-group" :class="{'has-error': hasCampaignTypeError}">
                <label class="col-md-2 control-label">Campaign Type</label>
                <div class="col-md-6">
                    <div class="radio">
                        <label for="campaign_type-0">
                            <input type="radio"
                                   name="campaign_type"
                                   v-model="campaignType"
                                   id="campaign_type-0"
                                   :value="[1]">
                            CPM  - $20.00 cpm (Cost per 1000 experience views)
                        </label>
                    </div>
                    <div class="radio">
                        <label for="campaign_type-1">
                            <input type="radio"
                                   name="campaign_type"
                                   id="campaign_type-1"
                                   v-model="campaignType"
                                   :value="[2]">
                            CPM w/persistent acquisition - $30 cpm (Cost per 1000 experience views) with persistent CTA Button graphic, CTA URL Linking to a valid https:// Landing Page and Sponsor Logo Branding.
                        </label>
                        <p class="help-block alert-danger" v-if="hasCampaignTypeError" v-text="campaignTypeError"></p>
                    </div>
                </div>
            </div>
            <div class="form-group" :class="{'has-error': hasDailyBudgetError}" v-if="!isUpdate">
                <label for="campaign_budget" class="col-md-2 control-label">Campaign Daily Budget US Dollars $.</label>
                <div class="col-md-6">
                    <input id="campaign_budget"
                           name="campaign_budget"
                           type="text"
                           placeholder="Daily Budget"
                           required="required"
                           v-model="dailyBudget"
                           class="form-control input-md">
                    <p class="help-block alert-danger" v-if="hasDailyBudgetError" v-text="dailyBudgetError"></p>
                </div>
            </div>
            <div class="form-group" :class="{'has-error': hasLicensedDiscountError}" v-if="isUpdate">
                <label class="col-md-2 control-label">Campaign Daily Budget US Dollars $.</label>
                <div class="col-md-6">
                    <label :for="licensed_discount" class="control-label">
                        {{ dailyBudget }}
                    </label>
                </div>
            </div>
            <div class="form-group" :class="{'has-error': hasLicensedDiscountError}">
                <label class="col-md-2 control-label">ARConnex Enterprise Discount</label>
                <div class="col-md-6">
                    <label :for="licensed_discount" class="control-label">
                        {{ licenceLabel }}
                    </label>
                    <input type="hidden"
                           name="licensed_type"
                           id="licensed_discount"
                           v-model="licensedDiscount">
                    <p class="help-block alert-danger" v-if="hasLicensedDiscountError" v-text="licensedDiscountError"></p>
                </div>
            </div>
            <div class="form-group" :class="{'has-error': hasTotalAmountError}">
                <label for="total_amount" class="col-md-2 control-label">Total IO Amount</label>
                <div class="col-md-6">
                    <input id="total_amount"
                           name="campaign_amount"
                           type="text"
                           placeholder="Total amount"
                           required="required"
                           readonly="readonly"
                           v-model="totalAmount"
                           class="form-control input-md">
                    <p class="help-block alert-danger" v-if="hasTotalAmountError" v-text="totalAmountError"></p>
                </div>
            </div>
            <template v-if="isCpmAquisition">
                <div class="row" v-if="ctaBtn && ! ctaBtnIsUploading">
                    <div class="col-md-10 col-md-offset-2">
                        <img class="img-thumbnail" width="300px" :src="ctaBtn">
                    </div>
                </div>
                <div class="form-group">
                    <label for="cta_btn" class="col-md-2 control-label">CTA Button Graphic PNG/JPG - 1:3 proportion - size 300x100 pixels </label>
                    <div class="col-md-6">
                        <input id="cta_btn"
                               name="cta_btn"
                               type="file"
                               ref="ctaButtonFile"
                               @change="ctaBtnChanged"
                               class="form-control">
                        <i v-if="ctaBtnIsUploading" class="fa fa-spinner fa-spin fa-3x"></i>
                    </div>
                </div>
                <div class="form-group">
                    <label for="campaign_name" class="col-md-2 control-label">Campaign Landing Page URL</label>
                    <div class="col-md-6">
                        <input id="cta_button_url"
                               name="cta_button_url"
                               type="text"
                               placeholder="CTA Button Link"
                               required="required"
                               v-model="landingPageUrl"
                               class="form-control input-md">
                    </div>
                </div>
                <div class="row" v-if="brandLogo && ! brandLogoIsUploading">
                    <div class="col-md-10 col-md-offset-2">
                        <img class="img-thumbnail" width="300px" :src="brandLogo">
                    </div>
                </div>
                <div class="form-group">
                    <label for="brand_logo" class="col-md-2 control-label">Campaign Brand Logo 1:1 proportion size 256x256 pixels </label>
                    <div class="col-md-6">
                        <input id="brand_logo"
                               name="brand_logo"
                               type="file"
                               ref="brandLogo"
                               @change="brandLogoChanged"
                               class="form-control">
                        <i v-if="brandLogoIsUploading" class="fa fa-spinner fa-spin fa-3x"></i>
                    </div>
                </div>
            </template>
            <div class="form-group">
                <div class="col-md-2"></div>
                <div v-if="isUpdate" :class="{'disabled': ctaBtnIsUploading || brandLogoIsUploading}">
                    <button name="digital_signature" class="btn btn-primary pull-left m-r-sm" :disabled="ctaBtnIsUploading || brandLogoIsUploading" @click.prevent="updateCampaign">Update</button>
                </div>
                <div class="m-r-sm" v-else>
                    <button name="digital_signature" class="btn btn-primary pull-left m-r-sm" :disabled="ctaBtnIsUploading || brandLogoIsUploading" @click.prevent="createNewCampaign">Save</button>
                </div>
                <div>
                    <a v-if="isUpdate" href="/advertisers#campaigns" class="btn btn-default pull-left">Cancel</a>
                    <a v-else href="#campaigns" aria-controls="campaigns" role="tab" data-toggle="tab" class="btn btn-default pull-left">Cancel</a>
                </div>
            </div>
        </fieldset>
    </form>
</template>

<script scoped>
    import { mapActions, mapMutations } from 'vuex';
    import {ROLES} from '../../role-manager';
    import {DATE_FORMATS, CURRENCY_CONFIG} from './constants.js';
    import VueCurrencyFilter from 'vue-currency-filter';

    Vue.use(require('vue-moment'));

    Vue.use(VueCurrencyFilter, CURRENCY_CONFIG);

    // Components
    import DatePicker from 'vue2-datepicker';

    // Mixins
    import userRole from '../../mixins/user-role';

    const LICENCES = _.indexBy([
        {
            id: 0,
            role: null,
            name: null,
            price: null,
            percent: 0,
            label: '%percent%%'
        },
        {
            id: 1,
            role: ROLES['licensed-gold'],
            name: 'Gold',
            price: null,
            percent: 12,
            label: '%percent%% %name%'
        },
        {
            id: 2,
            role: ROLES['licensed-platinum'],
            name: 'Platinum',
            price: null,
            percent: 20,
            label: '%percent%% %name%'
        }
    ], 'id');

    export default {
        props: ['isUpdate'],

        components: { DatePicker },

        mixins: [userRole],

        data() {
            return {
                imageUploadedUrl: null,
                ctaBtnIsUploading: false,

                brandLogoUrl: null,
                brandLogoIsUploading: false,
            }
        },

        computed: {
            name: {
                get() {
                    return this.$store.getters['campaign/name']
                },
                set(value) {
                    this.updateCampaignFields('name', value);
                }
            },

            dateRange: {
                get() {
                    let startDate   = this.startDate ? this.$moment(this.startDate, DATE_FORMATS.db).format(DATE_FORMATS.picker) : null;
                    let endDate     = this.endDate   ? this.$moment(this.endDate,   DATE_FORMATS.db).format(DATE_FORMATS.picker) : null;

                    return [startDate, endDate];
                },
                set(value) {
                    this.startDate  = this.$moment(value[0], DATE_FORMATS.picker).format(DATE_FORMATS.db);
                    this.endDate    = this.$moment(value[1], DATE_FORMATS.picker).format(DATE_FORMATS.db);
                    this.updateTotalAmount();
                }
            },

            startDate: {
                get() {
                    return this.$store.getters['campaign/startDate']
                },
                set(value) {
                    this.updateCampaignFields('start_date', value);
                }
            },

            endDate: {
                get() {
                    return this.$store.getters['campaign/endDate']
                },
                set(value) {
                    this.updateCampaignFields('end_date', value);
                }
            },

            campaignType: {
                get() {
                    return this.$store.getters['campaign/campaignType']
                },
                set(value) {
                    this.updateCampaignFields('campaign_type', value);
                }
            },

            dailyBudget: {
                get() {
                    return this.$store.getters['campaign/dailyBudget']
                },
                set(value) {
                    this.updateCampaignFields('daily_budget', value);
                }
            },

            active: {
                get() {
                    return this.$store.getters['campaign/active']
                },
                set(value) {
                    this.updateCampaignFields('active', value);
                }
            },

            campaignAmount: {
                get() {
                    return this.$store.getters['campaign/campaignAmount']
                },
                set(value) {
                    this.updateCampaignFields('campaign_amount', value);
                }
            },

            licensedDiscount: {
                get() {
                    return this.$store.getters['campaign/licensedDiscount']
                },
                set(value) {
                    this.updateCampaignFields('licensed_discount', value);
                }
            },

            totalAmount: {
                get() {
                    return this.$store.getters['campaign/totalAmount']
                },
                set(value) {
                    this.updateCampaignFields('total_amount', value);
                }
            },

            videoType: {
                get() {
                    return this.$store.getters['campaign/videoType']
                },
                set(value) {
                    this.updateCampaignFields('video_type', value);
                }
            },

            video: {
                get() {
                    return this.$store.getters['campaign/video']
                },
                set(value) {
                    this.updateCampaignFields('video', value);
                }
            },

            ctaBtn() {
                return this.imageUploadedUrl || this.$store.getters['campaign/ctaBtn'];
            },

            landingPageUrl: {
                get() {
                    return this.$store.getters['campaign/landingPageUrl']
                },
                set(value) {
                    this.updateCampaignFields('landing_page_url', value);
                }
            },

            brandLogo: {
                get() {
                    return this.brandLogoUrl || this.$store.getters['campaign/brandLogo']
                },
                set(value) {
                    this.updateCampaignFields('brand_logo', value);
                }
            },

            isCpmAquisition() {
                return this.campaignType.includes(2);
            },

            nameError() {
                return this.$store.getters['campaign/errors'].hasOwnProperty('name') ? this.$store.getters['campaign/errors'].name[0] : null;
            },

            hasNameError() {
                return ! _.isEmpty(this.nameError);
            },

            startDateError() {
                return this.$store.getters['campaign/errors'].hasOwnProperty('start_date') ? this.$store.getters['campaign/errors'].start_date[0] : null;
            },

            hasStartDateError() {
                return ! _.isEmpty(this.startDateError);
            },

            endDateError() {
                return this.$store.getters['campaign/errors'].hasOwnProperty('end_date') ? this.$store.getters['campaign/errors'].end_date[0] : null;
            },

            hasEndDateError() {
                return ! _.isEmpty(this.endDateError);
            },

            campaignTypeError() {
                return this.$store.getters['campaign/errors'].hasOwnProperty('campaign_type') ? this.$store.getters['campaign/errors'].campaign_type[0] : null;
            },

            hasCampaignTypeError() {
                return ! _.isEmpty(this.campaignTypeError);
            },

            dailyBudgetError() {
                return this.$store.getters['campaign/errors'].hasOwnProperty('daily_budget') ? this.$store.getters['campaign/errors'].daily_budget[0] : null;
            },

            hasDailyBudgetError() {
                return ! _.isEmpty(this.dailyBudgetError);
            },

            licensedDiscountError() {
                return this.$store.getters['campaign/errors'].hasOwnProperty('licensed_discount') ? this.$store.getters['campaign/errors'].licensed_discount[0] : null;
            },

            hasLicensedDiscountError() {
                return ! _.isEmpty(this.licensedDiscountError);
            },

            totalAmountError() {
                return this.$store.getters['campaign/errors'].hasOwnProperty('total_amount') ? this.$store.getters['campaign/errors'].total_amount[0] : null;
            },

            hasTotalAmountError() {
                return ! _.isEmpty(this.totalAmountError);
            },

            licenceLabel() {
                if (this.licensedDiscount.length) {
                    let license = LICENCES[this.licensedDiscount[0]];
                    return license.label
                        .replace('%percent%', license.percent)
                        .replace('%name%', license.name)
                        .replace('%price%', Vue.options.filters.currency(license.price));
                }
            }
        },

        methods: {
            ...mapMutations('campaign', ['setCampaignFields']),

            ...mapActions('campaign', [
                'createCampaign',
                'updateCampaign',
                'getCampaigns'
            ]),

            createNewCampaign() {
                this.createCampaign()
                    .then((res) => {
                        this.getCampaigns();
                        if (!(res instanceof Error)) {
                          this.$emit('campaignCreated');
                        }
                    })
            },

            updateCampaignFields(field, value) {
                const payload = {
                    field,
                    value
                };

                this.setCampaignFields(payload);
            },

            ctaBtnChanged() {
                if (this.$refs.ctaButtonFile.files.length) {
                    this.ctaBtnIsUploading = true;

                    let formData = new FormData();
                    formData.append('cta_btn', this.$refs.ctaButtonFile.files[0]);

                    axios.post('/api/campaigns/cta-button-upload', formData)
                        .then(({data}) => {
                            this.updateCampaignFields('cta_btn', data.imagePath);
                            this.imageUploadedUrl = data.imageUrl;
                        })
                        .finally(() => this.ctaBtnIsUploading = false);
                } else {
                    this.updateCampaignFields('cta_btn', null);
                    this.imageUploadedUrl = null;
                }
            },

            brandLogoChanged() {
                if (this.$refs.brandLogo.files.length) {
                    this.brandLogoIsUploading = true;

                    let formData = new FormData();
                    formData.append('brand_logo', this.$refs.brandLogo.files[0]);

                    axios.post('/api/campaigns/brand-logo/upload', formData)
                        .then(({data}) => {
                            this.updateCampaignFields('brand_logo', data.imagePath);
                            this.brandLogoUrl = data.imageUrl;
                        })
                        .finally(() => this.brandLogoIsUploading = false);
                } else {
                    this.updateCampaignFields('brand_logo', null);
                    this.brandLogoUrl = null;
                }
            },

            updateTotalAmount(endDateInclusive = true) {
                let totalAmount = null;

                let startDate = this.$store.getters['campaign/startDate'] ? this.$moment(this.$store.getters['campaign/startDate']).startOf('day') : null;
                let endDate = this.$store.getters['campaign/endDate'] ? this.$moment(this.$store.getters['campaign/endDate']).endOf('day') : null;

                let dailyBudget = this.$store.getters['campaign/dailyBudget'] ? Number.parseFloat(this.$store.getters['campaign/dailyBudget']) : null;

                if (startDate && endDate && startDate.isBefore(endDate) && dailyBudget) {
                    if (endDateInclusive) endDate.add(1, 's');
                    let days = endDate.diff(startDate, 'days');
                    totalAmount = days * dailyBudget;

                    let licensedDiscount = this.$store.getters['campaign/licensedDiscount'].length ? this.$store.getters['campaign/licensedDiscount'] : null;
                    if (licensedDiscount.length) {
                        let licensedDiscountId = licensedDiscount[0];
                        let licensedDiscountPercent = LICENCES.hasOwnProperty(licensedDiscountId) ? LICENCES[licensedDiscountId].percent : null;
                        if (licensedDiscountPercent) totalAmount -= totalAmount * (licensedDiscountPercent / 100);
                    }

                    totalAmount = Math.round(totalAmount * 100) / 100;
                }

                this.updateCampaignFields('total_amount', totalAmount);
            },

            /**
             * @param {Array} licences
             *
             * @return {Object}
             */
            findLicenseWithMaxDiscount(licences) {
                return _.max(licences, licence => { return licence.percent });
            },

            /**
             * @param {Array} roles
             *
             * @return {Array}
             */
            findLicensesByRoles(roles) {
                roles = _.map(roles, role => { return ROLES[role] });
                let licences = _.filter(LICENCES, licence => { return _.contains(roles, licence.role) });
                if (!licences.length) {
                    let freeLicence = _.findWhere(LICENCES, { percent: 0 });
                    if (freeLicence) licences.push(freeLicence);
                }
                return licences;
            }
        },

        watch: {
            dailyBudget() {
                this.updateTotalAmount();
            },
            licensedDiscount() {
                this.updateTotalAmount();
            }
        },

        created() {
            this.pickerDateFormat = DATE_FORMATS.picker;
            console.log(this.isUpdate);
            if (!this.isUpdate) {
                let userLicences = this.findLicensesByRoles(this.spark.state.user.roles);
                let licenseWithMaxDiscount = this.findLicenseWithMaxDiscount(userLicences);
                this.licensedDiscount = [licenseWithMaxDiscount.id];
            }
        }
    }
</script>
