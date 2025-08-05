<template>
  <div class="min-h-screen grid place-items-center">
    <div class="container max-w-5xl">
      <div class="grid md:grid-cols-2 gap-8">
        <div class="card">
          <h1 class="text-2xl font-semibold mb-6">Welcome</h1>
          <p class="text-gray-600 mb-8">Login or create your account to continue.</p>
          <div class="flex gap-2 mb-6">
            <button
              class="px-4 py-2 rounded-xl border"
              :class="activeTab==='login' ? 'bg-gray-900 text-white border-gray-900' : 'bg-white text-gray-700 border-gray-300'"
              @click="goTo('login')"
            >Login</button>
            <button
              class="px-4 py-2 rounded-xl border"
              :class="activeTab==='register' ? 'bg-gray-900 text-white border-gray-900' : 'bg-white text-gray-700 border-gray-300'"
              @click="goTo('register')"
            >Register</button>
          </div>

          <LoginForm v-if="activeTab==='login'" @success="onLoginSuccess" />
          <RegisterWizard v-else @success="onRegisterSuccess" />
        </div>

        <div class="hidden md:flex flex-col justify-center">
          <h2 class="text-3xl font-bold tracking-tight">Simple, modern auth</h2>
          <p class="text-gray-600 mt-3">
            Multi-step registration with strict validation and a clean UX.
          </p>
          <ul class="mt-6 space-y-2 text-gray-700">
            <li>• Step 1: Personal Info</li>
            <li>• Step 2: Username & Password</li>
            <li>• Post-signup success modal → Login</li>
          </ul>
        </div>
      </div>
    </div>

    <SuccessModal v-if="showModal" title="Successfully signed up" message="Redirecting to login..." />
  </div>
</template>

<script setup>
import { computed, reactive } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import LoginForm from '../components/Auth/LoginForm.vue'
import RegisterWizard from '../components/Auth/RegisterWizard.vue'
import SuccessModal from '../components/Auth/SuccessModal.vue'

const route = useRoute()
const router = useRouter()

// Tab is determined by URL: /login or /register
const activeTab = computed(() =>
  route.name === 'register' ? 'register' : 'login'
)

const state = reactive({
  showModal: false
})

function goTo(tab) {
  router.push({ name: tab })
}

function onRegisterSuccess() {
  state.showModal = true
  setTimeout(() => {
    state.showModal = false
    goTo('login')
  }, 1800)
}

function onLoginSuccess() {
  router.push({ name: 'hello' })
}
</script>
