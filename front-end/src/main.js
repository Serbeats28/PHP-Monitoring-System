import { createApp } from 'vue'
import router from './router'
import '../src/assets/main.css'
import 'bootstrap/dist/css/bootstrap.min.css'
import 'bootstrap/dist/js/bootstrap.bundle.min.js'
import { AllCommunityModule, ModuleRegistry } from 'ag-grid-community'; 
import { themeQuartz } from 'ag-grid-community'
ModuleRegistry.registerModules([AllCommunityModule]);

import App from './App.vue'

createApp(App).use(router).mount('#app')
