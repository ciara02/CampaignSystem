<template>
  <div class="page-wrapper d-flex">
     <Sidebar />
    <div class="body-wrapper w-100">

    <Header />
    <div class="container-fluid">

        <div class="row">
          <div class="col-lg-4">
            <div class="card">
              <div class="card-body">
                <h4>{{ standingToday }}</h4>
                <p>Standing as of {{ new Date().toLocaleDateString() }}</p>
              </div>
            </div>
          </div>


          <div class="col-lg-4">
            <div class="card">
              <div class="card-body">
                <h4>₱ {{ formatCurrency(submittedSales) }}</h4>
                <p>Submitted Sales</p>
              </div>
            </div>
          </div>

           <div class="col-lg-4">
            <div class="card">
              <div class="card-body">
                <h4>₱ {{ formatCurrency(approvedSales) }}</h4>
                <p>Approved Sale</p>
              </div>
            </div>
          </div>

        </div>
      <div class="row">
        <div class="col-lg-6">
          <div class="card">
            <div class="card-body">

              <h5 class="card-title fw-semibold mb-3">Upload Sales</h5>
              
              <div class="card">
                <div class="card-body">

                  <!-- Tabs -->
                  <ul class="nav nav-tabs mb-1">
                    <li class="nav-item">
                      <button
                        class="nav-link"
                        :class="{ active: activeTab === 'details' }"
                        @click="activeTab = 'details'"
                      >
                        Custom OR
                      </button>
                    </li>

                    <li class="nav-item">
                      <button
                        class="nav-link"
                        :class="{ active: activeTab === 'promo_upload' }"
                        @click="activeTab = 'promo_upload'"
                      >
                        Promo Date Upload
                      </button>
                    </li>
                  </ul>

                    <!-- TAB 1 -->
                    <div v-if="activeTab === 'details'">

                      <div class="mb-3">
                        <label class="form-label">SALES DATE</label>
                        <input type="date" class="form-control" v-model="form.salesDate">

                        <small class="text-danger" v-if="errors.salesDate">
                          {{ errors.salesDate }}
                        </small>
                      </div>

                       <div class="mb-3">
                        <label class="form-label">REFERENCE NUMBER</label>
                        <input type="text" class="form-control" v-model="form.refNumber">
                        <small class="text-danger" v-if="errors.refNumber">
                            {{ errors.refNumber }}
                          </small>
                      </div>

                      <div class="mb-3">
                        <label class="form-label">SALES AMOUNT</label>

                        <div class="input-group">
                          <span class="input-group-text">₱</span>
                          <input type="number" class="form-control" v-model="form.salesAmount">
                        </div>
                         <small class="text-danger" v-if="errors.salesAmount">
                            {{ errors.salesAmount }}
                          </small>
                      </div>

                      <div class="mb-3">
                        <label class="form-label">ATTACHMENT</label>
                        <input type="file" class="form-control" ref="uploadInput" @change="onFileChange">
                        <small class="text-danger" v-if="errors.attachment">
                          {{ errors.attachment }}
                        </small>
                        <small class="text-muted fst-italic ms-2">Note: Drop receipt or promo file here</small>
                      </div>

                      <!-- BUTTONS -->
                      <div class="text-center mt-3">
                        <button
                          type="button"
                          class="btn btn-outline-primary"
                          @click="submitForm('submitted')"
                        >
                          Submit Sales
                        </button>

                        <button
                          type="button"
                          class="btn ms-4 btn-outline-warning"
                          @click="submitForm('draft')"
                        >
                          Save Draft
                        </button>

                      </div>
                    </div>

                    <!-- TAB 2 -->
                    <div v-if="activeTab === 'promo_upload'">

                      <div
                        class="border p-4 text-center"
                        style="min-height: 200px; cursor: pointer;"
                        @click="$refs.uploadInput.click()"
                        @dragover.prevent
                        @drop.prevent="handleUploadDrop"
                      >

                        <input
                          type="file"
                          class="d-none"
                          ref="uploadInput"
                          accept="image/*"
                          @change="handleUploadChange"
                        />

                        <!-- Preview -->
                        <div v-if="uploadPreview">
                          <img
                            v-if="isImage(uploadFile)"
                            :src="uploadPreview"
                            class="img-fluid"
                            style="max-height: 200px;"
                          />

                          <iframe
                            v-else
                            :src="uploadPreview"
                            width="100%"
                            height="200px"
                          ></iframe>
                        </div>

                        <!-- Placeholder -->
                        <div v-else>
                          <p class="text-muted">
                            Drag & drop receipt here or click to upload
                          </p>
                        </div>

                      </div>
                        <div class="text-center mt-3">
                            <button
                              type="button"
                              class="btn btn-outline-success"
                              @click="submitPromo()"
                            >
                              Upload Promo
                            </button>
                          </div>
                    </div>

                </div>
              </div>

            </div>
          </div>

        </div>
        <div class="col-lg-6">
            <div class="card mb-3">
              <div class="card-body">
                <h4>Recent Uploads</h4>
                <div class="table-wrapper">
                  <table class="table">
                    <thead>
                      <tr>
                        <th>Reference</th>
                        <th>Amount</th>
                        <th>Status</th>
                      </tr>
                    </thead>

                    <tbody>
                      <tr
                          v-for="item in sales"
                          :key="item.id"
                          @click="selectRow(item); item.submission_status === 'draft' && editSale(item)"
                          :class="{
                            'draft-row': item.submission_status === 'draft',
                            'selected-row': selectedRow == item.id
                          }"
                        >
                        <td>
                          {{ item.or_number }}
                        </td>
                        <td>₱ {{ formatCurrency(item.sales_amount) }}</td>
                        <td>
                          <span class="badge status-badge" :class="getFinalClass(item)">
                            {{ getFinalStatus(item) }}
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
  </div>
  </div>
