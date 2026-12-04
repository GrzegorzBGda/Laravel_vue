<template>
    <li class="list-group-item task-item">
        <label class="task-check-hit">
            <input class="form-check-input task-check" 
                type="checkbox" 
                aria-label="Mark task as completed" 
                :class="completedClass" 
                :checked="task.is_completed"
                @change="markTaskAsCompleted"
            />
        </label>
        <div class="task-body">
            <div class="relative" v-if="isEdit">
                <input class="editable-task" 
                    type="text" 
                    v-focus
                    @keyup.esc="undo" 
                    @keyup.enter="updatedTask" 
                    v-model="editingTask"
                />
            </div>
            <span v-else class="task-title" :class="completedClass" @dblclick="$event => isEdit = true"
                title="Double click the text to edit or remove">
                {{ task.name }}
            </span>
            <span v-if="!isEdit" class="task-date">{{ task.updated_at }}</span>
        </div>

        <TaskActions 
            v-show="!isEdit" 
            @edit="$event =>isEdit = true" 
            @remove="removeTask" 
        />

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

const emit = defineEmits(['updated', 'completed', 'removed']);

const isEdit = ref(false);
const editingTask = ref(props.task.name);

const completedClass = computed(() => props.task.is_completed ? "completed" : "");

const vFocus = {
    mounted: (el) => el.focus()
};

const updatedTask = event => {
    const updatedTask = { ...props.task, name: event.target.value };
    isEdit.value = false;

    emit('updated', updatedTask);
}

const markTaskAsCompleted = event => {
    const updatedTask = { ...props.task, is_completed: !props.task.is_completed };
    
    emit('completed', updatedTask);
}

const removeTask = () => {
    if (confirm('Are you sure you want to delete this task?')) {
        emit('removed', props.task);
    }
}

const undo = () => {
    isEdit.value = false;
    editingTask.value = props.task.name;
}
</script>