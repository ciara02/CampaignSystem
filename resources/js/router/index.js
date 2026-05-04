import { createRouter, createWebHistory } from 'vue-router'

import Login from '../pages/Login.vue'
import Registration from '../pages/Registration.vue'
import SetPassword from '../pages/SetPassword.vue'
import ResetPassword from '../pages/ResetPassword.vue'
import ConfirPasswordReset from '../pages/ConfirmPasswordReset.vue'
import AdminDashboard from '../pages/AdminPage/AdminDashboard.vue'
import UploadSales from '../pages/ResellerPage/UploadSales.vue'
import PendingRegistrations from '../pages/AdminPage/ResellerRegistrations.vue'
import AdminORVerification from '../pages/AdminPage/AdminORVerification.vue'

const routes = [
  {
    path: '/login',
    name: 'login',
    component: Login,
    meta: { title: 'Login' }
  },
  {
    path: '/',
    name: 'registration',
    component: Registration,
    meta: { title: 'Registration' }
  },
  {
    path: '/setPassword',
    name: 'setPassword',
    component: SetPassword,
    meta: { title: 'Set Password' }
  },
  {
    path: '/confirmPasswordReset',
    name: 'confirmPasswordReset',
    component: ConfirPasswordReset,
    meta: { title: 'Confirm Password Reset' }
  },
   {
    path: '/resetPassword',
    name: 'resetPassword',
    component: ResetPassword,
    meta: { title: 'Reset Password' }
  },
  {
    path: '/admin',
    name: 'admin',
    component: AdminDashboard,
    meta: { title: 'Admin Dashboard' }
  },
  {
    path: '/uploadSales',
    name: 'uploadSales',
    component: UploadSales,
    meta: { title: 'Upload Sales' }
  },
  {
    path: '/pendingRegistrations',
    name: 'pendingRegistrations',
    component: PendingRegistrations,
    meta: { title: 'Pending Registrations' }
  },
  {
    path: '/adminORVerification',
    name: 'adminORVerification',
    component: AdminORVerification,
    meta: { title: 'Admin OR Verification' }
  }
  
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

router.beforeEach((to, from, next) => {
  const token = localStorage.getItem("token");
  const user = JSON.parse(localStorage.getItem("user") || "{}");

  const publicPages = ['/login', '/', '/setPassword', '/resetPassword', '/confirmPasswordReset'];
  const authRequired = !publicPages.includes(to.path);

  if (authRequired && !token) {
    return next('/login');
  }

  if (to.path.startsWith('/admin') && user.role !== 'admin') {
    return next('/uploadSales');
  }

  if (to.path.startsWith('/reseller') && user.role !== 'reseller') {
    return next('/admin');
  }

  document.title = to.meta.title
    ? `${to.meta.title} | Aukey Campaign`
    : 'Aukey Campaign'

  next()
});

export default router