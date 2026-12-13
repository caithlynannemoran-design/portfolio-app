import { requestFailure } from '@/services/http';
import { deleteProject, saveProject } from '@/services/projects';
import type { ProjectFields } from '@/services/projects';
import type { Project } from '@/types/project';
import { ref } from 'vue';

const blank = (): ProjectFields => ({
    title: '',
    description: '',
    category: '',
    project_url: '',
    image: '',
});

export function useProjectEditor(initialProjects: Project[]) {
    const projects = ref<Project[]>([...initialProjects]);
    const editingId = ref<number | null>(null);
    const formKey = ref(0);
    const fields = ref<ProjectFields>(blank());
    const errors = ref<Record<string, string[]>>({});
    const message = ref('');
    const busy = ref(false);

    function clearErrors() {
        errors.value = {};
        message.value = '';
    }

    // Called with a project to edit it, or with nothing to return to "add" mode.
    function edit(project: Project | null = null) {
        editingId.value = project?.id ?? null;
        fields.value = project
            ? {
                  title: project.title,
                  description: project.description,
                  category: project.category,
                  project_url: project.project_url ?? '',
                  image: project.image ?? '',
              }
            : blank();
        clearErrors();
        formKey.value += 1; // rebuild the form with the new values
    }

    async function run(action: () => Promise<void>) {
        if (busy.value) return;
        busy.value = true;
        clearErrors();
        try {
            await action();
        } catch (error) {
            const failure = requestFailure(error);
            errors.value = failure.fields;
            message.value = failure.message;
        } finally {
            busy.value = false;
        }
    }

    function save(values: ProjectFields) {
        return run(async () => {
            // Empty optional fields are sent as null so Laravel stores no value.
            const payload = {
                ...values,
                project_url: values.project_url || null,
                image: values.image || null,
            } as unknown as ProjectFields;

            const saved = await saveProject(payload, editingId.value);
            projects.value = [
                ...projects.value.filter((p) => p.id !== saved.id),
                saved,
            ].sort((a, b) => b.id - a.id);
            edit();
        });
    }

    function remove(project: Project) {
        return run(async () => {
            await deleteProject(project.id);
            projects.value = projects.value.filter((p) => p.id !== project.id);
            if (editingId.value === project.id) edit();
        });
    }

    return { projects, editingId, formKey, fields, errors, message, busy, edit, save, remove };
}
