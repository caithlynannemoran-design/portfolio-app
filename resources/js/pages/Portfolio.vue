<script setup lang="ts">
import '../../css/portfolio.css';
import { Head } from '@inertiajs/vue3';
import { http, requestFailure } from '@/services/http';
import { ref } from 'vue';

type Project = {
    id: number;
    title: string;
    description: string;
    category: string;
    project_url: string | null;
    image: string | null;
};

defineProps<{ projects: Project[] }>();

const services = [
    { name: 'Web Development', text: 'Building responsive websites with HTML, CSS, Vue, and Laravel.' },
    { name: 'System Analysis & Design', text: 'Gathering requirements and modeling information systems.' },
    { name: 'Database Design', text: 'Designing tables and relationships and writing basic SQL.' },
    { name: 'UI/UX Design', text: 'Designing and improving interfaces in Figma.' },
];

const certificates = [
    { name: 'Introduction to CRM with HubSpot', issuer: 'Coursera' },
    { name: 'Introduction to Python', issuer: 'Sololearn' },
];

const skills = [
    { name: 'System Analysis', text: 'Analyzing user requirements and designing effective technology solutions.' },
    { name: 'Web Development', text: 'Building structured websites with HTML, CSS, Laravel, and Vue.' },
    { name: 'Database Management', text: 'Organizing, managing, and handling data.' },
    { name: 'Problem Solving', text: 'Identifying challenges and creating practical solutions.' },
    { name: 'Project Management', text: 'Planning, organizing, and managing projects.' },
    { name: 'Creative Design', text: 'Applying creativity to meaningful digital experiences.' },
];

const tools = ['HTML', 'CSS', 'Vue', 'Laravel', 'Python', 'SQL', 'Figma', 'Git'];

const education = [
    { year: '2023-Present', title: 'Bachelor of Science in Information Systems', school: 'Caraga State University', details: 'Focus on system analysis, databases, and software development.' },
    { year: '2024', title: 'Database Management Training', school: 'Cisco Networking Academy', details: 'Learned to design tables, write basic SQL queries, and organize data using relationships between tables.' },
    { year: '2025', title: 'Data Analytics Essentials', school: 'Cisco Networking Academy', details: 'Learned how data is connected, organized, and stored, and how it supports decision-making.' },
];

const form = ref({ name: '', email: '', subject: '', body: '' });
const errors = ref<Record<string, string[]>>({});
const sending = ref(false);
const status = ref('');

async function send() {
    if (sending.value) return;
    sending.value = true;
    errors.value = {};
    status.value = '';
    try {
        await http.post('/contact', form.value);
        form.value = { name: '', email: '', subject: '', body: '' };
        status.value = 'Thank you! Your message was sent.';
    } catch (error) {
        const failure = requestFailure(error);
        errors.value = failure.fields;
        status.value = failure.message;
    } finally {
        sending.value = false;
    }
}
</script>

<template>
    <Head title="Caithlyn Anne A. Moran | Portfolio" />

    <div class="pf">
        <nav class="pf-nav">
            <div class="pf-wrap">
                <a href="#home" class="pf-logo">CAM</a>
                <ul class="pf-links">
                    <li><a href="#about">About</a></li>
                    <li><a href="#projects">Work</a></li>
                    <li><a href="#skills">Skills</a></li>
                    <li><a href="#experience">Experience</a></li>
                    <li><a href="#connect">Connect</a></li>
                    <li><a href="/login">Owner Login</a></li>
                </ul>
            </div>
        </nav>

        <header id="home" class="pf-hero">
            <div class="pf-wrap">
                <h1 class="pf-title">Portfolio</h1>
                <p class="pf-subtitle">Information Systems · Web · Design</p>
                <div class="pf-hero-grid">
                    <div>
                        <p class="pf-name">Caithlyn Anne A. Moran</p>
                        <p class="pf-role">Future Web Developer</p>
                        <p class="pf-tagline">
                            I am a passionate learner exploring technology and web development,
                            creating meaningful digital solutions that make a positive impact.
                        </p>
                        <a href="#projects" class="pf-btn">See my work</a>
                    </div>
                    <img src="/images/profile.jpg" alt="Portrait of Caithlyn Anne A. Moran" class="pf-photo" />
                </div>
            </div>
        </header>

        <section id="projects" class="pf-band">
            <div class="pf-wrap">
                <h2 class="pf-h">Featured Work</h2>
                <div v-if="projects.length" class="pf-projects">
                    <article v-for="project in projects" :key="project.id" class="pf-project">
                        <img v-if="project.image" :src="project.image" :alt="project.title" class="pf-img" />
                        <div v-else class="pf-noimg">No image yet</div>
                        <span class="pf-tag">{{ project.category }}</span>
                        <h3>{{ project.title }}</h3>
                        <p>{{ project.description }}</p>
                        <a v-if="project.project_url" :href="project.project_url"
                           class="pf-link" target="_blank" rel="noopener">View Project</a>
                    </article>
                </div>
                <p v-else class="pf-empty">No projects have been added yet.</p>
            </div>
        </section>

        <section class="pf-section">
            <div class="pf-wrap pf-two">
                <div class="pf-card">
                    <h3>What I Do</h3>
                    <div v-for="(service, i) in services" :key="service.name" class="pf-service">
                        <span class="pf-num">{{ i + 1 }}</span>
                        <div>
                            <h4>{{ service.name }}</h4>
                            <p>{{ service.text }}</p>
                        </div>
                    </div>
                </div>
                <div class="pf-card">
                    <h3>Certificates</h3>
                    <ul class="pf-cert">
                        <li v-for="cert in certificates" :key="cert.name">
    {{ cert.name }}<span v-if="cert.issuer"> — {{ cert.issuer }}</span>
