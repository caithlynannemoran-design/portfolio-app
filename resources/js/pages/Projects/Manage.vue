<script setup lang="ts">
import { useProjectEditor } from '@/composables/useProjectEditor';
import type { Project } from '@/types/project';
import { Head, Link } from '@inertiajs/vue3';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Manage Projects', href: '/projects/manage' }],
    },
});

const props = defineProps<{ projects: Project[] }>();

const { projects, editingId, formKey, fields, errors, message, busy, edit, save, remove } =
    useProjectEditor(props.projects);

function confirmDelete(project: Project) {
    if (window.confirm(`Delete "${project.title}"?`)) void remove(project);
}
</script>

<template>
    <Head title="Manage Projects" />

    <section class="w-full max-w-5xl space-y-4 p-4 sm:p-6">
        <header class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-2xl font-semibold tracking-tight">Manage Projects</h1>
            <Link href="/" class="text-sm underline underline-offset-4">View public portfolio</Link>
        </header>

        <h2 class="font-semibold">{{ editingId === null ? 'Add a project' : 'Edit project' }}</h2>

        <FormKit
            :key="formKey"
            type="form"
            :value="fields"
            :input-errors="errors"
            :errors="message ? [message] : []"
            :disabled="busy"
            :submit-label="editingId === null ? 'Add project' : 'Save changes'"
            @submit="save"
        >
            <FormKit type="text" name="title" label="Title" validation="required|length:1,120" maxlength="120" />
            <FormKit type="text" name="category" label="Category" validation="required|length:1,60" maxlength="60" />
            <FormKit type="textarea" name="description" label="Description" validation="required|length:1,2000" rows="4" />
            <FormKit type="url" name="project_url" label="Project link (optional)" />
            <FormKit type="text" name="image" label="Image path (optional)" help="Example: /images/projects/health-system.png" />
        </FormKit>

        <button v-if="editingId !== null" type="button" class="underline" :disabled="busy" @click="edit()">
            Cancel edit
        </button>

        <ul v-if="projects.length" class="divide-y rounded-md border">
            <li v-for="project in projects" :key="project.id" class="flex flex-wrap items-center justify-between gap-3 p-4">
                <div>
                    <strong>{{ project.title }}</strong>
                    <span class="ml-2 text-sm">({{ project.category }})</span>
                    <p class="text-sm">{{ project.description }}</p>
                </div>
                <div class="flex gap-3">
                    <button type="button" class="underline" :disabled="busy" @click="edit(project)">Edit</button>
                    <button type="button" class="underline" :disabled="busy" @click="confirmDelete(project)">Delete</button>
                </div>
            </li>
        </ul>
        <p v-else>No projects have been added yet.</p>
    </section>
</template>
