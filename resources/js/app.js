import { createApp } from 'vue'
import App from './pages/App.vue'
import router from './router'
import axios from './axios'
import './bootstrap'

const app = createApp(App)

app.config.globalProperties.$axios = axios

app.use(router).mount('#app')