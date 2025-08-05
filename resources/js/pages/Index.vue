<template>
  <component :is="isAuthenticated ? Secure : Home" />
</template>

<script setup>
import { computed } from 'vue'
import { useProfileStore } from '../store'
import Secure from './Secure.vue'
import Home from './Home.vue'

const profile = useProfileStore()
const isAuthenticated = computed(() => !!profile.user && !!profile.token)
</script>
