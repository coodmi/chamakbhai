// import './bootstrap';
import { createApp } from 'vue';
import TrainerRegister from './components/TrainerRegister.vue';

// Vue Initialization
const app = createApp({});
app.component('trainer-register', TrainerRegister);
app.mount('#app');

// Import custom scripts
import './main';
