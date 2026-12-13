import type { Project } from '@/types/project';
import { http } from './http';

export type ProjectFields = {
    title: string;
    description: string;
    category: string;
    project_url: string;
    image: string;
};

export async function saveProject(fields: ProjectFields, id: number | null) {
    const response =
        id === null
            ? await http.post<Project>('/projects', fields)
            : await http.patch<Project>(`/projects/${id}`, fields);
    return response.data;
}

export async function deleteProject(id: number) {
    await http.delete(`/projects/${id}`);
}
