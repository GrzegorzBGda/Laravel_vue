<script setup>
defineProps({
    tag: {
        type: String,
        default: 'button',
    },
});
</script>

<template>
    <component :is="tag" class="dropdown-toggle">
        <slot />
    </component>
</template>
