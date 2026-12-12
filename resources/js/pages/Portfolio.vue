<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

type Project = {
    id: number;
    title: string;
    description: string;
    category: string;
    project_url: string | null;
};

defineProps<{ projects: Project[] }>();
</script>

<template>
    <Head title="Caithlyn Anne Moran | Portfolio" />
    <main>
        <h1>My Portfolio</h1>
        <Link href="/login">Owner login</Link>
        <ul>
            <li v-for="project in projects" :key="project.id">
                {{ project.title }} ({{ project.category }})
            </li>
        </ul>
    </main>
</template>
