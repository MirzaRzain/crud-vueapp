<template>
    <div class="login-container">
        <h1>Login</h1>
        <form @submit.prevent="handleLogin">
            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    v-model="email"
                    placeholder="Masukkan email"
                    required
                />
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    v-model="password"
                    placeholder="Masukkan password"
                    required
                />
            </div>
            <button type="submit">Login</button>
        </form>
        <p v-if="errorMessage" class="error-message">{{ errorMessage }}</p>
        <p>
            Belum punya akun?
            <a @click.prevent="$emit('goToRegister')">Daftar di sini</a>.
        </p>
    </div>
</template>

<script setup>
import { ref } from "vue";
import axios from "axios";

const email = ref("");
const password = ref("");
const errorMessage = ref("");

const emit = defineEmits(["otpSent", "goToRegister"]);

const handleLogin = async () => {
    try {
        const response = await axios.post("/auth/login", {
            email: email.value,
            password: password.value,
        });

        if (response.data.message === "OTP telah dikirim ke email Anda") {
            localStorage.setItem("otp_email", email.value);
            // Emit event dengan email pengguna
            emit("otpSent", email.value);
        }
    } catch (error) {
        errorMessage.value =
            error.response?.data?.message || "Terjadi kesalahan saat login";
    }
};
</script>

<style scoped>
/* Tidak mengubah gaya asli */
.login-container {
    max-width: 400px;
    margin: 50px auto;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    background: #fff;
    text-align: center;
}
h1 {
    margin-bottom: 20px;
    font-size: 24px;
    color: #333;
}
.form-group {
    margin-bottom: 15px;
    text-align: left;
}
label {
    display: block;
    margin-bottom: 5px;
    font-weight: 600;
    color: #555;
}
input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 14px;
}
button {
    width: 100%;
    padding: 10px;
    border: none;
    background: #007bff;
    color: #fff;
    font-size: 16px;
    border-radius: 4px;
    cursor: pointer;
}
button:hover {
    background: #0056b3;
}
.error-message {
    color: red;
    margin-top: 10px;
    font-size: 14px;
}
a {
    color: #007bff;
    text-decoration: none;
    cursor: pointer;
}
a:hover {
    text-decoration: underline;
}
</style>
