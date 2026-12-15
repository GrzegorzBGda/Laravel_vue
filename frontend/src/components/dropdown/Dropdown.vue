<script setup>
import { onBeforeUnmount, onMounted, ref } from 'vue';

const open = ref(false);
const root = ref(null);

const toggle = () => {
    open.value = !open.value;
};

const close = () => {
    open.value = false;
};

const onDocumentClick = (event) => {
    if (!root.value?.contains(event.target)) {
        close();
    }
};

const onKeydown = (event) => {
    if (event.key === 'Escape') {
        close();
    }
};

onMounted(() => {
    document.addEventListener('click', onDocumentClick);
    document.addEventListener('keydown', onKeydown);
});

onBeforeUnmount(() => {
    document.removeEventListener('click', onDocumentClick);
    document.removeEventListener('keydown', onKeydown);
});
</script>

<template>
    <div ref="root" class="dropdown">
        <slot
            name="trigger"
            :toggle="toggle"
            :toggle-class="{ show: open }"
        />
        <div
            class="dropdown-menu dropdown-menu-end"
            :class="{ show: open }"
            role="menu"
        >
            <slot name="menu" :toggle="close" />
        </div>
    </div>
</template>

<style scoped>
.dropdown-menu {
    right: 0;
    left: auto;
}
</style>
