Vue.component('ar-create-form', {

    template: '#ArCreateForm',

    data: function () {
        return {
            form: new SparkForm({
                ad: '',
                user_id: '',
                target_image_url: '',
                name: '',
                armode: '',
                video_url: '',
                audio_url: '',
                bundle_name: '',
                ios_package_url: '',
                android_package_url: '',
                ar_logo_url: '',
                landing_page_url: '',
                cta_btn_url: '',
                searchable: '',
                flip: '',
                active: '',
                alpha_vid: '',
                touch_action: '',
                discription: '',
                category_id: ''
            })
        }
    },

    methods: {
        submit() {
            Spark.post('/augmentations', this.form)
                .then(response => {
                    console.log(response);
                });
        }
    }
});
