import type { ComputedRef, Ref } from 'vue'
import { computed, onMounted, ref, watch } from 'vue'
import { useTheme } from 'vuetify'

export type Appearance = 'system' | 'light' | 'dark'
export type ResolvedAppearance = 'light' | 'dark'

export type UseAppearanceReturn = {
  appearance: Ref<Appearance>
  resolvedAppearance: ComputedRef<ResolvedAppearance>
  updateAppearance: (value: Appearance) => void
}

function updateDocumentDarkClass(resolved: ResolvedAppearance): void {
  if (typeof document === 'undefined') {
    return
  }
  document.documentElement.classList.toggle('dark', resolved === 'dark')
}

const prefersDark = (): boolean => {
  if (typeof window === 'undefined') {
    return false
  }
  return window.matchMedia('(prefers-color-scheme: dark)').matches
}

const getStoredAppearance = (): Appearance | null => {
  if (typeof window === 'undefined') {
    return null
  }
  return localStorage.getItem('appearance') as Appearance | null
}

const appearance = ref<Appearance>('system')

export function useAppearance(): UseAppearanceReturn {
  const theme = useTheme()

  onMounted(() => {
    const saved = getStoredAppearance()
    if (saved) {
      appearance.value = saved
    }
  })

  const resolvedAppearance = computed<ResolvedAppearance>(() => {
    if (appearance.value === 'system') {
      return prefersDark() ? 'dark' : 'light'
    }
    return appearance.value
  })

  watch(
    resolvedAppearance,
    (resolved) => {
      updateDocumentDarkClass(resolved)
      theme.global.name.value = resolved
    },
    { immediate: true }
  )

  if (typeof window !== 'undefined') {
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
      const saved = getStoredAppearance()
      if (!saved || saved === 'system') {
        updateDocumentDarkClass(prefersDark() ? 'dark' : 'light')
      }
    })
  }

  function updateAppearance(value: Appearance): void {
    appearance.value = value
    localStorage.setItem('appearance', value)
  }

  return {
    appearance,
    resolvedAppearance,
    updateAppearance,
  }
}
