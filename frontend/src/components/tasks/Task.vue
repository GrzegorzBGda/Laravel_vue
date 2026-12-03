<template>
    <li class="list-group-item task-item">
        <label class="task-check-hit">
            <input class="form-check-input task-check" :class="completedClass" :checked="task.is_completed"  type="checkbox" aria-label="Mark task as completed" />
        </label>
        <div class="task-body">
            <!-- <div class="relative">
                                    <input class="editable-task" type="text" />
                                </div> -->
            <span class="task-title" :class="completedClass" title="Double click the text to edit or remove">
                {{ task.name }}
            </span>
            <span class="task-date">03 Dec 10:00</span>
        </div>
        <div class="task-actions">
            <button type="button" class="btn btn-sm btn-circle btn-outline-secondary" aria-label="Edit task"
                title="Edit">
                <IconPencil />
            </button>
            <button type="button" class="btn btn-sm btn-circle btn-outline-danger" aria-label="Delete task"
                title="Delete">
                <IconTrash />
            </button>
        </div>
    </li>
</template>
<script setup>
import { defineProps, computed } from 'vue';
import IconPencil from '@/components/icons/IconPencil.vue';
import IconTrash from '@/components/icons/IconTrash.vue';

const props = defineProps({
    task: {
        type: Object,
        required: true
    }
});

const completedClass = computed(() => props.task.is_completed ? "completed" : "");

</script>