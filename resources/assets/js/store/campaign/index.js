export default {
    namespaced: true,

    state: {
        campaigns: [],
        activeStatus: 1,
        expiredStatus: 2,
        campaignId: null,
        campaign: {
            name: null,
            start_date: null,
            end_date: null,
            campaign_type: [],
            daily_budget: null,
            active: null,
            licensed_discount: [],
            total_amount: null,
            cta_btn: null,
            landing_page_url: null,
            brand_logo: null,
            ads: []
        },
        errors: {},
        campaignAds: []
    },

    getters: {
        name: state => state.campaign.name,

        startDate: state => state.campaign.start_date,

        endDate: state => state.campaign.end_date,

        campaignType: state => state.campaign.campaign_type,

        dailyBudget: state => state.campaign.daily_budget,

        active: state => state.campaign.active,

        campaignAmount: state => state.campaign.campaign_amount,

        licensedDiscount: state => state.campaign.licensed_discount,

        totalAmount: state => state.campaign.total_amount,

        videoType: state => state.campaign.video_type,

        video: state => state.campaign.video,

        ctaBtn: state => state.campaign.cta_btn,

        landingPageUrl: state => state.campaign.landing_page_url,

        brandLogo: state => state.campaign.brand_logo,

        errors: state => state.errors,

        campaigns: state => state.campaigns,

        campaign: state => state.campaign,

        campaignAds: state => state.campaignAds,

        campaignId: state => state.campaignId,

        activeStatus: state => state.activeStatus,

        expiredStatus: state => state.expiredStatus
    },

    mutations: {
        setCampaignFields: (state, {field, value}) => state.campaign[field] = value,

        setErrors: (state, errors) => state.errors = errors,

        setCampaign: (state, campaign) => state.campaign = campaign,

        setCampaignId: (state, campaignId) => state.campaignId = campaignId,

        setCampaigns: (state, campaigns) => state.campaigns = campaigns,

        setCampaignAds: (state, ads) => state.campaignAds = ads,

        addAdToCampaign: (state, ad) => state.campaign.ads.push(ad),

        removeAddFromCampaign: (state, index) => state.campaign.ads.splice(index, 1)
    },

    actions: {
        getCampaigns({commit}) {
            return axios.get('/api/campaigns')
                .then(({data}) => {
                    commit('setCampaigns', data.data);
                })
        },

        getCampaign({commit}, campaignId) {
            commit('setCampaignId', campaignId);

            return axios.get(`/api/campaigns/${campaignId}`)
                .then(({data}) => {
                    commit('setCampaign', data.data);
                    commit('setCampaignAds', data.data.ads);
                })
        },

        createCampaign({state, commit, dispatch}) {
            return axios.post('/campaigns', state.campaign)
                .then(({data}) => {
                    commit('setCampaign', data.data);
                    commit('setCampaignId', data.data.id);
                    commit('setCampaignAds', data.data.ads);
                    dispatch('getCampaigns');
                    return data;
                }).catch(error => {
                    commit('setErrors', error.response.data.errors);
                    return error;
                })
        },

        updateCampaign({state, commit}) {
            axios.put(`/api/campaigns/${state.campaign.id}`, state.campaign)
                .then(response => {
                    window.location.href = '/campaigns';
                }).catch(error => {
                commit('setErrors', error.response.data.errors);
            })
        },

        deleteCampaign({action}, campaignId) {
            return axios.delete(`/api/campaigns/${campaignId}`)
        }
    }
}