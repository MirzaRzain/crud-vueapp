<script setup>
import { ref } from "vue";
import Login from "@/components/Login.vue"; // Komponen Login
import VerifyOTP from "@/components/VerifyOTP.vue"; // Komponen VerifyOTP
import Register from "@/components/Register.vue"; // Komponen Register

// State
const isLoggedIn = ref(false);
const isRegistering = ref(false);
const isVerifyingOTP = ref(false);
const userEmail = ref("");

// Fungsi untuk beralih antar komponen
const goToRegister = () => {
    isRegistering.value = true;
    isLoggedIn.value = false;
};

const goToLogin = () => {
    isRegistering.value = false;
    isLoggedIn.value = false;
};

const goToVerifyOTP = () => {
    isVerifyingOTP.value = true;
    isLoggedIn.value = false;
};
const handleOTPVerification = (email) => {
    userEmail.value = email; // Simpan email pengguna
    isLoggedIn.value = true; // Tampilkan komponen VerifyOTP
    isRegistering.value = false;
};
</script>
<template>
    <v-app :dark="true">
        <toolbar :breadcrumb="['Authentication']"></toolbar>
        <navbar></navbar>
        <v-main>
            <v-container fluid>
                <v-row>
                    <v-col cols="12" sm="12" md="6" offset-md="3">
                        <!-- Tampilkan komponen Login jika belum login atau register -->
                        <Login
                            v-if="!isLoggedIn && !isRegistering"
                            @goToRegister="goToRegister"
                            @otpSent="handleOTPVerification"
                        />
                        <!-- Tampilkan komponen Register jika pengguna ingin daftar -->
                        <Register v-if="isRegistering" @goToLogin="goToLogin" />
                        <!-- Tampilkan komponen VerifyOTP jika pengguna login dan harus verifikasi -->
                        <VerifyOTP v-if="isLoggedIn" />
                    </v-col>
                </v-row>
            </v-container>
        </v-main>
    </v-app>
</template>

<style scoped>
/* Tambahkan gaya jika diperlukan */
</style>
