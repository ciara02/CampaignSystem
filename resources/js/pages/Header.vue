<template>
  <header class="app-header">
    <nav class="navbar navbar-expand-lg navbar-dark">

      <!-- LEFT SIDE -->
      <ul class="navbar-nav">

        <!-- Sidebar toggle -->
        <li class="nav-item d-block d-xl-none">
          <a
            class="nav-link sidebartoggler"
            href="#"
            @click.prevent="toggleSidebar"
          >
            <i class="ti ti-menu-2"></i>
          </a>
        </li>

        <!-- Notifications -->
        <li class="nav-item dropdown">
          <a
            class="nav-link"
            href="#"
            id="drop1"
            data-bs-toggle="dropdown"
            aria-expanded="false"
          >
            <i class="ti ti-bell"></i>
            <div class="notification bg-primary rounded-circle"></div>
          </a>

          <div class="dropdown-menu dropdown-menu-animate-up" aria-labelledby="drop1">
            <div class="message-body">
              <a href="#" class="dropdown-item">Item 1</a>
              <a href="#" class="dropdown-item">Item 2</a>
            </div>
          </div>
        </li>

      </ul>

      <!-- RIGHT SIDE -->
      <div class="navbar-collapse justify-content-end px-0">
        <ul class="navbar-nav flex-row ms-auto align-items-center">

          <!-- Profile -->
          <li class="nav-item dropdown">
            <a
              class="nav-link"
              href="#"
              id="drop2"
              data-bs-toggle="dropdown"
              aria-expanded="false"
            >
              <div class="avatar-circle" :style="{ backgroundColor: avatarColor }">
                <span class="avatar-text">{{ avatarLetter }}</span>
                <span v-if="user?.role === 'admin'" class="badge-dot"></span>
              </div>
            </a>

            <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
              <div class="message-body px-3 py-2">

                 <div class="d-flex align-items-center gap-2 py-2">
                    <i class="ti ti-user fs-6"></i>
                    <p class="mb-0 fs-3">
                      {{ user?.name || 'Guest' }}
                    </p>
                  </div>

                  <div class="d-flex align-items-center gap-2 py-2">
                    <i class="ti ti-mail fs-6"></i>
                    <p class="mb-0 fs-3">
                      {{ user?.email || 'No Email' }}
                    </p>
                  </div>

                  <div
                      v-if="user?.role === 'reseller'"
                      class="d-flex align-items-center gap-2 py-2"
                    >
                      <i class="ti ti-tag fs-6"></i>
                      <p class="mb-0 fs-3">{{ user?.registration?.store_name || 'No Store' }}</p>
                    </div>

                  <div class="d-flex align-items-center gap-2 py-2">
                    <i :class="roleIcon"></i>
                      <p class="mb-0 fs-3">
                        {{ user?.role?.charAt(0).toUpperCase() + user?.role?.slice(1) || 'User' }}
                      </p>
                  </div>

                <a href="#" @click.prevent="logout"
                  class="btn btn-outline-primary mx-3 mt-2 d-block">
                  Logout
                </a>

              </div>
            </div>
          </li>

        </ul>
      </div>

    </nav>
  </header>
</template>

<script>
export default {
  name: "Header",

  data() {
    return {
      profileImage: "/assets/images/profile/user-1.jpg",
      user: null
    };
  },

  mounted() {
  this.user = JSON.parse(localStorage.getItem("user") || "{}");
},
  computed: {
    avatarLetter() {
    if (!this.user?.name) return '?';

    const names = this.user.name.trim().split(' ');

    if (names.length === 1) return names[0][0].toUpperCase();

    return (names[0][0] + names[names.length - 1][0]).toUpperCase();
  },
 avatarColor() {
    if (!this.user?.role) return '#6c757d';

    return this.user.role === 'admin'
      ? '#dc3545'
      : '#0d6efd';
  },
    roleIcon() {
      const icons = {
        admin: 'ti ti-shield-lock fs-6',
        reseller: 'ti ti-building-store fs-6',
        user: 'ti ti-user fs-6'
      };

      return icons[this.user?.role] || 'ti ti-user fs-6';
    }
  },

  methods: {
    toggleSidebar() {
      this.$emit("toggle-sidebar");
    },

    async logout() {
      try {
        await axios.post("/logout");
      } catch (e) {
        // ignore errors
      }

      localStorage.removeItem("token");
      localStorage.removeItem("store");

      delete axios.defaults.headers.common["Authorization"];

      this.$router.push("/login");
    }
  }
};
</script>