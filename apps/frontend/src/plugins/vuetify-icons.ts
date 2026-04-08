import { Icon } from '@iconify/vue'
import { h } from 'vue'
import type { IconProps, IconSet } from 'vuetify'

/**
 * Custom Iconify icon set for Vuetify
 *
 * Usage in Vuetify components:
 * <v-icon>mdi:home</v-icon>
 * <v-icon>heroicons:home</v-icon>
 * <v-icon>lucide:home</v-icon>
 * <v-icon>fa-solid:coffee</v-icon>
 *
 * Format: prefix:icon-name
 * Examples:
 * - mdi:home (Material Design Icons)
 * - heroicons:home (Heroicons)
 * - lucide:home (Lucide)
 * - fa-solid:coffee (Font Awesome Solid)
 */
const iconify: IconSet = {
  component: (props: IconProps) => {
    const icon = typeof props.icon === 'string' ? props.icon : ''
    return h(Icon, { icon })
  },
}

export default iconify
