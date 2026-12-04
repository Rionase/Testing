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
import { isValidEmail } from '@/utils/validation'
import { useToastNotification } from '@/composables/useToastNotification'
import type { TRegisterPayload } from '@/types/services/auth'
import { useAuthStore } from '@/stores/authStore'
import { googleTokenLogin } from 'vue3-google-login'
import googleIcon from '@/assets/icons/google.svg'

const router = useRouter()
const authStore = useAuthStore()
const { createSuccessToast, createErrorToast } = useToastNotification()

const isLoading = ref(false)
const isPasswordMasked = ref(true)
const isConfirmPasswordMasked = ref(true)

const form = reactive<TRegisterPayload>({
    email: '',
    password: '',
    confirm_password: ''
})

const errors = reactive({
    email: '',
    password: '',
    confirm_password: ''
})

const validateForm = (): boolean => {
    let isValid = true

    errors.email = ''
    errors.password = ''
    errors.confirm_password = ''

    // Email Validation
    if (!form.email) {
        errors.email = 'Email address is required'
        isValid = false
    } else if (!isValidEmail(form.email)) {
        errors.email = 'Please enter a valid email address'
        isValid = false
    } else if (form.email.length > 256) {
        errors.email = 'Email cannot exceed 256 characters'
        isValid = false
    }

    // Password Validation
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

    // Confirm Password Validation
    if (!form.confirm_password) {
        errors.confirm_password = 'Confirm password is required'
        isValid = false
    } else if (form.confirm_password !== form.password) {
        errors.confirm_password = 'Password confirmation does not match'
        isValid = false
    }

    return isValid
}

const handleRegister = async () => {
    if (validateForm()) {
        isLoading.value = true

        try {
            await authStore.register({
                email: form.email,
                password: form.password,
                confirm_password: form.confirm_password
            })

            createSuccessToast({
                description: 'Account created successfully.'
            })

            // HANDLE REDIRECT LOGIC
        } catch (error: any) {
            createErrorToast({
                description: error.message || 'Failed to sign up account'
            })
        } finally {
            isLoading.value = false
        }
    }
}

const handleGoogleOauth = async () => {
    isLoading.value = true
    try {
        const response = await googleTokenLogin()
        await authStore.googleAuth({
            access_token: response.access_token
        })

        createSuccessToast({
            description: 'Login Successfully.'
        })

        // HANDLE REDIRECT LOGIC
    } catch (error: any) {
        createErrorToast({
            description: error.message || 'Failed to sign in with Google'
        })
    } finally {
        isLoading.value = false
    }
}
</script>

<template>
    <div class="auth-container">
        <div class="auth-card">
            <!-- Header -->
            <div class="auth-header">
                <h1 class="auth-title">Create an account</h1>
                <p class="auth-subtitle">Enter your details to get started</p>
            </div>

            <!-- Form -->
            <form @submit.prevent="handleRegister" class="auth-form" novalidate>
                <!-- Email Field -->
                <div class="field-wrapper">
                    <label for="email" class="field-label">Email</label>
                    <InputText
                        id="email"
                        v-model="form.email"
                        type="email"
                        placeholder="email@gmail.com"
                        :invalid="!!errors.email"
                        :disabled="isLoading"
                        maxlength="256"
                        fluid
                    />
                    <Transition name="fade">
                        <Message v-if="errors.email" severity="error" variant="simple" size="small" class="field-error">
                            {{ errors.email }}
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
                            :feedback="false"
                            :invalid="!!errors.password"
                            :disabled="isLoading"
                            maxlength="256"
                            fluid
                            class="custom-password"
                        />
                        <InputIcon class="cursor-pointer" @click="isPasswordMasked = !isPasswordMasked">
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

                <!-- Confirm Password Field -->
                <div class="field-wrapper">
                    <label for="confirm_password" class="field-label">Confirm Password</label>
                    <IconField>
                        <InputPassword
                            id="confirm_password"
                            v-model="form.confirm_password"
                            :type="isConfirmPasswordMasked ? 'password' : 'text'"
                            placeholder="••••••••"
                            :feedback="false"
                            :invalid="!!errors.confirm_password"
                            :disabled="isLoading"
                            maxlength="256"
                            fluid
                            class="custom-password"
                        />
                        <InputIcon class="cursor-pointer" @click="isConfirmPasswordMasked = !isConfirmPasswordMasked">
                            <Eye v-if="isConfirmPasswordMasked" />
                            <EyeSlash v-else />
                        </InputIcon>
                    </IconField>
                    <Transition name="fade">
                        <Message v-if="errors.confirm_password" severity="error" variant="simple" size="small" class="field-error">
                            {{ errors.confirm_password }}
                        </Message>
                    </Transition>
                </div>

                <!-- Submit Button -->
                <Button
                    type="submit"
                    label="Sign up"
                    :loading="isLoading"
                    fluid
                    class="auth-button"
                />

                <!-- Divider -->
                <div class="auth-divider">
                    <span>or</span>
                </div>

                <!-- Google OAuth Button -->
                <Button
                    type="button"
                    severity="secondary"
                    outlined
                    fluid
                    :disabled="isLoading"
                    class="auth-button google-button"
                    @click="handleGoogleOauth"
                >
                    <img :src="googleIcon" alt="" class="google-icon" aria-hidden="true" />
                    <span>Continue with Google</span>
                </Button>

                <!-- Login Link -->
                <div class="auth-footer">
                    <span class="footer-text">Already have an account?</span>
                    <router-link :to="{ name: 'sign-in' }" class="footer-link">Sign In</router-link>
                </div>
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

/* Button & Component Specifics */
.custom-password {
    width: 100%;
}

.auth-button {
    margin-top: 0.5rem;
    height: 42px;
    font-weight: 500;
    border-radius: 8px;
}

.google-button {
    margin-top: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.625rem;
    color: #171717;
    border-color: #e5e5e5;
}

.google-button:hover {
    background-color: #fafafa;
    border-color: #d4d4d4;
}

.google-icon {
    width: 18px;
    height: 18px;
    flex-shrink: 0;
}

/* Divider */
.auth-divider {
    display: flex;
    align-items: center;
    text-align: center;
    color: #a3a3a3;
    font-size: 0.75rem;
    text-transform: lowercase;
}

.auth-divider::before,
.auth-divider::after {
    content: '';
    flex: 1;
    border-bottom: 1px solid #f0f0f0;
}

.auth-divider span {
    padding: 0 0.75rem;
}

/* Footer Link */
.auth-footer {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 0.375rem;
    margin-top: 0.5rem;
    font-size: 0.875rem;
}

.footer-text {
    color: #737373;
}

.footer-link {
    color: #0a0a0a;
    font-weight: 500;
    text-decoration: none;
}

.footer-link:hover {
    text-decoration: underline;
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