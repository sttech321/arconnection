<template>
  <div class="container">
    <div class="row">
      <div class="col-6">
        <!-- search bar -->
        <div class="text-center form-group has-success">
          <input
            class="form-control width-size"
            type="text"
            placeholder="Search User"
            v-model="searchTerm"
            @keyup="searchUser"
          />
        </div>
        <table class="table table-dark">
          <thead>
            <tr>
              <th scope="col">Name</th>
              <th scope="col">Email</th>
              <th scope="col">Show User</th>
              <th scope="col">Edit User</th>
            </tr>
          </thead>
          <tbody v-for="(user,item) in userArray" :key="item">
            <tr>
              <td>{{user.name}}</td>
              <td>{{user.email}}</td>
              <td>
                <button class="btn btn-primary" @click="showModal(user.id)">Details</button>
              </td>
              <td>
                <button class="btn btn-warning" @click="showModalEdit(user.id)">Edit</button>
              </td>
            </tr>
          </tbody>
        </table>
        <!-- Pagination -->
        <div class="pagContainer padding-top">
          <button class="btn btn-primary" :disabled="buttonStateA" @click="prevPage">Prev</button>
          <button class="btn btn-primary" :disabled="buttonStateN" @click="nextPage">Next</button>
        </div>
      </div>

      <!-- Modal View -->
      <div class="col-6">
        <modal :showModal="showSourceDialog" :closeAction="closeSourceDialog">
          <h4 slot="header" class="text-center">User: {{currentUser.name}}</h4>
          <div slot="body">
            <p>
              <span>Email:</span>
              {{currentUser.email}}
            </p>
            <p>
              <span>Role:</span>
              {{role ? role : 'No Role'}}
            </p>
            <p>
              <span>Current Team Id:</span>
              {{currentUser.current_team_id}}
            </p>
            <p>
              <span>Trial Ends At:</span>
              {{currentUser.trial_ends_at}}
            </p>
            <p>
              <span>Last Read Announcements At:</span>
              {{currentUser.last_read_announcements_at}}
            </p>
          </div>
          <button slot="footer" class="btn btn-dark" @click="closeSourceDialog">Close</button>
        </modal>
      </div>

      <!-- Modal edit -->
      <div class="col-6">
        <modal :showModal="showSourceDialogEdit" :closeAction="closeSourceDialog">
          <h4 slot="header" class="text-center">User: {{currentUser.name}}</h4>
          <div slot="body">
            <p>
              <span>Email:</span>
              {{currentUser.email}}
            </p>
            <p>
              <span>Current Role:</span>
              {{role ? role : 'No Role'}}
            </p>
            <p>
              <span>Options:</span>
              <select class="caja" v-model="newRole.roleEnterprise">
                <option value="none">no role</option>
                <option value="licensed-gold">licensed-gold</option>
                <option value="licensed-platinum">licensed-platinum</option>
                <option value="admin">admin</option>
              </select>
            </p>
          </div>
          <button slot="footer" class="btn btn-dark" @click="closeSourceDialog">Close</button>
          <button slot="footer" class="btn btn-success" @click="confirmation">Apply</button>
        </modal>
      </div>

      <!-- Modal message -->
      <div class="col-6">
        <modal :showModal="showMessage" :closeAction="closeSourceDialog">
          <h4 slot="header" class="text-center">Warning</h4>
          <div slot="body">
            <p>
              Are you sure you would like to change the role of this user to:
              <span>{{newRole.roleEnterprise=='none'? 'no' : newRole.roleEnterprise }} role</span>
              ?
              {{newRole.roleEnterprise=='none' ? '': messageEnterprise}}
            </p>
          </div>
          <button slot="footer" class="btn btn-dark" @click="closeSourceDialog">Cancel</button>
          <button slot="footer" class="btn btn-success" @click="addRole">Ok</button>
        </modal>
      </div>
    </div>
  </div>
</template>

<script>
import axios from "axios";
import Modal from "modal-vue";

