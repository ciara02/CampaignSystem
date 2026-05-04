<template>
  <aside class="left-sidebar">

    <div>

      <div class="brand-logo d-flex align-items-center justify-content-between">

        <a href="/" class="text-nowrap logo-img">
          <img :src="logo" alt="logo" style="width:150px; margin-top: 20px;" />
        </a>

        <div
          class="close-btn d-xl-none d-block sidebartoggler cursor-pointer"
          @click="closeSidebar"
        >
          <i class="ti ti-x fs-6"></i>
        </div>

      </div>

      <nav class="sidebar-nav scroll-sidebar" data-simplebar>

        <ul id="sidebarnav">

          <li class="nav-small-cap">
            <iconify-icon icon="solar:menu-dots-linear" class="nav-small-cap-icon fs-4"></iconify-icon>
            <span class="hide-menu">Home</span>
          </li>

          <li class="sidebar-item">
            <router-link 
              to="/admin" class="sidebar-link"  active-class="active">
              <i class="ti ti-layout-dashboard"></i>
              <span class="hide-menu">Dashboard</span>
            </router-link>
          </li>

          <li class="sidebar-item">
          <router-link 
              to="/pendingRegistrations" class="sidebar-link" active-class="active">
                <i class="ti ti-clock"></i>
                <span class="hide-menu">Reseller Registration</span>
            </router-link>
          </li>

          <li class="sidebar-item">
          <router-link 
              to="/adminORVerification" class="sidebar-link" active-class="active">
                <i class="ti ti-receipt"></i>
                <span class="hide-menu">OR Verification</span>
            </router-link>
          </li>

          <li>
            <span class="sidebar-divider lg"></span>
          </li>

          <li class="nav-small-cap">
            <iconify-icon icon="solar:menu-dots-linear" class="nav-small-cap-icon fs-4"></iconify-icon>
            <span class="hide-menu">Apps</span>
          </li>

          <li class="sidebar-item">
            <a href="#" class="sidebar-link justify-content-between">
              <div class="d-flex align-items-center gap-3">
                <i class="ti ti-user-circle"></i>
                <span class="hide-menu">Account Setting</span>
              </div>
            </a>
          </li>

        </ul>

      </nav>

    </div>

  </aside>
</template>

<script>
export default {
  name: "Sidebar",

  data() {
    return {
       logo: "/assets/images/logos/Aukey.png",
    };
  },

  methods: {
    closeSidebar() {
      this.$emit("close-sidebar");
    }
  }
};
</script>