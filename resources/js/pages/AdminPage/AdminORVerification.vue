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
                <h4>Submission List</h4>
                  <div style="max-height: 400px; overflow-y: auto;">
                      <table class="table">
                        <thead>
                            <tr>
                            <th>Date Upload</th>
                            <th>Uploader's Name</th>
                            <th>Location / Store Name</th>
                            <th>Amount</th>
                            <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr v-if="loadingStores">
                                <td colspan="6" class="text-center py-3">
                                <div class="spinner-border" role="status"></div>
                                </td>
                            </tr>

                            <tr v-else-if="submissionList.length === 0">
                                <td colspan="6" class="text-center py-3">
                                No pending registrations found
                                </td>
                            </tr>

                            <tr v-for="item in submissionList" :key="item.id"
                            @click="item.approval_status === 'pending' && selectSubmission(item)"
                            :style="{
                              cursor: item.approval_status !== 'pending' ? 'not-allowed' : 'pointer'
                            }"
                            :class="{
                              'selected-row': selectedId === item.id,
                              'draft-row': item.approval_status === 'pending',
                            }">
                            <td>{{ new Date(item.created_at).toLocaleDateString() }}</td>
                            <td>{{ item.registration?.contact_name }}</td>
                            <td>
                            {{ item.registration?.mall || '-' }}/
                            {{ item.registration?.store_name || '-' }}
                            </td>
                           
                            <td>₱ {{ formatAmount(item.sales_amount) }}</td>
                           <td>
                            <span class="badge status-badge" :class="approvalClass(item.approval_status)">
                              {{ formatStatus(item.approval_status) }}
                            </span>

                            <small v-if="item.submission_status === 'verified'" class="text-muted d-block">
                              {{ formatStatus(item.submission_status) }} 
                            </small>
                          </td>
                            </tr>
                        </tbody>
                    </table>
                  </div>
                

              </div>
            </div>
          </div>

        </div>

      </div>
      <div class="container-fluid py-3">

        <div class="d-flex gap-3 align-items-start">

          <!-- LEFT SIDE -->
          <div class="flex-grow-1">

            <!-- OR REVIEW -->
            <div class="card">
              <div class="card-body">

                <div class="d-flex justify-content-between">
                  <h4>OR Upload Review</h4>
                </div>

                <table class="table mt-3">
                  <thead>
                    <tr>
                      <th>Field</th>
                      <th>Submitted</th>
                      <!-- <th>Check</th> -->
                    </tr>
                  </thead>

                  <tbody>
                    <!-- STORE -->
                    <tr>
                      <td>Store Name</td>
                      <td>{{ sales?.registration?.store_name || '-' }}</td>
                      <!-- <td>
                        <span :class="statusClass(checkStatus?.store)">
                          {{ checkStatus?.store || '-' }}
                        </span>
                      </td> -->
                    </tr>

                    <!-- OR NUMBER -->
                    <tr>
                      <td>OR Number</td>
                      <td>{{ sales?.or_number || '-' }}</td>
                      <!-- <td>
                        <span :class="statusClass(checkStatus?.or_number)">
                          {{ checkStatus?.or_number || '-' }}
                        </span>
                      </td> -->
                    </tr>

                    <!-- SALES DATE -->
                    <tr>
                      <td>Sales Date</td>
                      <td>{{ sales?.sales_date || '-' }}</td>
                      <!-- <td>
                        <span :class="statusClass(checkStatus?.sales_date)">
                          {{ checkStatus?.sales_date || '-' }}
                        </span>
                      </td> -->
                    </tr>

                    <!-- AMOUNT -->
                    <tr>
                      <td>Amount</td>
                      <td>₱ {{ formatAmount(sales?.sales_amount || 0) }}</td>
                      <!-- <td>
                        <span :class="statusClass(checkStatus?.amount)">
                          {{ checkStatus?.amount || '-' }}
                        </span>
                      </td> -->
                    </tr>

                  </tbody>
                </table>

              </div>
            </div>



          </div>

          <!-- RIGHT SIDE -->
          <div style="width: 500px;">

            <!-- PREVIEW -->
            <div class="card">
              <div class="card-body">

                <h4>Receipt Preview Area</h4>

                <div class="border rounded p-3 mt-3"
                    style="height: 300px; display:flex; flex-direction:column; align-items:center; justify-content:center;">

                  <div v-if="!previewUrl" class="text-muted">
                    Select data in the table to preview receipt
                  </div>

                  <img
                    v-else
                    :src="previewUrl"
                    class="preview-image"
                    style="max-height: 220px; object-fit: contain; cursor: pointer;"
                    @click="downloadImage"
                  />

                  <!-- CENTERED BUTTON -->
                  <button
                    v-if="previewUrl"
                    class="btn btn-sm btn-primary mt-3"
                    @click="downloadImage"
                  >
                    Download Receipt
                  </button>

                </div>

              </div>
            </div>
          </div>
          

        </div>
        <div class="card">
          <div class="card-body">

            <div class="d-flex justify-content-center gap-3 flex-wrap">

              <button class="btn btn-success" @click="approveOR">
                Approve OR
              </button>

              <button class="btn btn-primary" @click="verifyOR">
                Verify OR
              </button>

              <button class="btn btn-secondary" @click="rejectOR">
                Reject OR
              </button>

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
import Swal from "sweetalert2";

