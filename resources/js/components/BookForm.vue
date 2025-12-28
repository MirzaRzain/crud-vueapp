<script setup>
import axios from "axios";
import { defineProps, defineEmits } from "vue";

const props = defineProps({
    book: { type: Object, required: true },
});

const emit = defineEmits(["refresh-books", "cancel"]);

const submitForm = () => {
    if (props.book.id) {
        axios.put(`/books/${props.book.id}`, props.book).then(() => {
            emit("refresh-books");
        });
    } else {
        axios.post("/books", props.book).then(() => {
            emit("refresh-books");
        });
    }
};

const cancel = () => {
    emit("cancel");
};
</script>

<template>
    <div class="form-container">
        <h2 class="form-title">{{ book.id ? "Edit Book" : "Add Book" }}</h2>
        <form @submit.prevent="submitForm" class="book-form">
            <div class="form-group">
                <label for="title">Title:</label>
                <input v-model="book.title" id="title" class="form-input" />
            </div>

            <div class="form-group">
                <label for="author">Author:</label>
                <input v-model="book.author" id="author" class="form-input" />
            </div>

            <div class="form-group">
                <label for="price">Price:</label>
                <input v-model="book.price" id="price" class="form-input" />
            </div>

            <div class="form-group">
                <label for="description">Description:</label>
                <textarea
                    v-model="book.description"
                    id="description"
                    class="form-textarea"
                ></textarea>
            </div>

            <div class="form-buttons">
                <button type="submit" class="submit-btn">
                    {{ book.id ? "Update" : "Create" }}
                </button>
                <button type="button" @click="cancel" class="cancel-btn">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</template>

<style scoped>
.form-container {
    width: 100%;
    max-width: 800px; /* Menyesuaikan lebar form dengan lebar container BookList */
    margin: 20px auto; /* Menjaga form tetap terpusat */
    padding: 20px;
    background-color: #000;
    color: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.form-title {
    text-align: center;
    margin-bottom: 20px;
    font-size: 1.5rem;
    color: #fff; /* Menyesuaikan warna dengan BookList */
}

.book-form {
    display: flex;
    flex-direction: column;
}

.form-group {
    margin-bottom: 15px;
}

label {
    font-weight: bold;
    color: #ddd; /* Menyesuaikan warna label */
}

.form-input,
.form-textarea {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border: 1px solid #444; /* Menyesuaikan border dengan BookList */
    border-radius: 4px;
    font-size: 1rem;
    color: #333;
}

.form-input:focus,
.form-textarea:focus {
    outline-color: #5b9bd5;
    border-color: #5b9bd5;
}

.form-buttons {
    display: flex;
    justify-content: space-between;
}

.submit-btn,
.cancel-btn {
    padding: 10px 20px;
    font-size: 1rem;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

.submit-btn {
    background-color: #28a745; /* Menyesuaikan dengan warna tombol di BookList */
    color: white;
}

.submit-btn:hover {
    background-color: #45a049;
}

.cancel-btn {
    background-color: #dc3545; /* Menyesuaikan dengan warna tombol di BookList */
    color: white;
}

.cancel-btn:hover {
    background-color: #e53935;
}
</style>
