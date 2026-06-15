<template>
    <div class="form-horizontal m-t-lg">
        <div class="form-group" :class="{'has-error': hasNameError}">
            <label for="ad_name" class="control-label col-md-2">Ad Name</label>
            <div class="col-md-6">
                <input id="ad_name"
                       name="ad_name"
                       type="text"
                       placeholder="Ad Name"
                       required="required"
                       v-model="name"
                       class="form-control input-md">
                <p v-if="hasNameError" class="help-block alert-danger" v-text="nameError"></p>
            </div>
        </div>
        <div class="form-group" :class="{'has-error': hasTypeError}">
            <label class="col-md-2 control-label">Video Type</label>
            <div class="col-md-6">
                <div class="radio">
                    <label for="ad_video_type_1">
                        <input type="radio"
                               name="licensed_type"
                               id="ad_video_type_1"
                               v-model="type"
                               :value="1">
                        16x9 Landscape HD Video
                    </label>
                </div>
                <div class="radio">
                    <label for="ad_video_type_2">
                        <input type="radio"
                               name="licensed_type"
                               id="ad_video_type_2"
                               v-model="type"
                               :value="2">
                        Transparent landscape Video (prepared for transparency)
                    </label>
                    <p class="help-block alert-danger" v-if="hasTypeError" v-text="typeError"></p>
                </div>
            </div>
        </div>
        <div class="row" v-if="videoUrl !== null && ! fileIsUploading">
            <div class="col-md-2"></div>
            <div class="col-md-10">
                <video width="320" height="240" controls>
                    <source :src="videoUrl" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>
        </div>
        <div class="form-group" :class="{'has-error': hasVideoUrlError}">
            <label for="upload_ads_video" class="col-md-2 control-label">Upload Video</label>
            <div class="col-md-4">
                <input id="upload_ads_video"
                       name="upload_ads_video"
                       type="file"
                       ref="videoFile"
                       @change="videoUploadChanged"
                       class="input-file">
                <i v-if="fileIsUploading" class="fa fa-spinner fa-spin fa-3x"></i>
                <p class="help-block alert-danger" v-if="hasVideoUrlError" v-text="videoUrlError"></p>
            </div>
        </div>

        <div class="form-group" :class="{'has-error': hasError}">
            <label for="ad_call_to_action_url" class="control-label col-md-2">Call to action URL</label>
            <div class="col-md-6">
                <input id="ad_call_to_action_url"
                       name="ad_call_to_action_url"
                       type="url"
                       placeholder="Call to action URL"
                       required="required"
                       v-model="callToActionUrl"
                       class="form-control input-md">
                <p v-if="hasCallToActionUrlError" class="help-block alert-danger" v-text="callToActionUrlError"></p>
            </div>
        </div>

        <div class="form-group" :class="{'disabled': fileIsUploading}">
            <div class="col-md-2"></div>
            <div v-if="isUpdate">
                <button name="digital_signature" :disabled="fileIsUploading" class="btn btn-primary pull-left m-r-sm" @click.prevent="updateAd">Update</button>
            </div>
            <div class="m-r-sm" v-else>
                <button name="digital_signature" :disabled="fileIsUploading" class="btn btn-primary pull-left m-r-sm" @click.prevent="createAd">Save</button>
            </div>
            <div>
                <a v-on:click="cancel()" aria-controls="ads" role="tab" data-toggle="tab" class="btn btn-default pull-left">Cancel</a>
            </div>
        </div>
    </div>
</template>

<script scoped>
    import { mapMutations, mapActions } from 'vuex';
    export default {
        props: ['isUpdate'],

        data() {
            return {
                fileIsUploading: false,
                videoUpdatedUrl: null,
            }
        },
        
        computed: {
            name: {
                get() {
                    return this.$store.getters['ads/name'];
                },

                set(value) {
                    this.updateAdField('name', value);
                }
            },

            type: {
                get() {
                    return this.$store.getters['ads/type'];
                },

                set(value) {
                    this.updateAdField('type', value);
                }
            },

            videoUrl() {
                return this.videoUpdatedUrl || this.$store.getters['ads/videoUrl'];
            },

            callToActionUrl: {
                get() {
                    return this.$store.getters['ads/callToActionUrl'];
                },

                set(value) {
                    this.updateAdField('call_to_action_url', value);
                }
            },

            nameError() {
                return this.$store.getters['ads/errors'].hasOwnProperty('name') ? this.$store.getters['ads/errors'].name[0] : '';
            },

            hasNameError() {
                return ! _.isEmpty(this.nameError);
            },

            typeError() {
                return this.$store.getters['ads/errors'].hasOwnProperty('type') ? this.$store.getters['ads/errors'].type[0] : '';
            },

            hasTypeError() {
                return ! _.isEmpty(this.typeError);
            },

            videoUrlError() {
                return this.$store.getters['ads/errors'].hasOwnProperty('video_url') ? this.$store.getters['ads/errors'].video_url[0] : '';
            },

            hasVideoUrlError() {
                return ! _.isEmpty(this.videoUrlError);
            },

            callToActionUrlError() {
                return this.$store.getters['ads/errors'].hasOwnProperty('call_to_action_url') ? this.$store.getters['ads/errors'].call_to_action_url[0] : '';
            },

            hasCallToActionUrlError() {
                return ! _.isEmpty(this.callToActionUrlError);
            },
        },

        methods: {
            ...mapMutations('ads', ['setAdField']),

            ...mapActions('ads', [
                'createAd',
                'updateAd'
            ]),

            updateAdField(field, value) {
                const payload = {
                    field,
                    value
                };

                this.setAdField(payload);
            },

            videoUploadChanged() {
                this.fileIsUploading = true;

                let formData = new FormData();
                formData.append('video', this.$refs.videoFile.files[0]);

                axios.post('/api/ads/video-upload', formData,{ headers: { 'Content-Type': 'multipart/form-data' }})
                    .then(({data}) => {
                        this.updateAdField('video_url', data.videoPath);
                        this.videoUpdatedUrl = data.videoUrl;
                        this.fileIsUploading = false;
                    })
            },

            cancel() {
                window.location.href = '/advertisers#/ads';
            }
        }
    }
</script>