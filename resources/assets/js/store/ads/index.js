export default {
    namespaced: true,
    

    

    state: {
        ads: [],
        ad: {
            name: null,
            type: null,
            video_url: null,
            call_to_action_url: null,
        },
        errors: {},
        adId: null
    },

    getters: {
        name: state => state.ad.name,

        type: state => state.ad.type,

        videoUrl: state => state.ad.video_url,

        callToActionUrl: state => state.ad.call_to_action_url,

        errors: state => state.errors,

        ads: state => state.ads,

        ad: state => state.ad
    },

    mutations: {
        setAdField: (state, {field, value}) => state.ad[field] = value,

        setAd: (state, ad) => state.ad = ad,

        setAds: (state, ads) => state.ads = ads,

        setErrors: (state, errors) => state.errors = errors,

        setAdId: (state, adId) => state.adId = adId
    },

    actions: {
        getAds({commit}) {
            return axios.get('/advertisers/ads')
                .then(({data}) => {
                    commit('setAds', data.data)
                })
        },

        getAd({commit}, adId) {
            commit('setAdId', adId);
            return axios.get(`/advertisers/ads/${adId}`)
            .then(({data}) => {
                    commit('setAd', data.data)
            }, ({response}) => {
               
                console.log(response.data.message);

                if (response.status == 403) {
                    window.location.href = '/advertisers#/ads';
                }
            })
        },

        createAd({state, commit, dispatch}) {
            axios.post('/advertisers/ads', state.ad)
                .then(response => {
                    //window.location.href = '/ads';
                    dispatch('getAds').then(() => {
                      window.location.href = 'advertisers#/ads';
                      commit('setAd', {
                        name: null,
                        type: null,
                        video_url: null,
                        call_to_action_url: null,
                      })
                    });
                }).catch(error => {
                commit('setErrors', error.response.data.errors);
            })
        },

        updateAd({state, commit}) {
            
            axios.put(`/advertisers/ads/${state.adId}`, state.ad)
                .then(response => {
                    window.location.href = '/advertisers#/ads';
                }).catch(error => {
                commit('setErrors', error.response.data.errors);
            })
        },

        deleteAd({action}, adId) {
            return axios.delete(`/advertisers/ads/${adId}`);
        }
    }
}