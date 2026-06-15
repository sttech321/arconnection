/*
 |--------------------------------------------------------------------------
 | Laravel Spark Bootstrap
 |--------------------------------------------------------------------------
 |
 | First, we will load all of the "core" dependencies for Spark which are
 | libraries such as Vue and jQuery. This also loads the Spark helpers
 | for things such as HTTP calls, forms, and form validation errors.
 |
 | Next, we'll create the root Vue application for Spark. This will start
 | the entire application and attach it to the DOM. Of course, you may
 | customize this script as you desire and load your own components.
 |
 */

require('spark-bootstrap');

require('./components/bootstrap');

Vue.component(
    'passport-clients',
    require('./components/passport/Clients.vue')
);

Vue.component(
    'passport-authorized-clients',
    require('./components/passport/AuthorizedClients.vue')
);

Vue.component(
    'passport-personal-access-tokens',
    require('./components/passport/PersonalAccessTokens.vue')
);

Vue.component('campaigns-index', require('./components/campaigns/index'));
Vue.component('campaigns-show', require('./components/campaigns/show'));
Vue.component('campaigns-create', require('./components/campaigns/create'));
Vue.component('campaigns-edit', require('./components/campaigns/edit'));
Vue.component('campaigns-and-ads', require('./components/campaigns/campaigns-and-ads'));
Vue.component('campaigns-ads', require('./components/campaigns/ads'));

Vue.component('ads-index', require('./components/campaigns/ads/index'));
Vue.component('ads-show', require('./components/campaigns/ads/show'));
Vue.component('ads-create', require('./components/campaigns/ads/create'));
Vue.component('ads-edit', require('./components/campaigns/ads/edit'));

//admin ui
Vue.component('admin-ui', require('./components/admin.vue'));

/**
 * Uncomment below when compiling to production
 */
Vue.config.devtools = false;
Vue.config.debug = false;
Vue.config.silent = true;

import store from './store/index';
import DatePicker from 'vue2-datepicker';

import VueSweetAlert2 from 'vue-sweetalert2';
Vue.use(VueSweetAlert2);

var app = new Vue({
    mixins: [require('spark')],
    store
});
