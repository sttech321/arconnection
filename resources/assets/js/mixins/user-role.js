import {RoleManager} from '../role-manager';

export default {
    methods: {
        /**
         * @inheritDoc
         */
        userHasRole(role) {
            return RoleManager.hasRole(role);
        }
    }
};