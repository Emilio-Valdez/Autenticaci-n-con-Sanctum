import { createApp } from 'vue'
import { createPinia } from 'pinia'
import App from './App.vue'
import router from './router'
import { vCan } from './directives/can' // IMPORTA AQUÍ

const app = createApp(App)

app.use(createPinia())
app.use(router)
app.directive('can', vCan) // REGISTRA AQUÍ

app.mount('#app')