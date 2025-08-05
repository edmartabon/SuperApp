<template>
  <div class="fixed inset-0 flex items-center justify-center z-50 bg-gray-700 bg-opacity-60">
    <div class="bg-white rounded-xl shadow-2xl px-8 py-8 w-full max-w-md mx-auto flex flex-col items-center">
      <!-- Success Icon -->
      <div class="flex items-center justify-center w-14 h-14 rounded-full bg-green-100 mb-4">
        <svg class="w-7 h-7 text-green-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
        </svg>
      </div>
      <!-- Heading -->
      <h2 class="text-xl font-bold text-gray-900 mb-2">Registration successful</h2>
      <!-- Description -->
      <p class="text-gray-500 text-center mb-6">
        Your account was created successfully.<br />
        You’ll be redirected to login shortly.
      </p>
      <!-- Button -->
      <button
        @click="close"
        class="w-full rounded-md bg-indigo-600 text-white font-bold py-3 transition hover:bg-indigo-500 shadow"
      >
        Go to Login
      </button>
    </div>
  </div>
</template>

<script setup>
const emit = defineEmits(['close'])
function close() {
  emit('close')
}
</script>
