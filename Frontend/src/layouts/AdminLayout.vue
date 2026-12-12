<script setup lang="ts">
import { computed, reactive, ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import Button from 'primevue/button'
import Panel from 'primevue/panel'
import UserIcon from '@primeicons/vue/user'
import ObjectsColumnIcon from '@primeicons/vue/objects-column'
import BoxIcon from '@primeicons/vue/box'
import SignOutIcon from '@primeicons/vue/sign-out'
import ChevronDownIcon from '@primeicons/vue/chevron-down'
import BarsIcon from '@primeicons/vue/bars'
import TimesIcon from '@primeicons/vue/times'
import { useAuthStore } from '@/stores/authStore'

const route = useRoute()
const router = useRouter()
const authStore = useAuthStore()

const isLoading = ref(false)
const isMobileMenuOpen = ref(false)

const adminName = computed(() => authStore.user?.name || 'Admin Username')

const menuSections = [
    {
        header: 'Management',
        items: [
            {
                label: 'Dashboard',
                icon: ObjectsColumnIcon,
                to: '/admin'
            },
            {
                label: 'Products',
                icon: BoxIcon,
                to: '/admin/products'
            }
        ]
    }
]

const collapsedSections = reactive<Record<string, boolean>>(
    Object.fromEntries(menuSections.map((section) => [section.header, false]))
)

const toggleSection = (header: string) => {
    collapsedSections[header] = !collapsedSections[header]
}

const toggleMobileMenu = () => {
    isMobileMenuOpen.value = !isMobileMenuOpen.value
}

// Tutup menu mobile otomatis saat berpindah halaman
watch(
    () => route.path,
    () => {
        isMobileMenuOpen.value = false
    }
)

const isActive = (path: string) => {
    if (path === '/admin') {
        return route.path === '/admin'
    }
    return route.path.startsWith(path)
}

const handleLogout = async () => {
    isLoading.value = true
    try {
        await authStore.logout()
        await router.replace('/admin/sign-in')
    } finally {
        isLoading.value = false
    }
}
</script>

<template>
    <div class="admin-layout">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h1 class="project-title">Project Testing</h1>

                <button
                    type="button"
                    class="mobile-menu-toggle"
                    :aria-expanded="isMobileMenuOpen"
                    aria-label="Toggle navigation menu"
                    @click="toggleMobileMenu"
                >
                    <TimesIcon v-if="isMobileMenuOpen" class="hamburger-icon" />
                    <BarsIcon v-else class="hamburger-icon" />
                </button>
            </div>

            <!-- Konten Sidebar (Navigasi + Profile + Logout) -->
            <div
                class="sidebar-body"
                :class="{ 'sidebar-body-open': isMobileMenuOpen }"
            >
                <nav class="sidebar-nav" aria-label="Admin navigation">
                    <Panel
                        v-for="section in menuSections"
                        :key="section.header"
                        v-model:collapsed="collapsedSections[section.header]"
                        toggleable
                        class="nav-panel"
                    >
                        <template #header>
                            <div
                                class="nav-header-trigger"
                                role="button"
                                tabindex="0"
                                :aria-expanded="!collapsedSections[section.header]"
                                @click="toggleSection(section.header)"
                                @keydown.enter.prevent="toggleSection(section.header)"
                                @keydown.space.prevent="toggleSection(section.header)"
                            >
                                <span class="nav-header-title">{{ section.header }}</span>
                            </div>
                        </template>

                        <template #toggleicon="{ collapsed }">
                            <ChevronDownIcon
                                class="nav-chevron"
                                :class="{ 'nav-chevron-collapsed': collapsed }"
                            />
                        </template>

                        <ul class="nav-list">
                            <li
                                v-for="item in section.items"
                                :key="item.to"
                            >
                                <RouterLink
                                    :to="item.to"
                                    class="nav-link"
                                    :class="{ 'nav-link-active': isActive(item.to) }"
                                >
                                    <component :is="item.icon" class="nav-icon" />
                                    <span>{{ item.label }}</span>
                                </RouterLink>
                            </li>
                        </ul>
                    </Panel>
                </nav>

                <!-- Profile Card Statis & Tombol Logout -->
                <div class="sidebar-footer">
                    <div class="profile-card">
                        <div class="avatar" aria-hidden="true">
                            <UserIcon class="avatar-icon" />
                        </div>
                        <div class="profile-info">
                            <span class="profile-name">{{ adminName }}</span>
                            <span class="profile-role">Administrator</span>
                        </div>
                    </div>

                    <Button
                        label="Logout"
                        severity="danger"
                        class="logout-button"
                        :loading="isLoading"
                        @click="handleLogout"
                    >
                        <template #icon>
                            <SignOutIcon class="logout-icon" />
                        </template>
                    </Button>
                </div>
            </div>
        </aside>

        <div class="main-wrapper">
            <main class="main-content">
                <slot />
            </main>
        </div>
    </div>
</template>

<style scoped>
.admin-layout {
    min-height: 100vh;
    display: flex;
    background-color: #f1f5f9;
}

.sidebar {
    width: 16.5rem;
    height: 100vh;
    position: sticky;
    top: 0;
    z-index: 40;
    flex-shrink: 0;
    display: flex;
    flex-direction: column;
    background-color: #059669;
    color: #ffffff;
}

.sidebar-header {
    padding: 1.25rem;
    border-bottom: 1px solid #10b981;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.project-title {
    margin: 0;
    font-size: 1.125rem;
    font-weight: 700;
    color: #ffffff;
}

.mobile-menu-toggle {
    display: none;
    align-items: center;
    justify-content: center;
    width: 2.25rem;
    height: 2.25rem;
    padding: 0;
    background-color: #047857;
    border: 1px solid #10b981;
    border-radius: 8px;
    color: #ffffff;
    cursor: pointer;
    transition: background-color 0.15s ease;
}

.mobile-menu-toggle:hover {
    background-color: #065f46;
}

.hamburger-icon {
    width: 1.125rem;
    height: 1.125rem;
}

.sidebar-body {
    flex: 1;
    min-height: 0;
    display: flex;
    flex-direction: column;
}

.sidebar-nav {
    flex: 1;
    min-height: 0;
    padding: 1rem 0.875rem;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.nav-panel {
    border: none;
    background: transparent;
}

:deep(.nav-panel .p-panel-header) {
    padding: 0.25rem 0.5rem;
    background: transparent;
    border: none;
    border-radius: 6px;
    transition: background-color 0.15s ease;
}

:deep(.nav-panel .p-panel-header:hover) {
    background-color: #047857;
}

.nav-header-trigger {
    flex: 1;
    display: flex;
    align-items: center;
    padding: 0.25rem 0.125rem;
    cursor: pointer;
    user-select: none;
}

.nav-header-title {
    font-size: 0.6875rem;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: #a7f3d0;
}

:deep(.nav-panel .p-panel-header:hover) .nav-header-title {
    color: #ffffff;
}

:deep(.nav-panel .p-panel-toggle-button) {
    width: 1.5rem;
    height: 1.5rem;
    color: #a7f3d0;
    cursor: pointer;
}

:deep(.nav-panel .p-panel-toggle-button:hover) {
    background-color: transparent;
    color: #ffffff;
}

:deep(.nav-panel .p-panel-content) {
    padding: 0.375rem 0 0;
    background: transparent;
    border: none;
}

.nav-chevron {
    width: 0.875rem;
    height: 0.875rem;
    transition: transform 0.2s ease;
}

.nav-chevron-collapsed {
    transform: rotate(-90deg);
}

.nav-list {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.nav-link {
    display: flex;
    align-items: center;
    gap: 0.625rem;
    padding: 0.625rem 0.75rem;
    border-radius: 8px;
    font-size: 0.875rem;
    font-weight: 500;
    color: #ecfdf5;
    text-decoration: none;
    transition: background-color 0.15s ease, color 0.15s ease;
}

.nav-icon {
    width: 1.125rem;
    height: 1.125rem;
    flex-shrink: 0;
    color: #a7f3d0;
}

.nav-link:hover {
    background-color: #047857;
    color: #ffffff;
}

.nav-link:hover .nav-icon {
    color: #ffffff;
}

.nav-link-active {
    background-color: #064e3b;
    color: #ffffff;
    font-weight: 600;
}

.nav-link-active .nav-icon {
    color: #ffffff;
}

.nav-link-active:hover {
    background-color: #064e3b;
    color: #ffffff;
}

.sidebar-footer {
    padding: 1rem 1.25rem;
    border-top: 1px solid #10b981;
    flex-shrink: 0;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.profile-card {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.625rem 0.75rem;
    background-color: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    cursor: default;
    user-select: none;
}

.avatar {
    width: 2.375rem;
    height: 2.375rem;
    border-radius: 50%;
    background-color: #e2e8f0;
    color: #475569;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.avatar-icon {
    width: 1.125rem;
    height: 1.125rem;
}

.profile-info {
    min-width: 0;
    display: flex;
    flex-direction: column;
}

.profile-name {
    font-size: 0.875rem;
    font-weight: 600;
    color: #1e293b;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.profile-role {
    font-size: 0.75rem;
    color: #64748b;
}

.logout-button {
    width: 100%;
    cursor: pointer;
}

.logout-icon {
    width: 1rem;
    height: 1rem;
}

.main-wrapper {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
    background-color: #f1f5f9;
}

.main-content {
    flex: 1;
    padding: 1rem 1.75rem;
    background-color: #f1f5f9;
}

@media (max-width: 768px) {
    .admin-layout {
        flex-direction: column;
    }

    .sidebar {
        width: 100%;
        height: auto;
        position: sticky;
        top: 0;
    }

    .sidebar-header {
        padding: 0.875rem 1.25rem;
    }

    .mobile-menu-toggle {
        display: flex;
    }

    .sidebar-body {
        display: none;
        max-height: calc(100vh - 3.875rem);
        background-color: #059669;
        border-bottom: 1px solid #10b981;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }

    .sidebar-body.sidebar-body-open {
        display: flex;
    }

    .main-content {
        padding: 1.25rem;
    }
}
</style>