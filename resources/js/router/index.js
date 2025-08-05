import { createRouter, createWebHistory } from 'vue-router'
import Index from '../pages/Index.vue'
import Login from '../pages/Login.vue'
import Register from '../pages/Register.vue'
// import RegisterWizard from '../pages/RegisterWizard.vue'
// import HelloWorld from '../pages/HelloWorld.vue'
// Add more pages here as needed

const routes = [
  { path: '/', name: 'home', component: Index },
  { path: '/login', name: 'login', component: Login },
  { path: '/register', name: 'register', component: Register },

]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

export default router
