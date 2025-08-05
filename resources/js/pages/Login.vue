<template>
  <div class="flex min-h-full flex-col justify-center px-6 py-12 lg:px-8 bg-gray-900">
    <div class="sm:mx-auto sm:w-full sm:max-w-sm">
      <img
        src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=500"
        alt="Your Company"
        class="mx-auto h-10 w-auto"
      />
      <h2 class="mt-10 text-center text-2xl/9 font-bold tracking-tight text-white">
        Sign in to your account
      </h2>
    </div>

    <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
      <form @submit.prevent="submit" class="space-y-6">
        <div>
          <label for="login" class="block text-sm/6 font-medium text-gray-100">Email or Username</label>
          <div class="mt-2">
            <input
              id="login"
              type="text"
              v-model="form.login"
              required
              autocomplete="username"
              class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6"
              placeholder="Email or Username"
            />
          </div>
        </div>

        <div>
          <div class="flex items-center justify-between">
            <label for="password" class="block text-sm/6 font-medium text-gray-100">Password</label>
          </div>
          <div class="mt-2">
            <input
              id="password"
              type="password"
              v-model="form.password"
              required
              autocomplete="current-password"
              class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6"
              placeholder="Password"
            />
          </div>
        </div>

        <div v-if="error" class="text-red-400 text-sm text-center">{{ error }}</div>

        <div>
          <button
            type="submit"
            class="flex w-full justify-center rounded-md bg-indigo-500 px-3 py-1.5 text-sm/6 font-semibold text-white hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500"
            :disabled="loading"
          >
            <span v-if="loading">Signing in...</span>
            <span v-else>Sign in</span>
          </button>
        </div>
      </form>

      <p class="mt-10 text-center text-sm/6 text-gray-400">
        Not a member?
        <router-link
          to="/register"
          class="font-semibold text-indigo-400 hover:text-indigo-300"
        >Create an account</router-link>
      </p>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import { useProfileStore } from '../store'
import { loginSchema } from '../schemas/loginSchema' // << import here

const router = useRouter()
const profile = useProfileStore()

const form = reactive({
  login: '',
  password: ''
})
const formErrors = reactive({
  login: '',
  password: ''
})
const loading = ref(false)
const error = ref('')

function validate() {
  formErrors.login = ''
  formErrors.password = ''

  const result = loginSchema.safeParse(form)
  if (!result.success) {
    for (const err of result.error.errors) {
      formErrors[err.path[0]] = err.message
    }
    return false
  }
  return true
}

async function submit() {
  error.value = ''
  if (!validate()) return

  loading.value = true
  try {
    const res = await fetch('http://localhost/api/login', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: JSON.stringify({
        login: form.login,
        password: form.password,
      }),
    })

    const data = await res.json()

    if (!res.ok || !data.access_token) {
      error.value = data.message || 'Invalid credentials'
      loading.value = false
      return
    }

    profile.loginSuccess(data.access_token, data.user)
    router.push({ name: 'home' })
  } catch (e) {
    console.log(e)
    error.value = 'Request failed. Please try again.'
  } finally {
    loading.value = false
  }
}
</script>
