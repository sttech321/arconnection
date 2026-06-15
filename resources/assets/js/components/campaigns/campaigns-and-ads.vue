<template>
    <div class="m-l-lg m-r-lg">
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item" :class="{'active': currentTab === 'campaign'}" @click="currentTab = 'campaign'">
                <a class="nav-link" :class="{'active': currentTab === 'campaign'}" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home"
                   aria-selected="true">{{campaignId ? 'Edit' : 'Create'}} Campaign</a>
            </li>
            <li class="nav-item" ref="adsRef" :class="{'active': currentTab === 'ads'}" @click="currentTab = 'ads'">
                <a class="nav-link"  :class="{'active': currentTab === 'ads'}" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile"
                   aria-selected="false">Assign Ads</a>
            </li>
        </ul>
        <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade"  :class="{'show active in': currentTab === 'campaign'}" id="home" role="tabpanel" aria-labelledby="home-tab">
                <template v-if="campaignId">
                    <campaigns-edit :campaign-id="campaignId"></campaigns-edit>
                </template>
                <template v-else>
                    <campaigns-create @campaignCreated="changeCurrentTab"></campaigns-create>
                </template>
            </div>
            <div class="tab-pane fade" :class="{'show active in': currentTab === 'ads'}" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                <campaigns-ads></campaigns-ads>
            </div>
        </div>
    </div>
</template>

<script scoped>
    // import Popper from 'popper.js';

    export default {
        props: [ 'campaignId' ],

        data() {
            return {
                currentTab: 'campaign'
            }
        },

        mounted() {
            // const popper = new Popper(this.$refs.adsRef, {
            //     placement: 'bottom'
            // });
        },

        methods: {
            changeCurrentTab() {
                console.debug('receiving');
                this.currentTab = 'ads';
            }
        }
    }
</script>