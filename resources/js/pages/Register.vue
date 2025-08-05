<template>
  <div class="flex min-h-full flex-col justify-center px-6 py-12 lg:px-8 bg-gray-900">
    <div class="sm:mx-auto sm:w-full sm:max-w-sm">
      <img
        src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=500"
        alt="Your Company"
        class="mx-auto h-10 w-auto"
      />
      <h2 class="mt-10 text-center text-2xl/9 font-bold tracking-tight text-white">
        Create your account
      </h2>
    </div>

    <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
      <!-- Steps UI -->
      <div class="flex items-center justify-center gap-2 mb-8">
        <div :class="step === 1 ? activeDot : dot"></div>
        <span class="text-sm text-gray-100">Personal Info</span>
        <div class="w-10 h-0.5 bg-gray-300"></div>
        <div :class="step === 2 ? activeDot : dot"></div>
        <span class="text-sm text-gray-100">Account</span>
      </div>

      <!-- Step 1: Personal Info -->
      <form v-if="step === 1" @submit.prevent="nextStep" class="space-y-6">
        <div>
          <label class="block text-sm/6 font-medium text-gray-100">First Name</label>
          <div class="mt-2">
            <input
              v-model="form.firstName"
              @blur="validateStep1"
              :class="inputClass(errors.firstName)"
              required
              placeholder="First Name"
            />
          </div>
          <div v-if="errors.firstName" class="text-red-400 text-xs mt-1">{{ errors.firstName }}</div>
        </div>
        <div>
          <label class="block text-sm/6 font-medium text-gray-100">Middle Name <span class="text-gray-400">(optional)</span></label>
          <div class="mt-2">
            <input
              v-model="form.middleName"
              @blur="validateStep1"
              :class="inputClass()"
              placeholder="Middle Name"
            />
          </div>
        </div>
        <div>
          <label class="block text-sm/6 font-medium text-gray-100">Surname</label>
          <div class="mt-2">
            <input
              v-model="form.surname"
              @blur="validateStep1"
              :class="inputClass(errors.surname)"
              required
              placeholder="Surname"
            />
          </div>
          <div v-if="errors.surname" class="text-red-400 text-xs mt-1">{{ errors.surname }}</div>
        </div>
        <div>
          <label class="block text-sm/6 font-medium text-gray-100">Mobile Number</label>
          <div class="mt-2">
            <input
              v-model="form.mobile"
              @blur="validateStep1"
              :class="inputClass(errors.mobile)"
              required
              placeholder="+639XXXXXXXXX"
            />
          </div>
          <div v-if="errors.mobile" class="text-red-400 text-xs mt-1">{{ errors.mobile }}</div>
        </div>
        <div class="flex justify-between">
          <button type="button" class="px-4 py-2 rounded bg-gray-700 text-gray-200" @click="reset">Reset</button>
          <button type="submit" class="px-4 py-2 rounded bg-indigo-500 text-white font-semibold hover:bg-indigo-400">Next</button>
        </div>
      </form>

      <!-- Step 2: Account -->
      <form v-else @submit.prevent="submit" class="space-y-6">
        <div>
          <label class="block text-sm/6 font-medium text-gray-100">Username</label>
          <div class="mt-2">
            <input
              v-model="form.username"
              @blur="validateStep2"
              :class="inputClass(errors.username)"
              required
              placeholder="Username"
            />
          </div>
          <div v-if="errors.username" class="text-red-400 text-xs mt-1">{{ errors.username }}</div>
        </div>
        <div>
          <label class="block text-sm/6 font-medium text-gray-100">Email</label>
          <div class="mt-2">
            <input
              v-model="form.email"
              @blur="validateStep2"
              type="email"
              :class="inputClass(errors.email)"
              required
              placeholder="Email address"
            />
          </div>
          <div v-if="errors.email" class="text-red-400 text-xs mt-1">{{ errors.email }}</div>
        </div>
        <div>
          <label class="block text-sm/6 font-medium text-gray-100">Password</label>
          <div class="mt-2">
            <input
              v-model="form.password"
              @blur="validateStep2"
              type="password"
              :class="inputClass(errors.password)"
              required
              placeholder="Password"
            />
          </div>
          <div v-if="errors.password" class="text-red-400 text-xs mt-1">{{ errors.password }}</div>
          <div class="text-xs text-gray-400 mt-1">Min 8 chars, at least one number</div>
        </div>
        <div>
          <label class="block text-sm/6 font-medium text-gray-100">Confirm Password</label>
          <div class="mt-2">
            <input
              v-model="form.passwordConfirmation"
              @blur="validateStep2"
              type="password"
              :class="inputClass(errors.passwordConfirmation)"
              required
              placeholder="Confirm Password"
            />
          </div>
          <div v-if="errors.passwordConfirmation" class="text-red-400 text-xs mt-1">{{ errors.passwordConfirmation }}</div>
        </div>
        <div class="flex justify-between">
          <button type="button" class="px-4 py-2 rounded bg-gray-700 text-gray-200" @click="prevStep">Back</button>
          <button type="submit" class="px-4 py-2 rounded bg-indigo-500 text-white font-semibold hover:bg-indigo-400" :disabled="loading">
            <span v-if="loading">Creating account...</span>
            <span v-else>Register</span>
          </button>
        </div>
        <div v-if="submitError" class="text-red-400 text-center mt-4">{{ submitError }}</div>
      </form>

      <p class="mt-10 text-center text-sm/6 text-gray-400">
        Already have an account?
        <router-link
          to="/login"
          class="font-semibold text-indigo-400 hover:text-indigo-300"
        >Sign in</router-link>
      </p>
    </div>

    <SuccessModal v-if="showModal" @close="goToLogin" />
  </div>
