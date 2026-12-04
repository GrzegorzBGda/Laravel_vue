<template>
    <div class="task-actions">
        <button @click="$event => emit('edit')" type="button" class="btn btn-sm btn-circle btn-outline-secondary" aria-label="Edit task" title="Edit">
            <IconPencil />
        </button>
        <button @click="$event => emit('remove')" type="button" class="btn btn-sm btn-circle btn-outline-danger" aria-label="Delete task" title="Delete">
            <IconTrash />
        </button>
    </div>
</template>

<script setup>
import IconPencil from '@/components/icons/IconPencil.vue';
import IconTrash from '@/components/icons/IconTrash.vue';

const emit = defineEmits(['edit', 'remove']);
</script>