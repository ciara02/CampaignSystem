<template>
  <div class="page-wrapper" id="main-wrapper">

    <div class="position-relative overflow-hidden text-bg-light min-vh-100 d-flex align-items-center justify-content-center">

      <div class="card w-100" style="max-width: 500px;">
        <div class="card-body">

          <!-- Logo -->
          <div class="text-center py-3">
          <img :src="logo" style="width:150px;" />
          </div>

          <p class="text-center">Your Social Campaigns</p>

            <div class="mb-3">
              <label>Email</label>
              <input v-model="form.email" type="email" class="form-control">
            </div>

            <div class="mb-3">
              <label>Set Password</label>
              <input v-model="form.password" type="password" class="form-control">
            </div>

            <div class="mb-3">
              <label>Confirm Password</label>
              <input v-model="form.confirmPassword" type="password" class="form-control">
            </div>

            <button class="btn btn-primary w-100 mb-3" type="button" @click="login">
              Save Password
            </button>

        </div>
      </div>

    </div>

  </div>
</template>

<script>
import axios from "axios";
import Swal from "sweetalert2";

export default {
  data() {
    return {
      logo: "/assets/images/logos/Aukey.png",
      form: {
        id: "", 
        password: "",
        confirmPassword: ""
      }
    };
  },

  mounted() {
    this.form.id = this.$route.query.id || "";
  },

  methods: {
  async login() {
    if (!this.form.password || !this.form.confirmPassword) {
      Swal.fire({
        icon: "warning",
        title: "Missing Fields",
        text: "Please fill in all fields.",
      });
      return;
    }

    if (this.form.password !== this.form.confirmPassword) {
      Swal.fire({
        icon: "error",
        title: "Password Mismatch",
        text: "Passwords do not match.",
      });
      return;
    }

    const token = localStorage.getItem("token");

    const data = {
      id: this.form.id,
      password: this.form.password,
    };

    try {
      await axios.post("/setPassword", data, {
        headers: {
          Authorization: `Bearer ${token}`,
        },
      });

      Swal.fire({
        icon: "success",
        title: "Success!",
        text: "Password has been set. You can now login.",
      });

      this.$router.push("/login");

    } catch (error) {
      Swal.fire({
        icon: "error",
        title: "Error",
        text: error.response?.data?.message || "Something went wrong",
      });
    }
  }
  }
};
</script>