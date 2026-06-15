<template>
    <div class="col-md-12 m-t-lg">
        <div class="row">
            <div class="col-md-2">
                <strong>Name</strong>
            </div>
            <div class="col-md-10">
                <p v-text="this.ad.name"></p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-2">
                <strong>Type</strong>
            </div>
            <div class="col-md-10">
                <p v-text="this.ad.typeName"></p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-2">
                <strong>Video</strong>
            </div>
            <div class="col-md-10" v-if="this.ad.video_url">
                <video width="320" height="240" controls>
                    <source :src="this.ad.video_url" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>
        </div>
        <div class="row">
            <div class="col-md-2">
                <strong>Call to action URL</strong>
            </div>
            <div class="col-md-10">
                <a :href="this.ad.call_to_action_url" target="_blank">{{ this.ad.call_to_action_url }}</a>
            </div>
        </div>
        <div class="row m-b-lg">
            <div class="col-md-10"></div>
            <div class="col-md-2">
                <a :href="editLink" class="btn btn-primary">Edit ad</a>
                <a href="/ads" class="btn btn-primary">Done</a>
            </div>
        </div>
    </div>
</template>

<script scoped>
    import { mapGetters,mapActions } from 'vuex';

    export default {
        props: ['adId'],

        mounted() {
            this.getAd(this.adId)
        },

        computed: {
            ...mapGetters('ads', ['ad']),

            editLink() {
                return `/ads/${this.ad.id}/edit`;
            }
        },

        methods: {
            ...mapActions('ads', ['getAd'])
        }
    }
</script>