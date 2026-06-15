<template>
    <campaign-form :is-update="true"></campaign-form>
</template>

<script scoped>
    import campaignForm from './form';
    import { mapActions } from 'vuex';

    export default {
        props: ['campaignId'],

        components: { campaignForm },

        mounted() {
            this.getCampaign(this.campaignId)
                .catch(() => {
                    window.location.href = '/campaigns';
                })
        },

        methods: {
            ...mapActions('campaign', ['getCampaign']),
        }
    }
</script>