import { createRouter, createWebHistory } from "vue-router";
import BooksView from "@/views/BooksView.vue";
import LoginView from "@/views/LoginView.vue";

const routes = [
    {
        path: "/book",
        name: "book",
        component: BooksView,
        beforeEnter: (to, from, next) => {
            // Periksa token autentikasi di localStorage
            if (!localStorage.getItem("auth_token")) {
                next("/login"); // Arahkan ke halaman login jika token tidak ada
            } else {
                next(); // Lanjutkan ke halaman /book jika sudah terautentikasi
            }
        },
    },
    { path: "/login", component: LoginView },
    { path: "/register", component: LoginView }, // Tambahkan rute untuk register
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

export default router;
