<template>
    <div class="otp-container">
        <h1>Verify OTP</h1>
        <form @submit.prevent="handleOTPVerification">
            <div class="form-group">
                <label for="otp">Enter OTP</label>
                <input
                    type="text"
                    id="otp"
                    v-model="otp"
                    placeholder="Enter the OTP sent to your email"
                    required
                />
            </div>
            <button type="submit">Verify OTP</button>
        </form>
        <p v-if="errorMessage" class="error-message">{{ errorMessage }}</p>
    </div>
</template>

<script setup>
import { ref } from "vue";
import axios from "axios";
import { useRouter } from "vue-router"; // Import router untuk navigasi

const otp = ref("");
const errorMessage = ref("");
const router = useRouter(); // Gunakan router

const handleOTPVerification = async () => {
    try {
        // Ambil email dari localStorage
        const email = localStorage.getItem("otp_email");

        if (!email) {
            errorMessage.value = "Email not found. Please login again.";
            return;
        }

        // Kirim OTP dan email untuk verifikasi
        const response = await axios.post("/auth/verify-otp", {
            email: email,
            otp: otp.value,
        });

        if (response.data.success) {
            // Jika OTP valid, simpan token dan autentikasi pengguna
            localStorage.setItem("auth_token", response.data.token);
            axios.defaults.headers.common[
                "Authorization"
            ] = `Bearer ${response.data.token}`;

            // Redirect ke halaman beranda atau dashboard
            router.push({ name: "book" });
        } else {
            errorMessage.value =
                response.data.message || "OTP is invalid or expired";
        }
    } catch (error) {
        errorMessage.value =
            error.response?.data?.message ||
            "Error occurred while verifying OTP";
    }
};
</script>

<style scoped>
.otp-container {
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
</style>
