<template>
  <div class="flex min-h-full flex-col justify-center px-6 py-12 lg:px-8 bg-gray-900">
    <div class="sm:mx-auto sm:w-full sm:max-w-sm">
      <img
        src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=500"
        alt="Your Company"
        class="mx-auto h-12 w-auto"
      />
      <h1 class="mt-8 text-center text-3xl font-extrabold tracking-tight text-white">
        Welcome to SuperApp
      </h1>
      <p class="mt-3 text-center text-gray-300 text-base font-medium">
        Personalized workout plans tailored to your goals, all in one app.
      </p>
    </div>


    <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
      <div class="flex flex-col gap-4">
        <router-link
          to="/login"
          class="flex w-full justify-center rounded-md bg-indigo-500 px-3 py-2 text-lg font-semibold text-white hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500 shadow"
        >
          Login
        </router-link>
        <router-link
          to="/register"
          class="flex w-full justify-center rounded-md bg-white/10 px-3 py-2 text-lg font-semibold text-indigo-300 border border-indigo-500 hover:bg-indigo-700 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500 transition"
        >
          Sign Up
        </router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
// No script needed for this simple landing page
</script>