export default {
  components: {
    Sidebar,
    Header
  },
  data() {
    return {
      submissionList: [],
      loadingtable: false,
      loadingStores: false, // ✅ ADD THIS

      selectedId: null,
      sales: null,
      selectedSubmission: null, // ✅ ADD THIS (IMPORTANT)

      checkStatus: {},
      previewUrl: null,
      previewFile: null,

      form: {
        attachment: null
      },

      storedReceipts: []
    };
  },

  mounted() {
    this.selectedId = localStorage.getItem('selected_submission');
    this.fetchSubmissions();
  },

  methods: {
    approvalClass(status) {
      if (!status) return 'bg-secondary';

      switch (status) {
        case 'approved':
          return 'bg-success';
        case 'verified':
          return 'bg-primary';
        case 'reject':
        case 'rejected':
          return 'bg-danger';
        case 'pending':
          return 'bg-warning';
        default:
          return 'bg-secondary';
      }
    },
     statusClass(status) {
      if (!status) return '';

      return {
        'badge bg-success': status === 'Match',
        'badge bg-danger': status === 'Mismatch',
        'badge bg-warning': status === 'Pending'
      };
    },

    formatStatus(status) {
    if (!status) return '-';

    if (status === 'submitted') return 'Pending';

    return status.charAt(0).toUpperCase() + status.slice(1);
    },
    formatAmount(value) {
    if (!value) return '0';
    return Number(value).toLocaleString();
  },

  async fetchSubmissions() {
    this.loadingtable = true;

    try {
      const res = await axios.get("/admin/getSalesSubmitted");
      this.submissionList = res.data;
    } catch (error) {
      console.error(error);
    } finally {
      this.loadingtable = false;
    }
  },
      selectSubmission(item) {
      this.selectedId = item.id;
      this.sales = item;

      this.previewUrl = item.attachment
        ? `/storage/${item.attachment}`
        : null;

      this.checkStatus = {
        store: 'Checking...',
        or_number: 'Checking...',
        sales_date: 'Checking...',
        amount: 'Checking...',
        attachment: 'Checking...'
      };

      this.fetchSubmissionDetails(item.id);
    },

      async fetchSubmissionDetails(id) {
        try {
          this.loadingtable = true;

          const res = await axios.get(`/admin/getSalesSubmitted/${id}`);

          this.checkStatus = {
            ...this.checkStatus,
            ...res.data.checks
          };

          // only override if valid
          if (res.data.preview) {
            this.previewUrl = res.data.preview;
          }

        } catch (err) {
          console.error(err);
        } finally {
          this.loadingtable = false;
        }
      },

    async approveOR() {
      const result = await Swal.fire({
        title: "Approve OR?",
        text: "This will mark the OR as approved",
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Yes, approve",
      });

      if (!result.isConfirmed) return;

      try {
        await axios.post(`/admin/${this.sales.id}/approve`);

        this.sales.approval_status = "approved";

        Swal.fire("Approved!", "OR has been approved", "success");

      } catch (err) {
        Swal.fire("Error", "Failed to approve OR", "error");
      }
    },

    async rejectOR() {
      const result = await Swal.fire({
        title: "Reject OR?",
        text: "This action cannot be undone",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes, reject",
      });

      if (!result.isConfirmed) return;

      try {
        await axios.post(`/admin/${this.sales.id}/reject`);

        this.sales.approval_status = "rejected";

        Swal.fire("Rejected", "OR has been rejected", "error");

      } catch (err) {
        Swal.fire("Error", "Failed to reject OR", "error");
      }
    },

    async verifyOR() {
      const originalAmount = Number(this.sales.sales_amount);

      const { value: amount } = await Swal.fire({
        title: "Verify OR",
        text: "Adjust sales amount if needed",
        input: "number",
        inputLabel: "Sales Amount",
        inputValue: originalAmount,
        showCancelButton: true,
        confirmButtonText: "Verify",
        inputValidator: (value) => {
          if (!value || value <= 0) {
            return "Please enter a valid amount";
          }
        }
      });

      if (!amount) return;

      if (Number(amount) === originalAmount) {
        Swal.fire("No Changes", "Amount is already the same", "info");
        return;
      }

      try {
        await axios.post(`/admin/${this.sales.id}/verify`, {
          sales_amount: amount
        });

        this.sales.sales_amount = amount;
        this.sales.submission_status = "verified";

        Swal.fire("Verified!", "Sales amount updated", "success");

        // 🔥 IMPORTANT: refresh list so table updates
        this.fetchSubmissions();

      } catch (err) {
        console.error(err);
        Swal.fire("Error", "Failed to verify OR", "error");
      }
    }
  }
};
</script>