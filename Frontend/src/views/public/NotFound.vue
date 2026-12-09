<script setup lang="ts">
import { computed } from 'vue'
import { useRouter } from 'vue-router'
import Button from 'primevue/button'
import { useAuthStore } from '@/stores/authStore'

const router = useRouter()
const authStore = useAuthStore()

const homePath = computed(() => (authStore.isAdmin ? '/admin' : '/'))
const homeLabel = computed(() => (authStore.isAdmin ? 'Back to Dashboard' : 'Back to Home'))

const goHome = () => {
    router.push(homePath.value)
}

const goBack = () => {
    if (window.history.length > 1) {
        router.back()
    } else {
        router.push(homePath.value)
    }
}
</script>

<template>
    <main class="not-found-page">
        <section class="not-found-card">
            <span class="error-code">404</span>
            <h1 class="title">Page not found</h1>
            <p class="description">
                The page you are looking for doesn't exist or has been moved.
            </p>

            <div class="actions">
                <Button
                    :label="homeLabel"
                    icon="pi pi-home"
                    @click="goHome"
                />
                <Button
                    label="Go Back"
                    icon="pi pi-arrow-left"
                    severity="secondary"
                    outlined
                    @click="goBack"
                />
            </div>
        </section>
    </main>
</template>

<style scoped>
.not-found-page {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1.5rem;
    background-color: #f8fafc;
}

.not-found-card {
    width: 100%;
    max-width: 26rem;
    padding: 2.5rem 2rem;
    text-align: center;
    background-color: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
}

.error-code {
    display: inline-block;
    font-size: 4rem;
    font-weight: 800;
    line-height: 1;
    letter-spacing: -0.04em;
    color: #10b981;
    margin-bottom: 1rem;
}

.title {
    margin: 0 0 0.625rem;
    font-size: 1.5rem;
    font-weight: 600;
    color: #0f172a;
}

.description {
    margin: 0 0 1.75rem;
    font-size: 0.9375rem;
    line-height: 1.6;
    color: #64748b;
}

.actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
    justify-content: center;
}

:deep(.p-button) {
    cursor: pointer;
}
</style>