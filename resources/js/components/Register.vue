<template>
    <div class="register-container">
        <h1>Register</h1>
        <form @submit.prevent="handleRegister">
            <div class="form-group">
                <label for="name">Name</label>
                <input
                    type="text"
                    id="name"
                    v-model="name"
                    placeholder="Masukkan nama"
                    required
                />
            </div>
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
            <button type="submit">Daftar</button>
        </form>
        <p v-if="errorMessage" class="error-message">{{ errorMessage }}</p>
        <p v-if="successMessage" class="success-message">
            {{ successMessage }}
        </p>
        <p>
            Sudah punya akun?
            <a @click.prevent="$emit('goToLogin')">Login di sini</a>.
        </p>
    </div>
</template>

<script setup>
import { ref } from "vue";
import { useRouter } from "vue-router";
import axios from "axios";

// State untuk form input dan pesan
const name = ref("");
const email = ref("");
const password = ref("");
const errorMessage = ref("");
const successMessage = ref("");
const router = useRouter();

const handleRegister = async () => {
    try {
        // Kirim data ke backend Laravel
        const response = await axios.post("/auth/register", {
            name: name.value,
            email: email.value,
            password: password.value,
        });

        // Reset pesan error dan tampilkan pesan sukses
        errorMessage.value = "";
        successMessage.value = response.data.message;

        // Arahkan ke halaman login setelah beberapa detik
        setTimeout(() => {
            router.push("/login");
        }, 2000);
    } catch (error) {
        // Tampilkan pesan error dari backend atau error default
        errorMessage.value =
            error.response?.data?.message ||
            "Terjadi kesalahan saat registrasi";
        successMessage.value = "";
    }
};
</script>

<style scoped>
.register-container {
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
.success-message {
    color: green;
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
