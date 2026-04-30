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

          <!-- Login Form -->

             <div class="mb-3">
              <label>Mall / Location</label>
              <input v-model="form.mall" type="text" class="form-control" placeholder="Select mall or area">
            </div>

            <div class="mb-3">
              <label>Store Name</label>
              <input v-model="form.store_name" type="text" class="form-control" placeholder="Store or reseller outlet name">
            </div>

            <div class="mb-3">
              <label>Contact Name</label>
              <input v-model="form.contact_name" type="text" class="form-control" placeholder="Primary account owner">
            </div>

            <div class="mb-3">
              <label>Email</label>
              <input v-model="form.email" type="email" class="form-control" placeholder="name@store.com">
            </div>


            <div class="d-flex justify-content-center align-items-center gap-2 ">
                <button class="btn btn-outline-primary col-md-5" type="button" @click="register">
                  Submit Registration
                </button>

                <button class="btn btn-outline-warning ms-2 col-md-5" type="button" @click="checkStore">
                  Check Existing Store
                </button>
              </div>

          <div class="d-flex justify-content-center mt-3">
              <p class="mb-0 fw-bold">Already have an account?</p>
              <a href="/login" class="text-primary ms-2">Login here</a>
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
        mall: "",
        store_name: "",
        contact_name: "",
        email: ""
      }
    };
  },

  methods: {
    async register() {
      if (!this.form.mall || 
          !this.form.store_name || 
          !this.form.contact_name || 
          !this.form.email) {
        
        Swal.fire({
          icon: "warning",
          title: "Missing Fields",
          text: "Please fill in all required fields.",
        });
        return;
      }

      try {
        Swal.fire({
          title: "Submitting...",
          text: "Please wait",
          allowOutsideClick: false,
          didOpen: () => {
            Swal.showLoading();
          },
        });

        const res = await axios.post("/registration", this.form);

        Swal.fire({
          icon: "success",
          title: "Registration Submitted",
          text: "Please wait for admin approval.",
          confirmButtonText: "OK"
        });

        this.form = {
          mall: "",
          store_name: "",
          contact_name: "",
          email: ""
        };

      } catch (error) {
        console.error(error);

        if (error.response && error.response.status === 422) {
          const errors = error.response.data.errors;

          let message = Object.values(errors).flat().join("\n");

          Swal.fire({
            icon: "error",
            title: "Validation Error",
            text: message,
          });

          return;
        }

       if (error.response && error.response.status === 409) {
          Swal.fire({
            icon: "error",
            title: "Already Registered",
            text: error.response.data.message || "This store is already registered.",
          });
          return;
        }

        Swal.fire({
          icon: "error",
          title: "Error",
          text: "Something went wrong. Please try again.",
        });
      }
    },
  async checkStore() {
    if (!this.form.email) {
      Swal.fire({
        icon: "warning",
        title: "Missing Email",
        text: "Please enter your email first.",
      });
      return;
    }

    try {
      const res = await axios.get("/checkStore", {
        params: { email: this.form.email }
      });

      const status = res.data.status;

      if (status === "approved") {
        Swal.fire({
          icon: "success",
          title: "Approved!",
          text: "Redirecting to password setup...",
          timer: 1500,
          showConfirmButton: false
        });

        setTimeout(() => {
          this.$router.push({
            name: "setPassword",
            query: { id: res.data.id }
          });
        }, 1500);

        return;
      }

      if (status === "pending") {
        Swal.fire({
          icon: "warning",
          title: "Still Pending",
          text: "Your registration is still under review.",
        });
        return;
      }

      Swal.fire({
        icon: "error",
        title: "Not Approved",
        text: "Your registration was rejected.",
      });

    } catch (error) {
      if (error.response?.status === 404) {
        Swal.fire({
          icon: "error",
          title: "Not Found",
          text: "No registration found for this email.",
        });
        return;
      }

      Swal.fire({
        icon: "error",
        title: "Error",
        text: "Something went wrong",
      });
    }
  }
  }
};
</script>