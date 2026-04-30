<template>
  <div class="page-wrapper d-flex">

    <Sidebar />
    <div class="body-wrapper w-100">

    <Header />

      <div class="container-fluid py-3">

        <div class="d-flex gap-3 align-items-start">

          <div class="flex-grow-1">

            <div class="card mb-3">
              <div class="card-body">
                <h4>Reseller Registrations</h4>

                    <!-- Tabs -->
                    <ul class="nav nav-tabs mb-3 mt-3">
                      <li class="nav-item">
                        <button
                          class="nav-link"
                          :class="{ active: activeTab === 'pending' }"
                          @click="activeTab = 'pending'"
                        >
                          Pending Registrations
                        </button>
                      </li>

                      <li class="nav-item">
                        <button
                          class="nav-link"
                          :class="{ active: activeTab === 'approved' }"
                          @click="activeTab = 'approved'"
                        >
                          Approved Registrations
                        </button>
                      </li>

                      <li class="nav-item">
                        <button
                          class="nav-link"
                          :class="{ active: activeTab === 'rejected' }"
                          @click="activeTab = 'rejected'"
                        >
                          Rejected Registrations
                        </button>
                      </li>
                    </ul>
                     <div v-if="activeTab === 'pending'">
                    <table class="table">
                      <thead>
                          <tr>
                          <th>Store</th>
                          <th>Registered Date</th>
                          <th>Location</th>
                          <th>Contact Name</th>
                          <th>Contact Email</th>
                          <th>Action</th>
                          </tr>
                      </thead>

                      <tbody>
                          <tr v-if="loadingStores">
                              <td colspan="6" class="text-center py-3">
                              <div class="spinner-border" role="status"></div>
                              </td>
                          </tr>

                          <tr v-else-if="storeRegistration.length === 0">
                              <td colspan="6" class="text-center py-3">
                              No pending registrations found
                              </td>
                          </tr>

                          <tr v-for="item in storeRegistration" :key="item.id">
                          <td>{{ item.store_name }}</td>
                          <td>{{ new Date(item.created_at).toLocaleDateString() }}</td>
                          <td>{{ item.mall }}</td>
                          <td>{{ item.contact_name }}</td>
                          <td>{{ item.email }}</td>
                          <td>
                              <div class="d-flex gap-2">

                              <button
                                  class="btn btn-success btn-sm"
                                  @click="approveStore(item.id)"
                              >
                                <i class="ti ti-check"></i>
                              </button>

                              <button
                                  class="btn btn-danger btn-sm"
                                  @click="disapproveStore(item.id)"
                              >
                                <i class="ti ti-x"></i>
                              </button>

                              </div>
                          </td>
                          </tr>
                      </tbody>
                      </table>
                  </div>
                  <div v-if="activeTab === 'approved'">
                    <table class="table">
                      <thead>
                          <tr>
                          <th>Store</th>
                          <th>Registered Date</th>
                          <th>Location</th>
                          <th>Contact Name</th>
                          <th>Contact Email</th>
                          <th>Approved Date</th>
                          <th>Status</th>
                          <th>Approved By</th>
                          </tr>
                      </thead>

                      <tbody>
                          <tr v-if="loadingStores">
                              <td colspan="6" class="text-center py-3">
                              <div class="spinner-border" role="status"></div>
                              </td>
                          </tr>

                          <tr v-else-if="approvedRegistrations.length === 0">
                              <td colspan="6" class="text-center py-3">
                              No approved registrations found
                              </td>
                          </tr>
                          
                          <tr v-for="item in approvedRegistrations" :key="item.id">
                          <td>{{ item.store_name }}</td>
                          <td>{{ new Date(item.created_at).toLocaleDateString() }}</td>
                          <td>{{ item.mall }}</td>
                          <td>{{ item.contact_name }}</td>
                          <td>{{ item.email }}</td>
                          <td>{{ new Date(item.approved_at).toLocaleDateString() }}</td>
                          <td>
                              <span :class="['badge', getBadgeClass(item.approval_status)]">
                                  {{ capitalize(item.approval_status) }}
                              </span>
                          </td>
                          <td>{{ item.approved_by }}</td>

                          </tr>
                      </tbody>
                      </table>
                  </div>
                  <div v-if="activeTab === 'rejected'">
                    <table class="table">
                      <thead>
                          <tr>
                          <th>Store</th>
                          <th>Registered Date</th>
                          <th>Location</th>
                          <th>Contact Name</th>
                          <th>Contact Email</th>
                          <th>Rejected Date</th>
                          <th>Status</th>
                          <th>Rejected By</th>
                          </tr>
                      </thead>

                      <tbody>
                          <tr v-if="loadingStores">
                              <td colspan="6" class="text-center py-3">
                              <div class="spinner-border" role="status"></div>
                              </td>
                          </tr>

                          <tr v-else-if="rejectedRegistrations.length === 0">
                              <td colspan="6" class="text-center py-3">
                              No rejected registrations found
                              </td>
                          </tr>
                          
                          <tr v-for="item in rejectedRegistrations" :key="item.id">
                          <td>{{ item.store_name }}</td>
                          <td>{{ new Date(item.created_at).toLocaleDateString() }}</td>
                          <td>{{ item.mall }}</td>
                          <td>{{ item.contact_name }}</td>
                          <td>{{ item.email }}</td>
                          <td>{{ new Date(item.approved_at).toLocaleDateString() }}</td>
                          <td>
                              <span :class="['badge', getBadgeClass(item.approval_status)]">
                                  {{ capitalize(item.approval_status) }}
                              </span>
                          </td>
                          <td>{{ item.approved_by }}</td>

                          </tr>
                      </tbody>
                      </table>
                  </div>
                  
                   
                
                 
              </div>
            </div>
          </div>

        </div>

      </div>
    </div>
  </div>
