<template>
    <button type="button" class="dropdown-item" role="menuitem">
        <slot />
    </button>
</template>

<style scoped>
.dropdown-item {
    display: flex;
    align-items: center;
}

.dropdown-item:hover,
.dropdown-item:focus,
.dropdown-item.active,
.dropdown-item:active {
    color: var(--app-text);
    background-color: var(--app-hover);
}

.dropdown-item.active {
    color: var(--app-accent);
    font-weight: 600;
    background-color: rgba(15, 118, 110, 0.1);
}
</style>
