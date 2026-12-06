<script setup lang="ts">
import { ref, reactive } from 'vue'
import { useRouter } from 'vue-router'
import InputText from 'primevue/inputtext'
import InputPassword from 'primevue/inputpassword'
import IconField from 'primevue/iconfield'
import InputIcon from 'primevue/inputicon'
import Button from 'primevue/button'
import Message from 'primevue/message'
import Eye from '@primeicons/vue/eye'
import EyeSlash from '@primeicons/vue/eye-slash'
import { useToastNotification } from '@/composables/useToastNotification'
import { useAuthStore } from '@/stores/authStore'
import type { TAdminLoginPayload } from '@/types/services/auth'

const router = useRouter()
const authStore = useAuthStore()
const { createSuccessToast, createErrorToast } = useToastNotification()

const isLoading = ref(false)
const isPasswordMasked = ref(true)

const form = reactive<TAdminLoginPayload>({
    username: '',
    password: ''
})

const errors = reactive({
    username: '',
    password: ''
})

const validateForm = (): boolean => {
    let isValid = true

    errors.username = ''
    errors.password = ''

    // Username Validation ('required', 'string', 'max:256')
    if (!form.username) {
        errors.username = 'Username is required'
        isValid = false
    } else if (form.username.length > 256) {
        errors.username = 'Username cannot exceed 256 characters'
        isValid = false
    }

    // Password Validation ('required', 'string', 'min:8', 'max:256')
    if (!form.password) {
        errors.password = 'Password is required'
        isValid = false
    } else if (form.password.length < 8) {
        errors.password = 'Password must be at least 8 characters'
        isValid = false
    } else if (form.password.length > 256) {
        errors.password = 'Password cannot exceed 256 characters'
        isValid = false
    }

    return isValid
}

const handleSignIn = async () => {
    if (validateForm()) {
        isLoading.value = true

        try {
            await authStore.adminLogin({
                username: form.username,
                password: form.password
            })

            createSuccessToast({
                description: 'Signed in as admin successfully.'
            })

            // HANDLE REDIRECT LOGIC
        } catch (error: any) {
            createErrorToast({
                description: error.message || 'Failed to sign in'
            })
        } finally {
            isLoading.value = false
        }
    }
}
</script>

<template>
    <div class="auth-container">
        <div class="auth-card">
            <!-- Header -->
            <div class="auth-header">
                <span class="admin-badge">Admin Portal</span>
                <h1 class="auth-title">Admin sign in</h1>
                <p class="auth-subtitle">Enter your administrator credentials to continue</p>
            </div>

            <!-- Form -->
            <form @submit.prevent="handleSignIn" class="auth-form" novalidate>
                <!-- Username Field -->
                <div class="field-wrapper">
                    <label for="username" class="field-label">Username</label>
                    <InputText
                        id="username"
                        v-model="form.username"
                        type="text"
                        placeholder="admin"
                        autocomplete="username"
                        :invalid="!!errors.username"
                        :disabled="isLoading"
                        maxlength="256"
                        fluid
                    />
                    <Transition name="fade">
                        <Message v-if="errors.username" severity="error" variant="simple" size="small" class="field-error">
                            {{ errors.username }}
                        </Message>
                    </Transition>
                </div>

                <!-- Password Field -->
                <div class="field-wrapper">
                    <label for="password" class="field-label">Password</label>
                    <IconField>
                        <InputPassword
                            id="password"
                            v-model="form.password"
                            :type="isPasswordMasked ? 'password' : 'text'"
                            placeholder="••••••••"
                            autocomplete="current-password"
                            :feedback="false"
                            :invalid="!!errors.password"
                            :disabled="isLoading"
                            maxlength="256"
                            fluid
                        />
                        <InputIcon class="password-toggle" @click="isPasswordMasked = !isPasswordMasked">
                            <Eye v-if="isPasswordMasked" />
                            <EyeSlash v-else />
                        </InputIcon>
                    </IconField>
                    <Transition name="fade">
                        <Message v-if="errors.password" severity="error" variant="simple" size="small" class="field-error">
                            {{ errors.password }}
                        </Message>
                    </Transition>
                </div>

                <!-- Submit Button -->
                <Button
                    type="submit"
                    label="Sign in"
                    :loading="isLoading"
                    fluid
                    class="auth-button"
                />
            </form>
        </div>
    </div>
</template>

<style scoped>
/* Page Layout */
.auth-container {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    padding: 1.5rem;
    box-sizing: border-box;
    background-color: #fafafa;
    color: #171717;
}

/* Card Styling */
.auth-card {
    width: 100%;
    max-width: 400px;
    padding: 2.5rem;
    background-color: #ffffff;
    border-radius: 16px;
    border: 1px solid #f0f0f0;
    box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.03), 0 2px 6px -1px rgba(0, 0, 0, 0.02);
}

/* Header */
.auth-header {
    margin-bottom: 2rem;
    text-align: left;
}

.admin-badge {
    display: inline-block;
    font-size: 0.6875rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #525252;
    background-color: #f5f5f5;
    border: 1px solid #e5e5e5;
    padding: 0.2rem 0.5rem;
    border-radius: 6px;
    margin-bottom: 0.75rem;
}

.auth-title {
    font-size: 1.5rem;
    font-weight: 600;
    letter-spacing: -0.02em;
    color: #0a0a0a;
    margin: 0 0 0.375rem 0;
}

.auth-subtitle {
    font-size: 0.875rem;
    color: #737373;
    margin: 0;
}

/* Form Layout */
.auth-form {
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
}

.field-wrapper {
    display: flex;
    flex-direction: column;
    gap: 0.375rem;
}

.field-label {
    font-size: 0.8125rem;
    font-weight: 500;
    color: #404040;
}

.field-error {
    margin-top: 0.125rem;
}

.password-toggle {
    cursor: pointer;
}

/* Button */
.auth-button {
    margin-top: 0.5rem;
    height: 42px;
    font-weight: 500;
    border-radius: 8px;
}

/* Animations */
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.15s ease, transform 0.15s ease;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
    transform: translateY(-2px);
}
</style>