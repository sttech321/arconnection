<template>
    <div class="col-md-12 m-t-lg">
        <div class="row">
            <div class="col-md-2">
                <strong>Name</strong>
            </div>
            <div class="col-md-10">
                <p v-text="this.campaign.name"></p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-2">
                <strong>Start Date</strong>
            </div>
            <div class="col-md-10">
                <p v-text="this.campaign.start_date"></p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-2">
                <strong>End Date</strong>
            </div>
            <div class="col-md-10">
                <p v-text="this.campaign.end_date"></p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-2">
                <strong>Campaign Types</strong>
            </div>
            <div class="col-md-10">
                <p v-for="type in this.campaign.campaignTypes" v-text="type"></p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-2">
                <strong>Daily Budget</strong>
            </div>
            <div class="col-md-10">
                <p v-text="this.campaign.daily_budget"></p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-2">
                <strong>Total Amount</strong>
            </div>
            <div class="col-md-10">
                <p v-text="this.campaign.total_amount"></p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-2">
                <strong>Licensed Discounts</strong>
            </div>
            <div class="col-md-10">
                <p v-for="discount in this.campaign.licensedDiscounts" v-text="discount"></p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-2">
                <strong>Total Amount</strong>
            </div>
            <div class="col-md-10">
                <p v-text="this.campaign.total_amount"></p>
            </div>
        </div>

        <template v-if="isCpmAquisition">
            <div class="row">
                <div class="col-md-2">
                    <storng>CTA Button Graphic</storng>
                </div>
                <div class="col-md-10">
                    <img width="300px" :src="this.campaign.cta_btn" />
                </div>
            </div>
            <div class="row">
                <div class="col-md-2">
                    <strong>Landing Page Url</strong>
                </div>
                <div class="col-md-10">
                    <p v-text="this.campaign.landing_page_url"></p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-2">
                    <strong>Brand Logo</strong>
                </div>
                <div class="col-md-10">
                    <img width="300px" :src="this.campaign.brand_logo" />
                </div>
            </div>
        </template>
        <div class="row m-b-lg">
            <div class="col-md-10"></div>
            <div class="col-md-2">
                <a :href="editLink" class="btn btn-primary">Edit Campaign</a>
                <a href="/campaigns" class="btn btn-primary">Done</a>
            </div>
        </div>
    </div>
</template>

<script scoped>
    import { mapGetters,mapActions } from 'vuex';

    export default {
        props: ['campaignId'],

        mounted() {
            this.getCampaign(this.campaignId)
        },

        computed: {
            ...mapGetters('campaign', ['campaign']),

            isCpmAquisition() {
                return this.campaign.campaign_type.includes(2);
            },

            editLink() {
                return `/campaigns/${this.campaign.id}/edit`;
            }
        },

        methods: {
            ...mapActions('campaign', ['getCampaign'])
        }
    }
</script>