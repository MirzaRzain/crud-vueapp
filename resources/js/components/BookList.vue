<script setup>
import { defineProps, defineEmits } from "vue";
import axios from "axios";

const props = defineProps({
    books: { type: Array, required: true },
});

const emit = defineEmits(["add-book", "edit-book", "refresh-books"]);

const addBook = () => {
    emit("add-book");
};

const editBook = (book) => {
    emit("edit-book", book);
};

const deleteBook = (book) => {
    axios.delete(`/books/${book.id}`).then(() => {
        emit("refresh-books");
    });
};

const buyBook = (book) => {
    console.log("Price before conversion:", book.price, typeof book.price);
    const price = parseFloat(book.price); // Konversi ke number
    console.log("Price after conversion:", price, typeof price); // Periksa tipe data setelah konversi
    axios
        .post(`/paypal/create-payment`, { price: price })
        .then((response) => {
            if (response.data.success) {
                window.location.href = response.data.redirect_url;
            }
        })
        .catch((error) => {
            console.error("Payment Failed:", error);
            alert("gagal melakukan pembayaran");
        });
};
</script>

<template>
    <div class="books-container">
        <h2>Books</h2>
        <button @click="addBook" class="btn btn-add">Add Book</button>
        <table class="books-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="(book, index) in books" :key="book.id">
                    <td>{{ index + 1 }}</td>
                    <td>{{ book.title }}</td>
                    <td>{{ book.author }}</td>
                    <td>${{ book.price }}</td>
                    <td>
                        <button @click="editBook(book)" class="btn btn-edit">
                            Edit
                        </button>
                        <button
                            @click="deleteBook(book)"
                            class="btn btn-delete"
                        >
                            Delete
                        </button>
                        <button @click="buyBook(book)" class="btn btn-buy">
                            Buy
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>

<style scoped>
.books-container {
    background-color: #000;
    color: #fff;
    padding: 20px;
    border-radius: 8px;
    max-width: 800px;
    margin: 20px auto;
}

.books-container h2 {
    text-align: center;
    margin-bottom: 20px;
}

.books-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

.books-table th,
.books-table td {
    padding: 10px;
    text-align: left;
    border: 1px solid #444;
}

.books-table th {
    background-color: #222;
    color: #fff;
}

.books-table tbody tr:nth-child(even) {
    background-color: #111;
}

.books-table tbody tr:nth-child(odd) {
    background-color: #222;
}

.books-table tbody tr:hover {
    background-color: #333;
}

.btn {
    padding: 5px 10px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    margin: 0 5px;
}

.btn-add {
    background-color: #28a745;
    color: #fff;
    margin-bottom: 10px;
}

.btn-edit {
    background-color: #007bff;
    color: #fff;
}

.btn-delete {
    background-color: #dc3545;
    color: #fff;
}
</style>