</template>

<script>
import axios from "axios";
import Sidebar from "./ResellerSideBar.vue";
import Header from "../Header.vue";
import Swal from "sweetalert2";


export default {
  name: "FormPage",
  components: {
    Sidebar,
    Header
  },
  data() {
    return {
      standingToday: '-',
      submittedSales: 0,
      approvedSales: 0,
      sales: [],
      activeTab: "details",
      form: {
        salesDate: "",
        refNumber:"",
        salesAmount: "",
        attachment: null,
        
      },
       errors: {},
       uploadPreview: null,
        uploadFile: null,
        selectedRow: null,

    };
  },
  mounted() {
   const token = localStorage.getItem("token");
    if (token) {
      this.fetchSales();
      this.fetchSalesSummary();
      this.fetchMyRank();
    }
  },

 methods: {
      formatStatus(status) {
      if (!status) return '-';
      return status.charAt(0).toUpperCase() + status.slice(1);
      },
    async fetchMyRank() {
    const res = await axios.get('/sales/my-rank');

    const rank = res.data.rank;

    if (!rank) {
      this.standingToday = 'No ranking yet';
    } else if (rank === 1) {
      this.standingToday = '🥇 Top 1';
    } else if (rank === 2) {
      this.standingToday = '🥈 Top 2';
    } else if (rank === 3) {
      this.standingToday = '🥉 Top 3';
    } else {
      this.standingToday = `Top ${rank}`;
    }
  },
    async fetchSalesSummary() {
    const res = await axios.get("/sales/summary");
    this.submittedSales = res.data.submitted_sales;
    this.approvedSales = res.data.approved_sales;
  },
  selectRow(item) {
    if (item.submission_status !== 'draft') return;

    if (this.selectedRow === item.id) {
      this.selectedRow = null; 
      return;
    }

    this.selectedRow = item.id;
    this.editSale(item);
  },
    getFinalStatus(item) {
    if (item.submission_status === 'draft') return 'Draft';
    if (item.approval_status === 'approved') return 'Approved';
    if (item.approval_status === 'rejected') return 'Rejected';
    return 'Submitted';
  },

  getFinalClass(item) {
    if (item.submission_status === 'draft') return 'bg-warning';
    if (item.approval_status === 'approved') return 'bg-success';
    if (item.approval_status === 'rejected') return 'bg-danger';
    return 'bg-secondary';
  },
   async fetchSales() {
      const res = await axios.get("/sales");
      this.sales = res.data;
    },

    onFileChange(event) {
      const file = event.target.files?.[0] || null;
      this.form.attachment = file;
    },
      formatCurrency(value) {
    if (!value) return "0";

    return new Intl.NumberFormat("en-US", {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2,
    }).format(value);
  },

    editSale(item) {
    this.form = {
      id: item.id,
      orNumber: item.or_number,
      salesDate: item.sales_date,
      orNumber: item.or_number,          
      refNumber: item.reference_no,  
      salesAmount: item.sales_amount,
      attachment: null,                  
    };
    },

    validateForm() {
    this.errors = {};

    if (!this.form.salesDate) {
      this.errors.salesDate = "Sales date is required.";
    }

    if (!this.form.salesAmount || this.form.salesAmount <= 0) {
      this.errors.salesAmount = "Sales amount must be greater than 0.";
    }

    if (!this.form.refNumber) {
      this.errors.refNumber = "Reference number is required.";
    }

    if (!this.form.attachment) {
      this.errors.attachment = "Please attach a file.";
    }

    return Object.keys(this.errors).length === 0;
  },

    handleUploadChange(event) {
      const file = event.target.files[0];

      this.setUploadFile(file);
    },

    handleUploadDrop(event) {
      const file = event.dataTransfer.files[0];
      this.setUploadFile(file);
    },

    setUploadFile(file) {
      if (!file) return;

      this.uploadFile = file;
      this.uploadPreview = URL.createObjectURL(file);
    },

    isImage(file) {
      return file && file.type.startsWith('image/');
    },

    removeUpload() {
      this.uploadFile = null;
      this.uploadPreview = null;
      this.$refs.uploadInput.value = null;
    },

    async submitForm(status = "submitted") {
      if (!this.validateForm()) return;

      const result = await Swal.fire({
        title: "Are you sure?",
        text: status === "submitted"
          ? "You are about to submit this sales record."
          : "You are about to save this as draft.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: status === "submitted" ? "Yes, submit it" : "Yes, save draft",
        cancelButtonText: "Cancel"
      });

      // ❌ user cancelled
      if (!result.isConfirmed) return;

      const token = localStorage.getItem("token");

      const formData = new FormData();
      formData.append("sales_date", this.form.salesDate);
      formData.append("reference_number", this.form.refNumber);
      formData.append("sales_amount", this.form.salesAmount);
      formData.append("submission_status", status);

      if (this.form.attachment) {
        formData.append("attachment", this.form.attachment);
      }

      Swal.fire({
        title: "Saving...",
        allowOutsideClick: false,
        didOpen: () => Swal.showLoading(),
      });

      let url = "/save-sales";

      if (this.form.id) {
        url = `/sales/${this.form.id}`;
      }

      try {
        const res = await axios.post(url, formData, {
          headers: {
            Authorization: `Bearer ${token}`,
            "Content-Type": "multipart/form-data"
          }
        });

        await Swal.fire({
          icon: "success",
          title: "Success!",
          text: "Sales saved successfully!",
          timer: 2000,
          showConfirmButton: false,
        });

        this.fetchSales();

        this.selectedRow = null;

        this.form = {
          id: null,
          salesDate: "",
          refNumber: "",
          salesAmount: "",
          attachment: null,
        };

        if (this.$refs.uploadInput) {
          this.$refs.uploadInput.value = null;
        }

      } catch (error) {
        console.error(error);

        Swal.fire({
          icon: "error",
          title: "Oops...",
          text: error.response?.data?.message || "Failed to save sales!",
        });
      }
    },
     async submitPromo() {
    if (!this.uploadFile) {
      Swal.fire("Error", "Please upload a promo file", "error");
      return;
    }

    const formData = new FormData();
    formData.append("promo_attachment", this.uploadFile);

    try {
      await axios.post("/sales/upload-promo", formData);

      Swal.fire("Success", "Promo uploaded!", "success");

      this.uploadFile = null;
      this.uploadPreview = null;
    } catch (error) {
      console.error(error);
    }
  },
 },
};
</script>