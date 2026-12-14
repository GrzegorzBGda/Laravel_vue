<script setup>
import { onMounted, onUnmounted, ref } from 'vue'
import { useRouter } from "vue-router";
import { useAuthStore } from "../stores/auth";

const open = ref(false)
const nav = ref(null)
const isMobile = ref(false)
let mobileQuery

const router = useRouter()
const store = useAuthStore()

const logout = async () => {
    await store.handleLogout()
    close()
    router.push({ name: 'login' })
}

function syncViewport() {
    isMobile.value = mobileQuery.matches
    if (!isMobile.value) {
        open.value = false
    }
}

function toggle() {
    open.value = !open.value
}

function close() {
    open.value = false
}

function onKeydown(event) {
    if (event.key === 'Escape') {
        close()
    }
}

function onPointerDown(event) {
    if (open.value && nav.value && !nav.value.contains(event.target)) {
        close()
    }
}

onMounted(() => {
    mobileQuery = window.matchMedia('(max-width: 991.98px)')
    syncViewport()
    mobileQuery.addEventListener('change', syncViewport)
    document.addEventListener('keydown', onKeydown)
    document.addEventListener('pointerdown', onPointerDown)
})

onUnmounted(() => {
    mobileQuery?.removeEventListener('change', syncViewport)
    document.removeEventListener('keydown', onKeydown)
    document.removeEventListener('pointerdown', onPointerDown)
})


</script>

<template>
    <nav ref="nav" class="navbar navbar-expand-lg navbar-light app-nav">
        <div class="container">
            <router-link :to="{ name: 'tasks' }" class="navbar-brand" @click="close">
                <span class="brand-mark" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        viewBox="0 0 16 16">
                        <path
                            d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z" />
                    </svg>
                </span>
                <span class="brand-name"><span>Toedoe</span><strong>List</strong></span>
            </router-link>
            <button class="navbar-toggler" :class="{ 'is-open': open }" type="button"
                :aria-expanded="open ? 'true' : 'false'" aria-controls="navbarNav"
                :aria-label="open ? 'Close menu' : 'Open menu'" @click="toggle">
                <span class="toggler-bars" aria-hidden="true">
                    <span></span>
                    <span></span>
                    <span></span>
                </span>
            </button>
            <div id="navbarNav" class="navbar-collapse" :class="{ show: open }" :inert="isMobile && !open">
                <ul class="navbar-nav">
                    <template v-if="store.isLoggedIn">
                        <li class="nav-item">
                            <router-link :to="{ name: 'tasks' }" class="nav-link" active-class="active"
                                @click="close">Tasks</router-link>
                        </li>
                        <li class="nav-item">
                            <router-link :to="{ name: 'summary' }" class="nav-link" active-class="active"
                                @click="close">Summary</router-link>
                        </li>
                    </template>
                </ul>
                <ul class="navbar-nav nav-auth ms-auto">
                    <template v-if="!store.isLoggedIn">
                        <li class="nav-item">
                            <router-link :to="{ name: 'login' }" class="btn btn-outline-secondary"
                                @click="close">Login</router-link>
                        </li>
                        <li class="nav-item">
                            <router-link :to="{ name: 'register' }" class="btn btn-primary"
                                @click="close">Register</router-link>
                        </li>
                    </template>
                    <template v-else>
                        <li class="nav-item user-menu">
                            <button type="button" class="user-name" aria-haspopup="menu">
                                <span class="user-name-text">{{ store.user.name }}</span>
                                <span class="user-caret" aria-hidden="true"></span>
                            </button>
                            <div class="user-dropdown" role="menu">
                                <button type="button" class="user-dropdown-item" role="menuitem" @click="logout">
                                    Logout
                                </button>
                            </div>
                        </li>
                        <li class="nav-item user-account">
                            <span class="user-account-name">{{ store.user.name }}</span>
                            <button type="button" class="btn btn-outline-secondary" @click="logout">Logout</button>
                        </li>
                    </template>
                </ul>
            </div>
        </div>
    </nav>
</template>

<style scoped>
.app-nav {
    position: sticky;
    top: 0;
    z-index: 1030;
    flex: none;
    background: var(--app-surface);
    border-bottom: 1px solid var(--app-border);
}

.app-nav .container {
    min-height: 44px;
}

.navbar-brand {
    display: inline-flex;
    align-items: center;
    gap: 0.55rem;
    margin-right: 1.25rem;
    padding: 0;
    color: var(--app-text);
    font-size: 1.125rem;
    letter-spacing: -0.01em;
    border-radius: 8px;
}

.navbar-brand strong {
    font-weight: 700;
}

.navbar-brand:focus-visible {
    outline: 0;
    box-shadow: 0 0 0 3px var(--app-accent-ring);
}

.brand-mark {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 1.75rem;
    height: 1.75rem;
    color: #fff;
    background: var(--app-accent);
    border-radius: 8px;
}

.app-nav .navbar-nav .nav-link {
    padding: 0.4rem 0.75rem;
    color: var(--app-muted);
    font-size: 0.9375rem;
    font-weight: 500;
    border-radius: 8px;
    transition:
        color 0.15s ease,
        background-color 0.15s ease;
}

.app-nav .navbar-nav .nav-link:hover {
    color: var(--app-text);
    background: var(--app-hover);
}

.app-nav .navbar-nav .nav-link:focus-visible {
    color: var(--app-text);
    outline: 0;
    box-shadow: 0 0 0 3px var(--app-accent-ring);
}

