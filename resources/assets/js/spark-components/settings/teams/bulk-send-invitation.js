var base = require('settings/teams/send-invitation');

Vue.component('spark-bulk-send-invitation', {
    mixins: [base],

    data() {
        return {
            file: null,
            form: new SparkForm({
                file: null
            })
        };
    },

    methods: {
        changeFile(files) {
            this.file = files.length ? files.item(0) : null;
        },

        /**
         * Send a bulk invitation.
         */
        send() {
            const uri = `/settings/${Spark.pluralTeamString}/${this.team.id}/bulk-invitations`;

            const formObject = _.omit(JSON.parse(JSON.stringify(this.form)), (val, key) => {
                return _.contains(['errors', 'busy', 'successful'], key);
            });

            const formData = new FormData();
            _.each(formObject, (value, field) => {
                let val = field === 'file' ? this.file : value;
                formData.append(field, val);
            });

            this.sendForm('post', uri, formData)
                .then(() => {
                    this.file = null;
                    this.form.file = null;

                    this.$parent.$emit('updateInvitations');
                });
        },

        /**
         * Send the form to the back-end server.
         *
         * This function will clear old errors, update "busy" status, etc.
         */
        sendForm(method, uri, formData) {
            return new Promise((resolve, reject) => {
                this.form.startProcessing();

                axios[method](uri, formData)
                    .then(response => {
                        this.form.finishProcessing();

                        resolve(response.data);
                    })
                    .catch(errors => {
                        this.form.setErrors(errors.response.data.errors);

                        reject(errors.response.data);
                    });
            });
        }
    }
});
