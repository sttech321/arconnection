<template>
    <campaign-form @campaignCreated="$emit('campaignCreated')"></campaign-form>
</template>

<script scoped>
    import campaignForm from './form';
    export default {
        components: { campaignForm }
    }
</script>