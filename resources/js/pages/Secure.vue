<template>
  <div class="flex min-h-full flex-col justify-center px-6 py-12 lg:px-8 bg-gray-900">
    <div class="sm:mx-auto sm:w-full sm:max-w-sm">
      <img
        src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=500"
        alt="Your Company"
        class="mx-auto h-12 w-auto"
      />
      <h1 class="mt-8 text-center text-3xl font-extrabold tracking-tight text-white">
        Welcome, {{ profile.user?.first_name }}!
      </h1>
      <p class="mt-3 text-center text-indigo-200 text-base font-medium">
        You are authenticated 🎉
      </p>
    </div>
    <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
      <div class="flex flex-col gap-4">
        <button
          @click="logout"
          class="flex w-full justify-center rounded-md bg-white/10 px-3 py-2 text-lg font-semibold text-indigo-300 border border-indigo-500 hover:bg-indigo-700 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500 transition"
        >
          Log out
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useRouter } from 'vue-router'
import { useProfileStore } from '../store'

import { onMounted } from 'vue'

const router = useRouter()
const profile = useProfileStore()

onMounted(() => {
  // If no user or token, redirect to /
  if (!profile.user || !profile.token) {
    router.replace({ path: '/' })
  }
})

function logout() {
  profile.logout()
  router.replace({ path: '/' })
}
</script>
