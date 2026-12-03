<script setup>
import { onMounted, onUnmounted, ref } from 'vue'

const open = ref(false)
const nav = ref(null)
const isMobile = ref(false)
let mobileQuery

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
    <nav
        ref="nav"
        class="navbar navbar-expand-lg navbar-light bg-light border-bottom app-nav"
    >
        <div class="container py-2">
            <a href="#" class="navbar-brand" @click="close">
                <span>Toedoe</span>
                <strong>List</strong>
            </a>
            <button
                class="navbar-toggler"
                :class="{ 'is-open': open }"
                type="button"
                :aria-expanded="open ? 'true' : 'false'"
                aria-controls="navbarNav"
                :aria-label="open ? 'Close menu' : 'Open menu'"
                @click="toggle"
            >
                <span class="toggler-bars" aria-hidden="true">
                    <span></span>
                    <span></span>
                    <span></span>
                </span>
            </button>
            <div
                id="navbarNav"
                class="navbar-collapse"
                :class="{ show: open }"
                :inert="isMobile && !open"
            >
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a href="#" class="nav-link" @click="close">Tasks</a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" @click="close">Summary</a>
                    </li>
                </ul>
                <ul class="navbar-nav nav-auth ms-auto">
                    <li class="nav-item">
                        <a href="#" class="btn btn-outline-secondary" @click="close"
                            >Login</a
                        >
                    </li>
                    <li class="nav-item">
                        <a href="#" class="btn btn-danger" @click="close">Register</a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="btn btn-outline-secondary" @click="close"
                            >Logout</a
                        >
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</template>

<style scoped>
.navbar-toggler {
    width: 44px;
    height: 44px;
    padding: 0;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.navbar-toggler:focus-visible {
    box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.35);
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
    background: #212529;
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

@media (max-width: 991.98px) {
    .app-nav {
        position: relative;
        z-index: 1030;
    }

    .app-nav .container {
        position: relative;
    }

    .navbar-collapse {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 0.15rem;
        position: absolute;
        top: calc(100% - 0.15rem);
        left: auto;
        right: 0.75rem;
        width: 12.5rem;
        z-index: 30;
        margin: 0;
        padding: 0 0.25rem;
        background: #fff;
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
        border-color: #e5e7eb;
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
        border-radius: 8px;
        color: #111827;
        font-size: 0.9rem;
        font-weight: 500;
        line-height: 1.3;
    }

    .app-nav .navbar-nav .nav-link:hover,
    .app-nav .navbar-nav .nav-link:focus-visible {
        background: #f3f4f6;
        color: #111827;
    }

    .nav-auth {
        margin: 0.25rem 0 0;
        padding-top: 0.4rem;
        border-top: 1px solid #e5e7eb;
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
}

@media (min-width: 992px) {
    .navbar-toggler {
        display: none;
    }

    .navbar-collapse {
        display: flex !important;
        align-items: center;
    }
}
</style>
