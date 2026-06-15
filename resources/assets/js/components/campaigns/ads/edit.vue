<template>
    <ad-form :ad-id="adId" :is-update="true"></ad-form>
</template>

<script scoped>
    import adForm from './form';
    import { mapActions } from 'vuex';

    export default {
        props: ['adId'],

        components: { adForm },

        mounted() {
            this.getAd(this.adId)
                .catch(() => {
                    //window.location.href = '/ads';
                    window.location.href = 'advertisers#/ads';
                })
        },

        methods: {
            ...mapActions('ads', ['getAd']),
        }
    }
</script>