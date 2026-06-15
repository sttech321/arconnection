<template>
    <div class="col-md-12 col-sm-12 col-xs-12">
        <!--<a href="#newAd" aria-controls="newAd" role="tab" data-toggle="tab" class="btn btn-primary pull-right m-t-lg m-b-md">New ad</a>-->
        <table class="table table-striped" v-if="ads.length">
            <thead>
            <tr>
                <th>Ad Name</th>
                <th>Video Type</th>
                <th>Assigned</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="ad in ads">
                <td v-text="ad.name"></td>
                <td v-text="ad.typeName"></td>
                <td>
                    <span class="label label-success" v-if="ad.hasCampaigns">Assigned</span>
                    <span class="label label-info" v-else>Unassigned</span>
                </td>
                <td>
                    <div class="btn-toolbar">
                        <div class="btn-group btn btn-default">
                            <a :href="getAdViewLink(ad.id)">
                                <i class="fa fa-eye fa-2x"></i>
                            </a>
                        </div>
                        <div class="btn-group btn btn-default">
                            <a :href="getAdEditLink(ad.id)">
                                <i class="fa fa-pencil fa-2x"></i>
                            </a>
                        </div>
                        <div class="btn-group btn btn-default" style="color: red;">
                            <i class="fa fa-times fa-2x" @click.prevent="removeAd(ad.id)"></i>
                        </div>
                    </div>
                </td>
            </tr>
            </tbody>
        </table>
        <div v-else-if="isLoaded" class="alert alert-info">
            <p>No Ads have been created yet</p>
        </div>
        <div v-else class="row text-center">
            <i class="fa fa-spinner fa-spin fa-5x"></i>
        </div>
    </div>
</template>

<script scoped>
    import { mapGetters, mapActions } from 'vuex';

    export default {
        data() {
            return {
                isLoaded: false,
            }
        },

        computed: {
            ...mapGetters('ads', ['ads'])
        },

        mounted() {
            this.getAds()
                .then(() => {
                    this.isLoaded = true;
                })
        },

        methods: {
            ...mapActions('ads', [
                'getAds',
                'deleteAd'
            ]),

            getAdEditLink(adId) {
                return `/ads/${adId}/edit`;
            },

            getAdViewLink(adId) {
                return `/ads/${adId}`;
            },

            removeAd(adId) {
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
                        this.deleteAd(adId)
                            .then(response => {
                                this.getAds();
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