<template>
  <div class="page-wrapper d-flex">

    <Sidebar />
    <div class="body-wrapper w-100">

    <Header />

      <div class="container-fluid py-3">

        <div class="row">
          <div class="col-lg-4">
            <div class="card">
              <div class="card-body">
                <h4>{{ pendingRegistration }}</h4>
                <p>Pending Registration</p>
              </div>
            </div>
          </div>

          <div class="col-lg-4">
            <div class="card">
              <div class="card-body">
                <h4>₱ {{formatAmount(totalApprovedSales) }}</h4>
                <p>Total Sales</p>
              </div>
            </div>
          </div>

          <div class="col-lg-4">
            <div class="card">
              <div class="card-body">
                <h4>₱ {{ formatAmount (topSales) }}</h4>
                <p>Top Sales This Cycle</p>
              </div>
            </div>
          </div>
        </div>

        <div class="d-flex gap-3 align-items-start">

          <div class="col">

            <div class="card">
              <div class="card-body">
                <h4>Top Sales / Leaderboard</h4>
                <div style="max-height: 300px; overflow-y: auto;">
                  <table class="table">
                    <thead>
                      <tr>
                        <th>Reseller</th>
                        <th>Sales</th>
                        <th>Rank</th>
                      </tr>
                    </thead>
                  <tbody>
                    <tr v-if="loadingtable">
                        <td colspan="3" class="text-center py-3">
                          <div class="spinner-border" role="status"></div>
                        </td>
                      </tr>
                    <tr 
                      v-for="(l, index) in leaderboard.slice(0, 10)" 
                      :key="index"
                      :class="{
                        'table-warning fw-bold fs-5': index === 0,
                        'table-light fw-semibold': index === 1,
                        'table-secondary': index === 2
                      }"
                    >

                      <td>
                        <span v-if="index === 0">🥇</span>
                        <span v-else-if="index === 1">🥈</span>
                        <span v-else-if="index === 2">🥉</span>

                        {{ l.registration?.store_name || 'No Store' }}
                      </td>

                      <td>
                        <span>
                          ₱ {{formatAmount (l.total_sales) }}
                        </span>
                      </td>

                      <td>#{{ index + 1 }}</td>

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

export default {
  components: {
    Sidebar,
    Header
  },

  data() {
    return {
      pendingRegistration: 0,
      totalApprovedSales: 0,
      topSales: 0,

      approvals: [],
      points: [],
      leaderboard: [],

      selectedMonth: "March 2025",

      loadingtable: false,
    };
  },

    mounted() {
    this.getPendingRegistrations();
    this.getLeaderboards();
    this.getTotalSalesApproved();
  },

  methods: {
  formatAmount(value) {
    if (!value) return '0';
    return Number(value).toLocaleString();
  },
    async getTotalSalesApproved() {
    try {
      const token = localStorage.getItem("token");

      const res = await axios.get("/admin/getTotalSalesApproved", {
        headers: {
          Authorization: `Bearer ${token}`
        }
      });

      this.totalApprovedSales = res.data.total_sales;

    } catch (error) {
      console.error(error);
    }
  },
  async getPendingRegistrations() {
      try {
        const response = await axios.get('/getPendingRegistrationCount'); 

       this.pendingRegistration = response.data.count;

      } catch (error) {
        console.error(error);
      } 
    },
    async getLeaderboards() {
        try {
        const response = await axios.get('/getLeaderboard'); 

        this.leaderboard = response.data.data || [];

        } catch (error) {
        console.error(error);
        } finally {
        this.loadingtable = false;
      }
    },
  }
};
</script>