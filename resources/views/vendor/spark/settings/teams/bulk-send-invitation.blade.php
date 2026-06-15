<spark-bulk-send-invitation :user="user" :team="team" :billable-type="billableType" inline-template>
    <div class="panel panel-default">
        <div class="panel-heading">Send Bulk Invitations</div>

        <div class="panel-body">
            <!-- Success Message -->
            <div class="alert alert-success" v-if="form.successful">
                The invitations has been sent!
            </div>

            <form class="form-horizontal" role="form" v-if="canInviteMoreTeamMembers">
                <!-- E-Mail Address -->
                <div class="form-group" :class="{'has-error': form.errors.has('file')}">
                    <label class="col-md-4 control-label">CSV file</label>

                    <div class="col-md-6">
                        <input type="file" class="form-control" name="file" v-model="form.file" @change="changeFile($event.target.files)">
                        <span class="help-block" v-if="hasTeamMembersLimit">
                            You currently have @{{ remainingTeamMembers }} invitation(s) remaining.
                        </span>
                        <span class="help-block" v-show="form.errors.has('file')">
                            @{{ form.errors.get('file') }}
                        </span>
                    </div>
                </div>

                <!-- Send Invitation Button -->
                <div class="form-group">
                    <div class="col-md-offset-4 col-md-6">
                        <button type="submit" class="btn btn-primary"
                                @click.prevent="send"
                                :disabled="form.busy">

                            <span v-if="form.busy">
                                <i class="fa fa-btn fa-spinner fa-spin"></i>Sending
                            </span>

                            <span v-else>
                                Send Invitation
                            </span>
                        </button>
                    </div>
                </div>
            </form>

            <div v-else>
                <span class="text-danger">
                    Your current plan doesn't allow you to invite more members, please <a href="{{ url('/settings#/subscription') }}">upgrade your subscription</a>.
                </span>
            </div>
        </div>
    </div>
</spark-bulk-send-invitation>
