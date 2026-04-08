<script setup lang="ts">
import { onMounted } from 'vue'
import { useRouter } from 'vue-router'

definePage({
  name: 'HomeRedirect',
  meta: {
    middleware: [],
    head: { title: 'Home' },
  },
})

const router = useRouter()

onMounted(() => {
  void router.replace({ path: '/demo/a' })
})
</script>

<template>
  <div class="flex min-h-svh items-center justify-center p-8 text-zinc-500">
    Redirecting…
  </div>
</template>
