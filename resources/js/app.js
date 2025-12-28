import { createApp } from "vue";
import App from "./App.vue";
import axios from "axios";
import router from "./router";
import { createVuetify } from "vuetify"; // Menggunakan createVuetify untuk Vuetify 3
import "vuetify/styles"; // Mengimpor CSS Vuetify

const vuetify = createVuetify(); // Membuat instance Vuetify

createApp(App)
    .use(router)
    .use(vuetify) // Menambahkan instance Vuetify ke aplikasi Vue
    .mount("#app");
// Mengatur Axios untuk menyertakan token di setiap permintaan
axios.defaults.headers.common["Authorization"] = `Bearer ${localStorage.getItem(
    "auth_token"
)}`;
