import { createApp } from 'vue'
import JalanTable from './components/JalanTable.vue'

const app = createApp({})
app.component('jalan-table', JalanTable)
app.mount('#app')
