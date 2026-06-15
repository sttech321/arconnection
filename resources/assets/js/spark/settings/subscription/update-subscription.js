module.exports = {
    props: ['user', 'team', 'plans', 'billableType'],

    /**
     * Load mixins for the component.
     */
    mixins: [
        require('./../../mixins/plans'),
        require('./../../mixins/subscriptions')
    ],


    /**
     * The component's data.
     */
    data() {
        return {
            confirmingPlan: null,
            currentTeam: Spark.state.currentTeam,
            disabled: false,
            processing: false,
            selectedQuantity: 200,
            price: 9.99,
            viewsTotal: '',
            priceTotal: '',

            form: new SparkForm({
                stripe_token: '',
                plan: '',
                coupon: null,
                address: '',
                address_line_2: '',
                city: '',
                state: '',
                zip: '',
                country: 'US',
                vat_id: ''
            }),
        };
    },


    /**
     * Prepare the component.
     */
    mounted() {
        this.selectActivePlanInterval();

        // We need to watch the activePlan computed property for changes so we can select
        // the proper active plan on the plan interval button group. So, we will watch
        // this property and fire off a method anytime it changes so it can sync up.
        this.$watch('activePlan', value => {
            this.selectActivePlanInterval();
        });

        if (this.onlyHasYearlyPlans) {
            this.showYearlyPlans();
        }
    },

    methods: {
        calculatePrice() {
            quantity = parseInt($('#quantity').val())

            this.viewsTotal = this.selectedQuantity * quantity
            this.priceTotal = this.price * quantity
        },

        /**
         * Confirm the plan update with the user.
         */
        confirmPlanUpdate(plan) {
            this.confirmingPlan = plan;

            $('#modal-confirm-plan-update').modal('show');
        },

        /**
         * Confirm viewpack the purchase
         */
        confirmViewPackPurchase() {
            $('#modal-confirm-buy-viewpack').modal('show');
        },

        /**
         * Create one charge. Viewpack purchase
         */
        buyViewPack() {
            $('#modal-confirm-buy-viewpack').modal('hide');
            this.processing = true;
            this.disabled = true;

            quantity = parseInt($('#quantity').val());

            buyViewpackInfo = {
                quantity: quantity,
                teamId: this.currentTeam.id
            };

            axios.post(`buy/viewpacks`, buyViewpackInfo)
                .then(response => {
                    swal({
                        position: 'top-end',
                        icon: 'success',
                        title: 'Your purchase is complete!',
                        showConfirmButton: false,
                        timer: 2000
                    })

                    this.disabled = false;
                    this.processing = false;

                }).catch(error => {
                    this.disabled = false;
                    this.processing = false;
                    message = error.response.data.message
                    swal({
                        position: 'top-end',
                        icon: 'error',
                        title: 'Something went wrong',
                        text: message,
                        showConfirmButton: false,
                        timer: 2000
                    })

                })
        },


        /**
         * Approve the plan update.
         */
        approvePlanUpdate() {
            $('#modal-confirm-plan-update').modal('hide');

            this.updateSubscription(this.confirmingPlan);
        },


        /**
         * Select the active plan interval.
         */
        selectActivePlanInterval() {
            if (this.activePlanIsMonthly || this.yearlyPlans.length == 0) {
                this.showMonthlyPlans();
            } else {
                this.showYearlyPlans();
            }
        },


        /**
         * Show the plan details for the given plan.
         *
         * We'll ask the parent subscription component to display it.
         */
        showPlanDetails(plan) {
            this.$parent.$emit('showPlanDetails', plan);
        },


        /**
         * Get the plan price with the applicable VAT.
         */
        priceWithTax(plan) {
            return plan.price + (plan.price * (this.billable.tax_rate / 100));
        }
    }
};
