<script setup lang="ts">
import '../../../css/manage.css';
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

    <section class="mp">
        <header class="mp-head">
            <h1 class="mp-title">Manage Projects</h1>
            <Link href="/" class="mp-view">View public portfolio</Link>
        </header>

        <div class="mp-card">
            <h2 class="mp-sub">{{ editingId === null ? 'Add a project' : 'Edit project' }}</h2>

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

            <button v-if="editingId !== null" type="button" class="mp-cancel" :disabled="busy" @click="edit()">
                Cancel edit
            </button>
        </div>

        <div class="mp-card">
            <h2 class="mp-sub">Your projects ({{ projects.length }})</h2>

            <ul v-if="projects.length" class="mp-list">
                <li v-for="project in projects" :key="project.id" class="mp-item">
                    <img v-if="project.image" :src="project.image" :alt="project.title" class="mp-thumb" />
                    <div v-else class="mp-nothumb">No image</div>

                    <div class="mp-info">
                        <h3>{{ project.title }}</h3>
                        <span class="mp-tag">{{ project.category }}</span>
                        <p>{{ project.description }}</p>
                    </div>

                    <div class="mp-actions">
                        <button type="button" class="mp-btn" :disabled="busy" @click="edit(project)">Edit</button>
                        <button type="button" class="mp-btn danger" :disabled="busy" @click="confirmDelete(project)">Delete</button>
                    </div>
                </li>
            </ul>
            <p v-else class="mp-empty">No projects have been added yet.</p>
        </div>
    </section>
</template>
