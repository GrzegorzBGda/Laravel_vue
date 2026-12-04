<template>
    <li class="list-group-item task-item">
        <label class="task-check-hit">
            <input class="form-check-input task-check" :class="completedClass" :checked="task.is_completed"
                type="checkbox" aria-label="Mark task as completed" />
        </label>
        <div class="task-body">
            <div class="relative" v-if="isEdit">
                <input class="editable-task" type="text" 
                @keyup.esc="isEdit = false" v-focus
                @keyup.enter="updatedTask" 
            />
            </div>
            <span v-else class="task-title" :class="completedClass" @dblclick="$event => isEdit = true"
                title="Double click the text to edit or remove">
                {{ task.name }}
            </span>
            <span v-if="!isEdit" class="task-date">{{ task.updated_at }}</span>
        </div>

        <TaskActions @edit="isEdit = true" v-show="!isEdit" />

    </li>
</template>
<script setup>
import { defineProps, computed, ref } from 'vue';
import TaskActions from '@/components/tasks/TaskActions.vue';
import { updateTask } from '@/http/task-api';

const props = defineProps({
    task: {
        type: Object,
        required: true
    }
});

const emit = defineEmits(['updated', 'removed']);

const isEdit = ref(false);
const completedClass = computed(() => props.task.is_completed ? "completed" : "");

const vFocus = {
    mounted: (el) => el.focus()
};

const updatedTask = event => {
    const updatedTask = { ...props.task, name: event.target.value };
    isEdit.value = false;

    emit('updated', updatedTask);
}
</script>