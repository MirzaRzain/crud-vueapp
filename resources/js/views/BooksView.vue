<script setup>
import { ref, onMounted } from "vue";
import axios from "axios";
import BookList from "@/components/BookList.vue";
import BookForm from "@/components/BookForm.vue";

const books = ref([]);
const showForm = ref(false);
const selectedBook = ref({ title: "", author: "", description: "" });
const breadcrumb = ref(["Masterdata", "Books"]); // Breadcrumb

const fetchBooks = () => {
    axios.get("/books").then((response) => {
        books.value = response.data;
        closeForm();
    });
};

const openForm = () => {
    selectedBook.value = { title: "", author: "", description: "" };
    showForm.value = true;
    breadcrumb.value = ["Masterdata", "Books", "Add Book"]; // Update breadcrumb on form open
};

const editBook = (book) => {
    selectedBook.value = { ...book };
    showForm.value = true;
    breadcrumb.value = ["Masterdata", "Books", "Edit Book"]; // Update breadcrumb on edit
};

const closeForm = () => {
    showForm.value = false;
    breadcrumb.value = ["Masterdata", "Books"]; // Reset breadcrumb on close form
};

onMounted(() => {
    fetchBooks();
});
</script>

<template>
    <v-app :dark="true">
        <toolbar :breadcrumb="breadcrumb"></toolbar>
        <navbar></navbar>
        <v-main>
            <v-container fluid>
                <v-row>
                    <v-col cols="12" sm="12" md="12" v-show="!showForm">
                        <!-- Show BookList by default -->
                        <book-list
                            :books="books"
                            @add-book="openForm"
                            @edit-book="editBook"
                            @refresh-books="fetchBooks"
                        />
                    </v-col>
                    <v-col cols="12" sm="12" md="12" v-show="showForm">
                        <!-- Show BookForm when adding or editing -->
                        <book-form
                            :book="selectedBook"
                            @refresh-books="fetchBooks"
                            @cancel="closeForm"
                        />
                    </v-col>
                </v-row>
            </v-container>
        </v-main>
    </v-app>
</template>

<style scoped>
/* Your custom styles can go here */
</style>
