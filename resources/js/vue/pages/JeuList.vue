<script setup>
import { onMounted, ref } from 'vue';
import { api } from '../services/http';

const jeux = ref([]);
const loading = ref(true);
const error = ref('');

async function loadJeux() {
    loading.value = true;
    error.value = '';

    try {
        const response = await api.get('/jeux');
        jeux.value = response.data.data;
    } catch {
        error.value = 'Impossible de charger les jeux.';
    } finally {
        loading.value = false;
    }
}

onMounted(() => loadJeux());
</script>

<template>
    <p v-if="loading">Chargement...</p>
    <p v-else-if="error" role="alert">{{ error }}</p>
    <p v-else-if="jeux.length === 0">Aucun jeu.</p>

    <ul v-else>
        <li v-for="jeu in jeux" :key="jeu.id">
            <RouterLink :to="{ name: 'jeu', params: { id: jeu.id } }">
                {{ jeu.titre }}
            </RouterLink>
        </li>
    </ul>
    <a href="/">Retour au menu</a>

</template>
