<script setup lang="ts">
import { computed, ref } from 'vue'
import { useRouter } from 'vue-router'
import Button from 'primevue/button'
import Popover from 'primevue/popover'
import ShoppingCartIcon from '@primeicons/vue/shopping-cart'
import UserIcon from '@primeicons/vue/user'
import ChevronDownIcon from '@primeicons/vue/chevron-down'
import ReceiptIcon from '@primeicons/vue/receipt'
import CogIcon from '@primeicons/vue/cog'
import SignOutIcon from '@primeicons/vue/sign-out'
import { useAuthStore } from '@/stores/authStore'

const router = useRouter()
const authStore = useAuthStore()

const profilePopoverRef = ref<InstanceType<typeof Popover> | null>(null)
const isLoading = ref(false)

// Dummy badge count (tampilan UI tanpa integrasi backend)
const cartBadgeCount = ref(3)

const isLoggedIn = computed(() => authStore.isCustomer)
const customerName = computed(() => authStore.user?.name || 'Customer Name')

const toggleProfileMenu = (event: Event) => {
    profilePopoverRef.value?.toggle(event)
}

const closeProfileMenu = () => {
    profilePopoverRef.value?.hide()
}

const handleLogout = async () => {
    if (isLoading.value) return
    isLoading.value = true
    try {
        await authStore.logout()
        closeProfileMenu()
        await router.replace('/')
    } finally {
        isLoading.value = false
    }
}
</script>

<template>
    <div class="customer-layout">
        <header class="navbar">
            <div class="navbar-container">
                <!-- Kiri: Title Project -->
                <RouterLink to="/" class="brand-link">
                    <span class="brand-title">Project Testing</span>
                </RouterLink>

                <!-- Kanan: Shopping Cart + Auth / Profile Dropdown -->
                <div class="navbar-actions">
                    <!-- Shopping Cart & Badge (Selalu tampil & bisa diakses tanpa login) -->
                    <RouterLink
                        to="/cart"
                        class="cart-button"
                        aria-label="Shopping cart"
                    >
                        <ShoppingCartIcon class="cart-icon" />
                        <span v-if="cartBadgeCount > 0" class="cart-badge">
                            {{ cartBadgeCount > 99 ? '99+' : cartBadgeCount }}
                        </span>
                    </RouterLink>

                    <span class="action-divider" aria-hidden="true"></span>

                    <!-- Kondisi Sesudah Login: Profile & Name + Dropdown -->
                    <template v-if="isLoggedIn">
                        <button
                            type="button"
                            class="profile-trigger"
                            aria-haspopup="true"
                            aria-controls="customer-profile-menu"
                            @click="toggleProfileMenu"
                        >
                            <span class="profile-avatar" aria-hidden="true">
                                <UserIcon class="profile-avatar-icon" />
                            </span>
                            <span class="profile-name">{{ customerName }}</span>
                            <ChevronDownIcon class="profile-chevron" />
                        </button>

                        <Popover
                            id="customer-profile-menu"
                            ref="profilePopoverRef"
                            class="profile-popover"
                        >
                            <ul class="dropdown-menu-list" role="menu">
                                <li role="none">
                                    <RouterLink
                                        to="/orders"
                                        role="menuitem"
                                        class="dropdown-item-link"
                                        @click="closeProfileMenu"
                                    >
                                        <ReceiptIcon class="dropdown-item-icon" />
                                        <span>History Transaksi</span>
                                    </RouterLink>
                                </li>
                                <li role="none">
                                    <RouterLink
                                        to="/profile"
                                        role="menuitem"
                                        class="dropdown-item-link"
                                        @click="closeProfileMenu"
                                    >
                                        <CogIcon class="dropdown-item-icon" />
                                        <span>Setting Profile</span>
                                    </RouterLink>
                                </li>
                                <li class="dropdown-separator" role="separator"></li>
                                <li role="none">
                                    <button
                                        type="button"
                                        role="menuitem"
                                        class="dropdown-item-link dropdown-item-danger"
                                        :disabled="isLoading"
                                        @click="handleLogout"
                                    >
                                        <SignOutIcon class="dropdown-item-icon" />
                                        <span>{{ isLoading ? 'Logging out...' : 'Logout' }}</span>
                                    </button>
                                </li>
                            </ul>
                        </Popover>
                    </template>

                    <!-- Kondisi Sebelum Login (Guest) -->
                    <template v-else>
                        <div class="guest-auth-actions">
                            <RouterLink to="/sign-in" class="signin-link">
                                Sign In
                            </RouterLink>
                            <Button
                                label="Sign Up"
                                size="small"
                                class="signup-button"
                                @click="router.push('/sign-up')"
                            />
                        </div>
                    </template>
                </div>
            </div>
        </header>

        <main class="main-content">
            <div class="content-container">
                <slot>
                    <RouterView />
                </slot>
            </div>
        </main>
    </div>
</template>

<style scoped>
.customer-layout {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    background-color: #f1f5f9;
}

