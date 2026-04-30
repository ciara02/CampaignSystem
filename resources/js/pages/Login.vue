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
              <label>Email</label>
              <input v-model="form.email" type="email" class="form-control">
            </div>

            <div class="mb-3">
              <label>Password</label>
              <input v-model="form.password" type="password" class="form-control">
            </div>

            <button class="btn btn-primary w-100 mb-3" type="button" @click="login">
              Sign In
            </button>

             <div class="d-flex justify-content-center mt-3">
              <a href="/confirmPasswordReset" class="text-primary ms-2 ">Forgot Password?</a>
            </div>

            <div class="d-flex align-items-center my-3">
              <hr class="flex-grow-1">
              <span class="mx-2">OR</span>
              <hr class="flex-grow-1">
            </div>

            <button @click="loginWithMicrosoft" type="button" class="btn btn-outline-info w-100 d-flex justify-content-center align-items-center gap-2">
              <img src="https://upload.wikimedia.org/wikipedia/commons/f/fa/Microsoft_Azure.svg"
                   style="width:20px;height:20px;" />
              Sign in with Azure AD
            </button>

            <div class="d-flex justify-content-center mt-3">
              <p class="mb-0 fw-bold">New to Aukey Campaign?</p>
              <a href="/" class="text-primary ms-2">Create account</a>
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
        email: "",
        password: ""
      }
    };
  },

  methods: {
  loginWithMicrosoft() {
    window.location.href = "http://localhost:8000/api/login/callback/azure";
  },
  async login() {
    if (!this.form.email || !this.form.password) {
      Swal.fire({
        icon: "warning",
        title: "Missing Fields",
        text: "Please enter email and password.",
      });
      return;
    }

    Swal.fire({
      title: "Signing in...",
      allowOutsideClick: false,
      didOpen: () => Swal.showLoading(),
    });

    try {
      const res = await axios.post("/login", {
        email: this.form.email,
        password: this.form.password
      });

      const data = res.data;

      localStorage.setItem("token", data.token);
      localStorage.setItem("user", JSON.stringify(data.user));

      axios.defaults.headers.common["Authorization"] =
        `Bearer ${data.token}`;

      Swal.close();

      const user = data.user;

      if (user.role === "admin") {
        Swal.fire({
          icon: "success",
          title: "Admin Login",
          text: `Welcome Admin ${user.name}`,
          timer: 1500,
          showConfirmButton: false,
        });

        this.$router.push("/admin");
        return;
      }

      // 🟡 REGULAR USER FLOW
      const reg = user.registration;

      if (reg?.approval_status === "pending") {
        return Swal.fire({
          icon: "warning",
          title: "Pending Approval",
          text: "Your account is still pending approval.",
        });
      }

      if (reg?.approval_status === "rejected") {
        return Swal.fire({
          icon: "error",
          title: "Rejected",
          text: "Your registration was rejected.",
        });
      }

      Swal.fire({
        icon: "success",
        title: "Login Success",
        text: `Welcome ${reg?.store_name || user.name}`,
        timer: 1500,
        showConfirmButton: false,
      });

      this.$router.push("/uploadSales");

    } catch (error) {
      Swal.close();

      if (error.response?.status === 401) {
        Swal.fire({
          icon: "error",
          title: "Login Failed",
          text: "Invalid email or password.",
        });
      } else if (error.response?.status === 403) {
        Swal.fire({
          icon: "warning",
          title: "Account Inactive",
          text: "Your account is not active.",
        });
      } else {
        console.error(error);
        Swal.fire("Error", "Something went wrong", "error");
      }
    }
  }
  }
};
</script>