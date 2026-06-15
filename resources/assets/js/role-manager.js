export const ROLES = window.Spark.roles;

export class RoleManager {
    /**
     * @param {string} role
     *
     * @return {boolean}
     */
    static hasRole(role) {
        role = this.normalize(role);
        return ROLES.hasOwnProperty(role) && window.Spark.state.user.roles.includes(role);
    }

    /**
     * @param {Array} roles
     *
     * @returns {boolean}
     */
    static hasAnyRole(roles) {
        // @todo
    }

    /**
     * @param {Array} roles
     *
     * @return {boolean}
     */
    static hasAllRoles(roles) {
        // @todo
    }

    /**
     * @param {string} role
     *
     * @return {string}
     */
    static normalize(role = '') {
        return role.toLowerCase().replace(/\s+/g, '-')
    }
}