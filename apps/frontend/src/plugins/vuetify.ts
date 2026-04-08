import '@mdi/font/css/materialdesignicons.css';
// @ts-expect-error - Vite plugin intercepts this; types from vuetify package
import 'vuetify/styles';
import { createVuetify } from 'vuetify';
import iconify from './vuetify-icons';

const vuetify = createVuetify({
  icons: {
    defaultSet: 'iconify',
    sets: {
      iconify,
    },
  },
  ssr: true,
  theme: {
    defaultTheme: 'light',
    utilities: false,
    themes: {
      light: {
        colors: {
          primary: '#667eea',
          secondary: '#764ba2',
          accent: '#54F2F2',
          error: '#FF453A',
        },
      },
      dark: {
        colors: {
          primary: '#00dc82',
          secondary: '#00c16a',
        },
      },
    },
  },
  display: {
    mobileBreakpoint: 'md',
    thresholds: {
      xs: 0,
      sm: 600,
      md: 840,
      lg: 1145,
      xl: 1545,
      xxl: 2138,
    },
  },
});

export default vuetify;