.app-nav .navbar-nav .nav-link.active {
    color: var(--app-text);
    background: var(--app-hover);
}

.navbar-toggler {
    width: 44px;
    height: 44px;
    padding: 0;
    border-color: var(--app-border);
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.navbar-toggler:focus {
    box-shadow: none;
}

.navbar-toggler:focus-visible {
    box-shadow: 0 0 0 3px var(--app-accent-ring);
}

.toggler-bars {
    position: relative;
    display: block;
    width: 18px;
    height: 14px;
}

.toggler-bars span {
    position: absolute;
    left: 0;
    width: 100%;
    height: 2px;
    border-radius: 1px;
    background: var(--app-text);
    transition:
        transform 0.2s ease,
        opacity 0.2s ease,
        top 0.2s ease;
}

.toggler-bars span:nth-child(1) {
    top: 0;
}

.toggler-bars span:nth-child(2) {
    top: 6px;
}

.toggler-bars span:nth-child(3) {
    top: 12px;
}

.navbar-toggler.is-open .toggler-bars span:nth-child(1) {
    top: 6px;
    transform: rotate(45deg);
}

.navbar-toggler.is-open .toggler-bars span:nth-child(2) {
    opacity: 0;
}

.navbar-toggler.is-open .toggler-bars span:nth-child(3) {
    top: 6px;
    transform: rotate(-45deg);
}

.nav-auth .btn {
    margin-left: 0.5rem;
}

.user-menu {
    position: relative;
}

.user-account {
    display: none;
}

.user-name {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    max-width: 12rem;
    margin-left: 0.5rem;
    padding: 0.4rem 0.75rem;
    border: 0;
    border-radius: 8px;
    background: transparent;
    color: var(--app-text);
    font-size: 0.9375rem;
    font-weight: 600;
    line-height: 1.3;
}

.user-name:hover,
.user-menu:hover .user-name,
.user-name:focus-visible {
    background: var(--app-hover);
}

.user-name:focus-visible {
    outline: 0;
    box-shadow: 0 0 0 3px var(--app-accent-ring);
}

.user-name-text {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.user-caret {
    flex: none;
    width: 0.4rem;
    height: 0.4rem;
    border-right: 1.5px solid currentColor;
    border-bottom: 1.5px solid currentColor;
    transform: translateY(-1px) rotate(45deg);
    opacity: 0.55;
}

.user-dropdown {
    display: none;
    position: absolute;
    z-index: 40;
    top: 100%;
    right: 0;
    min-width: 9.5rem;
    padding-top: 0.4rem;
}

.user-menu:hover .user-dropdown,
.user-menu:focus-within .user-dropdown {
    display: block;
}

.user-dropdown-item {
    display: flex;
    width: 100%;
    padding: 0.5rem 0.75rem;
    border: 1px solid var(--app-border);
    border-radius: 8px;
    background: var(--app-surface);
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.12);
    color: var(--app-danger);
    font-size: 0.9rem;
    font-weight: 500;
    text-align: left;
}

.user-dropdown-item:hover,
.user-dropdown-item:focus-visible {
    background: var(--app-danger-soft);
    outline: 0;
}

@media (max-width: 991.98px) {
    .app-nav .container {
        position: relative;
    }

    .navbar-collapse {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 0.15rem;
        position: absolute;
        top: calc(100% + 0.4rem);
        left: auto;
        right: 0.75rem;
        width: 12.5rem;
        z-index: 30;
        margin: 0;
        padding: 0 0.25rem;
        background: var(--app-surface);
        border: 1px solid transparent;
        border-radius: 10px;
        box-shadow: none;
        max-height: 0;
        opacity: 0;
        overflow: hidden;
        pointer-events: none;
        transform: translateY(-6px);
        transition:
            max-height 0.25s ease,
            opacity 0.2s ease,
            transform 0.2s ease,
            padding 0.2s ease;
    }

    .navbar-collapse.show {
        max-height: 320px;
        opacity: 1;
        padding: 0.45rem;
        border-color: var(--app-border);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.12);
        pointer-events: auto;
        transform: translateY(0);
    }

    .navbar-nav {
        width: 100%;
        gap: 0.15rem;
    }

    .app-nav .navbar-nav .nav-link {
        min-height: 0;
        padding: 0.45rem 0.65rem;
        color: var(--app-text);
        font-size: 0.9rem;
        line-height: 1.3;
    }

    .nav-auth {
        margin: 0.25rem 0 0;
        padding-top: 0.4rem;
        border-top: 1px solid var(--app-border);
        gap: 0.35rem;
    }

    .nav-auth .nav-item {
        width: 100%;
    }

    .nav-auth .btn {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        min-height: 0;
        margin: 0;
        padding: 0.4rem 0.55rem;
        font-size: 0.85rem;
        line-height: 1.3;
        border-radius: 8px;
    }

    .user-menu {
        display: none;
    }

    .user-account {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 0.35rem;
    }

    .user-account-name {
        padding: 0.15rem 0.55rem 0;
        overflow: hidden;
        color: var(--app-text);
        font-size: 0.9rem;
        font-weight: 600;
        line-height: 1.3;
        text-align: center;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
}

@media (min-width: 992px) {
    .navbar-toggler {
        display: none;
    }

    .navbar-collapse {
        display: flex !important;
        align-items: center;
    }

    .navbar-nav {
        gap: 0.25rem;
    }
}
</style>
