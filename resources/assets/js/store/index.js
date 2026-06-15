import Vue from 'vue';
import Vuex from 'vuex';

Vue.use(Vuex);

import campaign from './campaign';
import ads from './ads';

export default new Vuex.Store({
    modules: {
        campaign,
        ads
    }
})