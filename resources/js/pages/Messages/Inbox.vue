<script setup lang="ts">
import '../../../css/manage.css';
import { http, requestFailure } from '@/services/http';
import { Head, Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Inbox', href: '/inbox' }],
    },
});

type Message = {
    id: number;
    name: string;
    email: string;
    subject: string | null;
    body: string;
    read_at: string | null;
    created_at: string;
};

const props = defineProps<{ messages: Message[] }>();

const messages = ref<Message[]>([...props.messages]);
const busyId = ref<number | null>(null);
const error = ref('');

const unread = computed(() => messages.value.filter((m) => m.read_at === null).length);

function when(date: string) {
    return new Date(date).toLocaleString();
}

async function markRead(message: Message) {
    if (busyId.value !== null) return;
    busyId.value = message.id;
    error.value = '';
    try {
        await http.patch(`/messages/${message.id}/read`);
        message.read_at = new Date().toISOString();
    } catch (e) {
        error.value = requestFailure(e).message;
    } finally {
        busyId.value = null;
    }
}
</script>

<template>
    <Head title="Inbox" />

    <section class="mp">
        <header class="mp-head">
            <h1 class="mp-title">Inbox</h1>
            <Link href="/" class="mp-view">View public portfolio</Link>
        </header>

        <div class="mp-card">
            <h2 class="mp-sub">Messages ({{ unread }} unread of {{ messages.length }})</h2>
            <p v-if="error" class="formkit-message">{{ error }}</p>

            <ul v-if="messages.length" class="mp-list">
                <li v-for="message in messages" :key="message.id" class="mp-item">
                    <div class="mp-info">
                        <h3>
                            {{ message.subject || '(No subject)' }}
                            <span v-if="message.read_at === null" class="mp-tag">New</span>
                        </h3>
                        <span class="mp-tag">{{ message.name }} · {{ message.email }} · {{ when(message.created_at) }}</span>
                        <p>{{ message.body }}</p>
                    </div>
                    <div class="mp-actions">
                        <button
                            v-if="message.read_at === null"
                            type="button"
                            class="mp-btn"
                            :disabled="busyId !== null"
                            @click="markRead(message)"
                        >
                            Mark as read
                        </button>
                        <span v-else class="mp-tag">Read</span>
                    </div>
                </li>
            </ul>
            <p v-else class="mp-empty">No messages yet.</p>
        </div>
    </section>
</template>
