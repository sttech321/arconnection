<template>
    <div class="col-md-12 col-sm-12 col-xs-12">
        <table class="table table-striped" v-if="campaigns.length">
            <thead>
            <tr>
                <th>Campaign Name</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Campaign Type</th>
                <th>Daily Budget</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="campaign in campaigns">
                <td v-text="campaign.name"></td>
                <td>{{ campaign.start_date | moment(dateFormat) }}</td>
                <td>{{ campaign.end_date | moment(dateFormat) }}</td>
                <td width="30%">
                    <p v-for="type in campaign.campaignTypes" v-text="type"></p>
                </td>
                <td>{{ campaign.daily_budget | currency }}</td>
                <td>
                    <span v-if="parseInt(campaign.status) === parseInt(activeStatus)" class="label label-success">Active</span>
                    <span v-else-if="parseInt(campaign.status) === parseInt(expiredStatus)" class="label label-warning">Expired</span>
                    <span v-if="!campaign.hasAds" class="label label-warning">No Ads</span>
                </td>
                <td>
                    <div class="btn-toolbar">
                        <div class="btn-group btn btn-default">
                            <a :href="getCampaignViewLink(campaign.id)">
                                <i class="fa fa-eye fa-2x"></i>
                            </a>
                        </div>
                        <div class="btn-group btn btn-default">
                            <a :href="getCampaignEditLink(campaign.id)">
                                <i class="fa fa-pencil fa-2x"></i>
                            </a>
                        </div>
                        <div class="btn-group btn btn-default" style="color: red;">
                            <i class="fa fa-times fa-2x" @click.prevent="removeCampaign(campaign.id)"></i>
                        </div>
                    </div>
                </td>
            </tr>
            </tbody>
        </table>
        <div v-else-if="isLoaded" class="alert alert-info">
            <p>No Campaigns have been created yet</p>
        </div>
        <div v-else class="row text-center">
            <i class="fa fa-spinner fa-spin fa-5x"></i>
        </div>
    </div>
</template>

<script scoped>
    import { mapGetters, mapActions } from 'vuex';
    import {DATE_FORMATS, CURRENCY_CONFIG} from './constants.js';
    import VueCurrencyFilter from 'vue-currency-filter';

    Vue.use(require('vue-moment'));

    Vue.use(VueCurrencyFilter, CURRENCY_CONFIG);

    export default {
        props: {
            /*campaigns: {
              required: false,
            }*/
        },
        data() {
            return {
                isLoaded: false,
                dateFormat: DATE_FORMATS.human
            }
        },

        computed: {
            ...mapGetters('campaign', ['campaigns', 'activeStatus', 'expiredStatus'])
        },

        mounted() {
            this.getCampaigns()
                .then(() => {
                    this.isLoaded = true;
                });
        },

        methods: {
            ...mapActions('campaign', [
                'getCampaigns',
                'deleteCampaign'
            ]),

            getCampaignEditLink(campaignId) {
                return `/campaigns/${campaignId}/edit`;
            },

            getCampaignViewLink(campaignId) {
                return `/campaigns/${campaignId}`;
            },

            removeCampaign(campaignId) {
                this.$swal({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.value) {
                        this.deleteCampaign(campaignId)
                            .then(response => {
                                this.getCampaigns();
                                this.$swal(
                                    'Deleted!',
                                    'Your file has been deleted.',
                                    'success'
                                );
                            })
                    }
                })
            }
        }
    }
</script>
