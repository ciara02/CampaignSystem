<template>
  <div class="page-wrapper" id="main-wrapper">

    <div class="position-relative overflow-hidden text-bg-light min-vh-100 d-flex align-items-center justify-content-center">

      <div class="card w-100" style="max-width: 450px;">
        <div class="card-body">

          <!-- Logo -->
          <div class="text-center py-3">
          <img :src="logo" style="width:150px;" />
          </div>

          <p class="mt-2">Please enter the email address you'd like your password reset information sent to</p>

            <div class="mb-3">
              <label>Enter email address</label>
              <input v-model="form.email" type="email" class="form-control">
            </div>

            <button class="btn btn-primary w-100 mb-3 mt-2" type="button" @click="RequestPasswordReset">
              Request Password Reset
            </button>

            <div class="d-flex justify-content-center mt-3">
              <a href="/login" class="text-primary ms-2 ">Back to Login</a>
            </div>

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
    async RequestPasswordReset() {
      try {
        const response = await axios.post('/api/request-password-reset', {
          email: this.form.email
        });

        if (response.data.success) {
          Swal.fire({
            icon: 'success',
            title: 'Success',
            text: response.data.message,
          });
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: response.data.message,
          });
        }
      } catch (error) {
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: error.response?.data?.message || 'An error occurred while requesting password reset.',
        });
      }
    }
  }
};
</script>