</template>

<script setup>
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import SuccessModal from '../components/Auth/SuccessModal.vue'
import { registerSchema } from '../schemas/registerSchema'

const router = useRouter()

const step = ref(1)
const loading = ref(false)
const showModal = ref(false)
const submitError = ref('')

const form = reactive({
  firstName: '',
  middleName: '',
  surname: '',
  mobile: '',
  username: '',
  email: '',
  password: '',
  passwordConfirmation: ''
})

const errors = reactive({
  firstName: '',
  surname: '',
  mobile: '',
  username: '',
  email: '',
  password: '',
  passwordConfirmation: ''
})

function reset() {
  Object.assign(form, {
    firstName: '', middleName: '', surname: '', mobile: '',
    username: '', email: '', password: '', passwordConfirmation: ''
  })
  Object.keys(errors).forEach(key => errors[key] = '')
  step.value = 1
  submitError.value = ''
}

function validateStep1() {
  // Clear previous errors for step 1 fields
  errors.firstName = ''
  errors.surname = ''
  errors.mobile = ''

  // Only validate step 1 fields
  const step1Fields = {
    firstName: form.firstName,
    surname: form.surname,
    mobile: form.mobile,
    middleName: form.middleName
  }
  const step1Schema = registerSchema.pick({ firstName: true, surname: true, mobile: true, middleName: true })
  const result = step1Schema.safeParse(step1Fields)
  if (!result.success && result.error?.errors) {
    for (const err of result.error.errors) {
      // only map to our errors if key exists
      if (errors[err.path[0]] !== undefined) {
        errors[err.path[0]] = err.message
      }
    }
    return false
  }
  return true
}

function nextStep() {
  if (validateStep1()) {
    step.value = 2
  }
}

function prevStep() {
  step.value = 1
}

function validateStep2() {
  // Clear all step 2 errors
  errors.username = ''
  errors.email = ''
  errors.password = ''
  errors.passwordConfirmation = ''

  // Validate all form fields for step 2
  const result = registerSchema.safeParse(form)
  if (!result.success && result.error?.errors) {
    for (const err of result.error.errors) {
      if (errors[err.path[0]] !== undefined) {
        errors[err.path[0]] = err.message
      }
    }
    return false
  }
  return true
}

async function submit() {
  if (!validateStep2()) return

  loading.value = true
  submitError.value = ''
  try {
    const res = await fetch('http://localhost/api/register', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
      },
      body: JSON.stringify({
        first_name: form.firstName,
        middle_name: form.middleName,
        surname: form.surname,
        mobile: form.mobile,
        username: form.username,
        email: form.email,
        password: form.password,
        password_confirmation: form.passwordConfirmation,
      }),
    })
    const data = await res.json()
    if (!res.ok) {
      // Laravel validation errors
      if (data.errors) {
        Object.keys(errors).forEach(key => {
          const apiField = key
            .replace('firstName', 'first_name')
            .replace('middleName', 'middle_name')
            .replace('surname', 'surname')
            .replace('mobile', 'mobile')
            .replace('username', 'username')
            .replace('email', 'email')
            .replace('password', 'password')
            .replace('passwordConfirmation', 'password_confirmation')
          errors[key] = data.errors[apiField]?.[0] || ''
        })
        submitError.value = data.message || 'Validation error'
      } else {
        submitError.value = data.message || 'Registration failed'
      }
      loading.value = false
      return
    }
    // Show modal and auto-redirect
    showModal.value = true
    setTimeout(() => {
      goToLogin()
    }, 1800)
  } catch (err) {
    submitError.value = 'Request failed'
  } finally {
    loading.value = false
  }
}

function goToLogin() {
  showModal.value = false
  router.push({ name: 'login' })
}

// For UI: highlight input red if error
function inputClass(error) {
  return [
    'block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6',
    error ? 'border border-red-500 focus:outline-red-500' : ''
  ].join(' ')
}
</script>
