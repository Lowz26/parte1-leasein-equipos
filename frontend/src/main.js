import { createApp } from 'vue';
import PrimeVue from 'primevue/config';
import Aura from '@primevue/themes/aura';
import { definePreset } from '@primevue/themes';
import 'primeicons/primeicons.css';
import './assets/styles.css';
import App from './App.vue';

const LeaseinPreset = definePreset(Aura, {
  semantic: {
    primary: {
      50: '#f0fdfa',
      100: '#ccfbf1',
      200: '#99f6e4',
      300: '#5eead4',
      400: '#2dd4bf',
      500: '#0d9488',
      600: '#0f766e',
      700: '#115e59',
      800: '#134e4a',
      900: '#0f2b46',
      950: '#091c2e',
    },
  },
});

const app = createApp(App);

app.use(PrimeVue, {
  theme: {
    preset: LeaseinPreset,
    options: {
      darkModeSelector: false,
    },
  },
});

app.mount('#app');