export default {
  components: {
    Modal
  },

  props: ["userPropsTest", "nameName"],
  data() {
    return {
      userTest: this.userPropsTest,
      showMessage: false,
      showSourceDialog: false,
      showSourceDialogEdit: false,
      userArray: [],
      currentUser: [],
      role: "Not Found",
      searchTerm: "",
      newRole: {
        id: "",
        roleEnterprise: "none"
      },
      messageEnterprise:
        "This should only be done for a user without subscriptions.",

      //pagination
      nextPag: "",
      prevPag: "",
      lastPag: "",
      buttonStateN: false,
      buttonStateA: true
    };
  },

  created() {
    this.getUsers();
  },
  methods: {
    pagination(res) {
      this.userArray = res.data.data;
      this.nextPag = res.data.next_page_url;
      this.prevPag = res.data.prev_page_url;
      this.prevPag ? (this.buttonStateA = false) : (this.buttonStateA = true);
      this.nextPag ? (this.buttonStateN = false) : (this.buttonStateN = true);
    },
    async searchUser() {
      try {
        if (this.searchTerm != "") {
          let res = await axios.get("/admin/users/search/" + this.searchTerm);
          this.pagination(res);
        } else {
          this.getUsers();
        }
      } catch (error) {
        console.log(error);
      }
    },
    async nextPage() {
      try {
        let res = await axios.get(this.nextPag);
        this.pagination(res);
      } catch (error) {
        console.log(error);
      }
    },
    async prevPage() {
      try {
        let res = await axios.get(this.prevPag);
        this.pagination(res);
      } catch (error) {
        console.log(error);
      }
    },
    confirmation() {
      this.showMessage = true;
      this.showSourceDialogEdit = false;
    },
    async addRole() {
      try {
        if (this.newRole.roleEnterprise == "none") {
          let res = await axios.post("/admin/users/remove-role", this.newRole);
        } else {
          let res = await axios.post("/admin/users/add-role", this.newRole);
        }
      } catch (error) {
        console.log(error);
      }
      this.closeSourceDialog();
    },
    showModal(id) {
      this.getUser(id);
      this.showSourceDialog = true;
    },
    showModalEdit(id) {
      this.getUser(id);
      this.showSourceDialogEdit = true;
    },
    closeSourceDialog() {
      this.showMessage = false;
      this.showSourceDialog = false;
      this.showSourceDialogEdit = false;
    },

    async getUsers() {
      try {
        let res = await axios.get("/admin/users");
        this.pagination(res);
      } catch (error) {
        console.log(error);
      }
    },
    async getUser(id) {
      try {
        let res = await axios.get("/admin/users/" + id);
        this.currentUser = res.data.user;
        this.newRole.id = res.data.user.id;
        this.newRole.roleEnterprise =
          this.currentUser.roles.toString() || "none";
        this.role = this.currentUser.roles.toString();
      } catch (error) {
        console.log(error);
      }
    }
  }
};
</script>

<style scoped>
.padding-top {
  padding-top: 15px;
}
.container {
  padding-bottom: 40px;
}
input::placeholder {
  font-style: italic;
}
.width-size {
  width: 50%;
  margin-bottom: 25px;
  margin-top: 50px;
}
.pagContainer {
  text-align: center;
}
.caja {
  margin: 20px auto 40px auto;
  border: 1px solid #d9d9d9;
  height: 35px;
  overflow: hidden;
  width: 230px;
  position: relative;
}
select {
  background: transparent;
  border: none;
  font-size: 14px;
  height: 30px;
  padding: 5px;
  width: 250px;
}
select:focus {
  outline: none;
}

.caja::after {
  content: "\025be";
  display: table-cell;
  padding-top: 7px;
  text-align: center;
  width: 30px;
  height: 30px;
  background-color: #d9d9d9;
  position: absolute;
  top: 0;
  right: 0px;
  pointer-events: none;
}

.bg-color {
  background: cyan;
}
p {
  color: rgb(99, 99, 100);
  font-size: 16px;
}

span {
  font-weight: bold;
  color: #000;
}
</style>