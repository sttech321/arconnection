<template>
    <div class="m-l-lg m-r-lg m-t-lg">
        <template v-if="campaignId">
            <div class="row m-b-lg">
                <div class="col-md-6">
                    <select id="campaign_name"
                            name="campaign_name"
                            required="required"
                            v-model="adId"
                            class="form-control input-md">
                        <option :value="null">Assign Ad</option>
                        <option v-for="ad in ads" :value="ad.id" v-text="ad.name"></option>
                    </select>
                </div>
            </div>

            <div class="row">
                <table class="table table-striped" v-if="campaignAds.length">
                    <thead>
                    <tr>
                        <th>Ad Name</th>
                        <th>Video Type</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="(ad, index) in campaignAds">
                        <td v-text="ad.name"></td>
                        <td v-text="ad.typeName"></td>
                        <td>
                            <div class="btn-toolbar">
                                <div class="btn-group btn btn-default">
                                    <a :href="getAdViewLink(ad.id)">
                                        <i class="fa fa-eye fa-2x"></i>
                                    </a>
                                </div>
                                <div class="btn-group btn btn-default" style="color: red;">
                                    <i class="fa fa-times fa-2x" @click.prevent="unAssignAd(ad.id, index)"></i>
                                </div>
                            </div>
                        </td>
                    </tr>
                    </tbody>
                </table>
                <div v-else class="alert alert-info">
                    There is no Ads assigned to this campaign
                </div>
            </div>

            <div class="form-group" v-if="adId !== null">
                <div class="m-r-sm">
                    <button name="digital_signature" class="btn btn-primary pull-left m-r-sm" @click.prevent="saveAds">Save</button>
                </div>
            </div>
        </template>
        <template v-else>
            <div class="alert alert-info">You need a campaign before you can assign ads</div>
        </template>
    </div>
</template>

<script scoped>
    import { mapGetters, mapActions, mapMutations } from 'vuex';

    export default {
        data() {
            return {
                adId: null
            }
        },

        computed: {

            ...mapGetters('campaign', [
                'campaignAds',
                'campaignId'
            ]),

            ads() {
                return _.filter(this.$store.getters['ads/ads'], ad => {
                    return _.findIndex(this.$store.getters['campaign/campaignAds'], campaignAd => campaignAd.id === ad.id) === -1;
                })
            }
        },

        mounted() {
            this.getAds();
        },

        methods: {
            ...mapActions('ads', ['getAds']),

            ...mapMutations('campaign', [
                'addAdToCampaign',
                'removeAddFromCampaign'
            ]),

            getAdViewLink(adId) {
                return `/ads/${adId}`;
            },

            unAssignAd(adId, index) {
                this.$swal({
                    title: 'Are you sure?',
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, remove it!'
                }).then((result) => {
                    if (result.value) {
                        axios.delete(`/api/campaigns/${this.campaignId}/ads/${adId}`)
                            .then(response => {
                                this.removeAddFromCampaign(index);
                                this.$swal(
                                    'Removed!',
                                    'Ad successfully removed from campaign',
                                    'success'
                                );
                            })
                    }
                })
            },

            saveAds() {
                axios.post(`/api/campaigns/${this.campaignId}/ads/${this.adId}`)
                    .then(response => {
                        const ad = _.findWhere(this.ads, { id: this.adId });
                        // const ad = _.find(this.ads, ad => { return ad.id === this.adId });
                        this.addAdToCampaign(ad);
                        this.adId = null;
                        window.location.href = '/campaigns';
                    })
            }
        }
    }
</script>