</template>

<script>
import axios from "axios";
import Sidebar from "./AdminSideBar.vue";
import Header from "../Header.vue";
import Swal from 'sweetalert2'

export default {
  components: {
    Sidebar,
    Header
  },

  data() {
  return {
    storeRegistration: [],
    approvedRegistrations: [],
    rejectedRegistrations: [],
    loadingStores: false,
    activeTab: "pending",
  }
},

 mounted() {
    this.getStores();
    this.getApprovedRegistrations();
    this.getrejectedRegistrations();
  },

  methods: {
      getBadgeClass(status) {
        const colors = {
          approved: 'bg-success',
          rejected: 'bg-danger',
          pending: 'bg-warning'
        };
        return colors[status.toLowerCase()] || 'bg-secondary';
      },
      capitalize(text) {
        return text.charAt(0).toUpperCase() + text.slice(1);
      },
    async getApprovedRegistrations() {
          this.loadingStores = true;

          try {
          const response = await axios.get('/getApprovedRegistrations'); 

        this.approvedRegistrations = response.data.data || [];
          console.log(this.approvedRegistrations);

          } catch (error) {
          console.error(error);
          this.approvedRegistrations = [];
          } finally {
              this.loadingStores = false;
          }
      },
      async getrejectedRegistrations() {
          this.loadingStores = true;

          try {
          const response = await axios.get('/getrejectedRegistrations'); 

        this.rejectedRegistrations = response.data.data || [];
          console.log(this.rejectedRegistrations);

          } catch (error) {
          console.error(error);
          this.rejectedRegistrations = [];
          } finally {
              this.loadingStores = false;
          }
      },
     async getStores() {
        this.loadingStores = true;

        try {
        const response = await axios.get('/getPendingRegistrations'); 

       this.storeRegistration = response.data.data || [];
        console.log(this.storeRegistration);

        } catch (error) {
        console.error(error);
        this.storeRegistration = [];
        } finally {
            this.loadingStores = false;
        }
    },
    
      async approveStore(id) {
    try {

      const result = await Swal.fire({
        title: 'Approve this store?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, approve',
      });

      if (!result.isConfirmed) return;

      await axios.post(`/approveRegistration/${id}`);

      Swal.fire({
        icon: 'success',
        title: 'Approved!',
        timer: 1500,
        showConfirmButton: false
      });

      this.getStores();
      this.getApprovedRegistrations();
      this.getrejectedRegistrations();

    } catch (error) {
      console.error(error);
    }
  },

    async rejectStore(id) {
        try {

        const result = await Swal.fire({
            title: 'Reject this store?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, reject',
        });

        if (!result.isConfirmed) return;

        await axios.post(`/rejectRegistration/${id}`);

        Swal.fire({
            icon: 'success',
            title: 'Rejected!',
            timer: 1500,
            showConfirmButton: false
        });

        this.getStores();
        this.getApprovedRegistrations();
        this.getrejectedRegistrations();

        } catch (error) {
        console.error(error);
        }
    }
    }
};
</script>