.navbar {
    position: sticky;
    top: 0;
    z-index: 40;
    height: 4rem;
    background-color: #ffffff;
    border-bottom: 1px solid #e2e8f0;
}

.navbar-container {
    max-width: 1200px;
    height: 100%;
    margin: 0 auto;
    padding: 0 1.5rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
}

.brand-link {
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    flex-shrink: 0;
}

.brand-title {
    font-size: 1.125rem;
    font-weight: 700;
    color: #059669;
    letter-spacing: -0.01em;
}

.navbar-actions {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.cart-button {
    position: relative;
    width: 2.5rem;
    height: 2.5rem;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #334155;
    background-color: #f8fafc;
    border: 1px solid #e2e8f0;
    text-decoration: none;
    flex-shrink: 0;
    transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
}

.cart-button:hover {
    background-color: #ecfdf5;
    border-color: #a7f3d0;
    color: #059669;
}

.cart-icon {
    width: 1.125rem;
    height: 1.125rem;
}

.cart-badge {
    position: absolute;
    top: -0.375rem;
    right: -0.375rem;
    min-width: 1.25rem;
    height: 1.25rem;
    padding: 0 0.3125rem;
    border-radius: 9999px;
    background-color: #059669;
    color: #ffffff;
    font-size: 0.6875rem;
    font-weight: 700;
    line-height: 1.25rem;
    text-align: center;
    border: 2px solid #ffffff;
}

.action-divider {
    width: 1px;
    height: 1.5rem;
    background-color: #e2e8f0;
    flex-shrink: 0;
}

.profile-trigger {
    display: inline-flex;
    align-items: center;
    gap: 0.625rem;
    padding: 0.375rem 0.625rem 0.375rem 0.375rem;
    background-color: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 9999px;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease;
}

.profile-trigger:hover {
    background-color: #f1f5f9;
    border-color: #cbd5e1;
}

.profile-avatar {
    width: 1.875rem;
    height: 1.875rem;
    border-radius: 50%;
    background-color: #d1fae5;
    color: #059669;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.profile-avatar-icon {
    width: 0.9375rem;
    height: 0.9375rem;
}

.profile-name {
    max-width: 9.5rem;
    font-size: 0.875rem;
    font-weight: 600;
    color: #1e293b;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.profile-chevron {
    width: 0.875rem;
    height: 0.875rem;
    color: #64748b;
    flex-shrink: 0;
}

.dropdown-menu-list {
    list-style: none;
    margin: 0;
    padding: 0.25rem;
    min-width: 11.5rem;
    display: flex;
    flex-direction: column;
    gap: 0.125rem;
}

.dropdown-item-link {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 0.625rem;
    padding: 0.5625rem 0.75rem;
    border: none;
    border-radius: 6px;
    background: transparent;
    font-size: 0.875rem;
    font-weight: 500;
    color: #1e293b;
    text-decoration: none;
    text-align: left;
    cursor: pointer;
    transition: background-color 0.15s ease, color 0.15s ease;
}

.dropdown-item-link:hover:not(:disabled) {
    background-color: #f1f5f9;
    color: #059669;
}

.dropdown-item-link:hover:not(:disabled) .dropdown-item-icon {
    color: #059669;
}

.dropdown-item-link:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.dropdown-item-icon {
    width: 1rem;
    height: 1rem;
    color: #64748b;
    flex-shrink: 0;
    transition: color 0.15s ease;
}

.dropdown-item-danger {
    color: #dc2626;
}

.dropdown-item-danger .dropdown-item-icon {
    color: #dc2626;
}

.dropdown-item-danger:hover:not(:disabled) {
    background-color: #fef2f2;
    color: #dc2626;
}

.dropdown-item-danger:hover:not(:disabled) .dropdown-item-icon {
    color: #dc2626;
}

.dropdown-separator {
    height: 1px;
    margin: 0.25rem 0;
    background-color: #e2e8f0;
}

.guest-auth-actions {
    display: flex;
    align-items: center;
    gap: 0.625rem;
}

.signin-link {
    font-size: 0.875rem;
    font-weight: 600;
    color: #334155;
    text-decoration: none;
    padding: 0.375rem 0.5rem;
    border-radius: 6px;
    white-space: nowrap;
    transition: color 0.15s ease, background-color 0.15s ease;
}

.signin-link:hover {
    color: #059669;
    background-color: #ecfdf5;
}

.signup-button {
    cursor: pointer;
    white-space: nowrap;
}

.main-content {
    flex: 1;
    padding: 1rem 0;
}

.content-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 1.5rem;
}

@media (max-width: 640px) {
    .navbar-container,
    .content-container {
        padding: 0 1rem;
    }

    .navbar-actions {
        gap: 0.5rem;
    }

    .profile-name {
        display: none;
    }

    .profile-trigger {
        padding: 0.25rem 0.5rem 0.25rem 0.25rem;
        gap: 0.375rem;
    }
}
</style>