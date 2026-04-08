<script setup lang="ts">
import { Icon } from '@iconify/vue'
import { computed } from 'vue'
import { toast } from 'vue3-toastify'
import BlankLayout from '@/layouts/BlankLayout.vue'
import { useAppearance } from '@/composables/useAppearance'

definePage({
  name: 'DemoA',
  meta: {
    middleware: [],
    head: { title: 'Demo A' },
  },
})

const { resolvedAppearance, updateAppearance } = useAppearance()

const isDarkMode = computed({
  get: () => resolvedAppearance.value === 'dark',
  set: (enabled: boolean) => {
    updateAppearance(enabled ? 'dark' : 'light')
  },
})

function showDemoToast(): void {
  toast.success('Demo toast — vue3-toastify (bottom-center, slide)')
}

const stackItems = [
  {
    label: 'Laravel',
    description: 'API, GraphQL (rebing/graphql-laravel), Sanctum, queues',
  },
  {
    label: 'Vue + Vite',
    description: 'SPA with Vue Router (file-based routes) and HMR',
  },
  {
    label: 'Apollo Client',
    description: 'GraphQL data layer with NProgress on requests',
  },
  {
    label: 'Vuetify + Tailwind',
    description: 'Material components alongside utility-first styling',
  },
  {
    label: 'Turborepo + pnpm',
    description: 'Monorepo: apps/api and apps/frontend',
  },
  {
    label: 'Iconify',
    description: 'Icons via @iconify/vue and the Vuetify iconify set',
  },
] as const
</script>

<template>
  <BlankLayout>
    <div class="flex min-h-screen items-center justify-center p-8">
      <div class="w-full max-w-2xl space-y-8">
        <div class="space-y-3 text-center">
          <div class="flex justify-center">
            <v-switch
              v-model="isDarkMode"
              color="primary"
              density="comfortable"
              hide-details
              inset
              label="Light/Dark"
            />
          </div>
          <div
            class="inline-flex items-center gap-2 rounded-lg bg-zinc-900/10 px-4 py-1.5 text-sm font-medium text-zinc-900 dark:bg-zinc-50/10 dark:text-zinc-50"
          >
            <Icon icon="lucide:zap" class="size-3.5" />
            Vite + Vue Router + Apollo + Tailwind + Vuetify
          </div>
          <h1 class="text-4xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50">Demo Page A</h1>
          <p class="text-lg text-zinc-500 dark:text-zinc-400">
            This page is a Vue SPA; data for Demo B comes from Laravel GraphQL.
          </p>
        </div>

        <v-card class="border border-zinc-200 dark:border-zinc-800" rounded="lg">
          <v-card-item>
            <v-card-title class="flex items-center gap-2 text-zinc-900 dark:text-zinc-50">
              <Icon icon="lucide:layers" class="size-5" />
              Stack Overview
            </v-card-title>
            <v-card-subtitle class="text-zinc-500 dark:text-zinc-400">
              The technology powering this starter template
            </v-card-subtitle>
          </v-card-item>

          <v-card-text>
            <ul class="space-y-3">
              <li v-for="item in stackItems" :key="item.label" class="flex items-start gap-3">
                <span class="mt-0.5 flex size-5 shrink-0 items-center justify-center rounded-lg bg-zinc-100 dark:bg-zinc-800">
                  <span class="size-2 rounded-lg bg-zinc-900 dark:bg-zinc-50" />
                </span>
                <span class="text-sm text-zinc-700 dark:text-zinc-300">
                  <strong>{{ item.label }}</strong>
                  —
                  {{ item.description }}
                </span>
              </li>
            </ul>
          </v-card-text>

          <v-divider class="border-zinc-200 dark:border-zinc-800" />

          <v-card-actions class="flex flex-col gap-2 px-4 pt-6 pb-4">
            <v-btn block color="primary" size="large" variant="tonal" to="/demo/b" class="group">
              Go to Demo Page B
              <Icon icon="lucide:arrow-right" class="ml-1 size-4 transition-transform group-hover:translate-x-1" />
            </v-btn>
            <v-btn block size="large" color="primary" variant="flat" @click="showDemoToast"> Show toast </v-btn>
          </v-card-actions>
        </v-card>

        <p class="text-center text-xs text-zinc-400 dark:text-zinc-600">
          Navigation is client-side via Vue Router — no full page reload
        </p>
      </div>
    </div>
  </BlankLayout>
</template>