</li>
                    </ul>
                </div>
            </div>
        </section>

        <section id="about" class="pf-section">
            <div class="pf-wrap">
                <h2 class="pf-h">Who Am I</h2>
                <div class="pf-two">
                    <div class="pf-card">
                        <h3>About Me</h3>
                        <p>
                            Hi, I’m Caithlyn Anne, an Information Systems student with an interest
                            in technology, creativity, and problem-solving. I enjoy exploring how
                            technology can be used to turn ideas into practical and meaningful solutions.
                        </p>
                        <p>
                            My academic journey has helped me develop skills in system analysis,
                            software development, database management, and project management.
                        </p>
                    </div>
                    <div>
                        <div class="pf-card dark">
                            <h3>My Goal</h3>
                            <p>
                                To build a career where technology is not simply developed, but
                                thoughtfully designed to improve how people, organizations, and
                                communities work.
                            </p>
                        </div>
                        <div class="pf-card" style="margin-top: 24px">
                            <h3>Hobbies and Interests</h3>
                            <ul>
                                <li>Fitness and wellness</li>
                                <li>Discovering new places and food</li>
                                <li>Learning new skills and technologies</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="skills" class="pf-section">
            <div class="pf-wrap">
                <h2 class="pf-h">My Skills</h2>
                <div class="pf-skills">
                    <div v-for="skill in skills" :key="skill.name" class="pf-skill">
                        <h3>{{ skill.name }}</h3>
                        <p>{{ skill.text }}</p>
                    </div>
                </div>
                <div class="pf-tools">
                    <span v-for="tool in tools" :key="tool">{{ tool }}</span>
                </div>
            </div>
        </section>

        <section id="experience" class="pf-section">
            <div class="pf-wrap">
                <h2 class="pf-h">Education and Experience</h2>
                <div class="pf-table-wrap">
                    <table class="pf-table">
                        <thead>
                            <tr>
                                <th>Year</th>
                                <th>Program / Title</th>
                                <th>School</th>
                                <th>Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="row in education" :key="row.title">
                                <td>{{ row.year }}</td>
                                <td>{{ row.title }}</td>
                                <td>{{ row.school }}</td>
                                <td>{{ row.details }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

                <section id="connect" class="pf-connect">
            <h2>Let's Connect</h2>
            <p>Send me a message, or find my code and projects on GitHub.</p>

            <form class="pf-form" @submit.prevent="send">
                <label>Name
                    <input v-model="form.name" type="text" maxlength="100" required />
                    <small v-if="errors.name">{{ errors.name[0] }}</small>
                </label>
                <label>Email
                    <input v-model="form.email" type="email" maxlength="150" required />
                    <small v-if="errors.email">{{ errors.email[0] }}</small>
                </label>
                <label>Subject (optional)
                    <input v-model="form.subject" type="text" maxlength="120" />
                    <small v-if="errors.subject">{{ errors.subject[0] }}</small>
                </label>
                <label>Message
                    <textarea v-model="form.body" rows="5" maxlength="3000" required></textarea>
                    <small v-if="errors.body">{{ errors.body[0] }}</small>
                </label>
                <button type="submit" class="pf-btn" :disabled="sending">
                    {{ sending ? 'Sending...' : 'Send message' }}
                </button>
                <p v-if="status" class="pf-status">{{ status }}</p>
            </form>

            <a href="https://github.com/caithlynannemoran-design" class="pf-link-light"
               target="_blank" rel="noopener">Visit my GitHub</a>
        </section>

        <footer class="pf-footer">
            <p>&copy; 2026 Caithlyn Anne A. Moran. All rights reserved. · <a href="#home">Back to top</a></p>
        </footer>
    </div>
</template>
