<script setup lang="ts">
import RoleSelector from '../components/RoleSelector.vue'

const handleRoleSelect = (roleId: number) => {
  console.log('Selected Role:', roleId)

  // Example:
  // router.push(`/register?role=${roleId}`)
}
</script>

<template>
  <div class="min-h-screen flex items-center justify-center bg-[#0b1220]">
    <RoleSelector @select="handleRoleSelect" />
  </div>
</template>