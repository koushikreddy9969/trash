<script setup lang="ts">
import { ref, onMounted } from 'vue'
import axios from 'axios'

interface Role {
  id: number
  name: string
}

const roles = ref<Role[]>([])
const selectedRole = ref<number | null>(null)
const loading = ref(false)

const emit = defineEmits(['select'])

const roleMeta: Record<string, any> = {
  customer: {
    title: 'Customer',
    description: 'Access exclusive deals and faster service.',
    icon: '🛒',
  },
  rider: {
    title: 'Rider',
    description: 'Earn rewards for efficient refueling.',
    icon: '🛵',
  },
  petrol_station_admin: {
    title: 'Petrol Station Admin',
    description: "Manage your site's data and offers.",
    icon: '⛽',
  },
}

const fetchRoles = async () => {
  try {
    loading.value = true
    const res = await axios.get('http://127.0.0.1:8000/api/roles')
    roles.value = res.data.data
  } catch (err) {
    console.error(err)
  } finally {
    loading.value = false
  }
}

const selectRole = (roleId: number) => {
  selectedRole.value = roleId
  emit('select', roleId)
}

onMounted(fetchRoles)
</script>

<template>
  <div class="w-full flex flex-col items-center justify-center text-white">

    <h1 class="text-3xl font-bold mb-2">Join PETROL SERVICE</h1>
    <p class="mb-6 text-gray-300">Start your reliable fueling journey today.</p>

    <!-- Roles -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 w-full max-w-5xl">
      <div
        v-for="role in roles"
        :key="role.id"
        @click="selectRole(role.id)"
        class="cursor-pointer border rounded-2xl p-6 text-center transition-all duration-300"
        :class="selectedRole === role.id
          ? 'border-green-400 shadow-lg scale-105'
          : 'border-gray-600 hover:border-green-400'"
      >
        <div class="text-5xl mb-4">
          {{ roleMeta[role.name]?.icon }}
        </div>

        <h2 class="text-xl font-semibold mb-2">
          {{ roleMeta[role.name]?.title }}
        </h2>

        <p class="text-gray-400 text-sm">
          {{ roleMeta[role.name]?.description }}
        </p>
      </div>
    </div>

    <!-- Register Button -->
    <button
      class="mt-8 px-8 py-3 bg-green-500 rounded-full font-semibold hover:bg-green-600 transition"
      :disabled="!selectedRole"
    >
      REGISTER
    </button>
  </div>
</template>

<style scoped>
div {
  backdrop-filter: blur(6px);
}
</style>