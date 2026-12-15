<template>
    <li class="list-group-item task-item" :class="{ 'is-editing': isEdit }">
        <label class="task-check-hit">
            <input class="form-check-input task-check" 
                type="checkbox" 
                :aria-label="checkboxLabel"
                :title="task.priority?.description"
                :class="[completedClass, priorityColor]" 
                :checked="task.is_completed"
                @change="markTaskAsCompleted"
            />
        </label>
        <div class="task-body" :class="{ 'is-editing': isEdit }">
            <div class="task-edit" v-if="isEdit">
                <input class="editable-task"
                    type="text"
                    v-focus
                    @keyup.esc="undo"
                    @keyup.enter="updatedTask"
                    v-model="editingTask"
                />
                <SelectPriority :selected="editingPriority" @update:selected="changePriority" />
            </div>
            <span v-else class="task-title" :class="completedClass" @dblclick="beginEdit"
                title="Double click the text to edit or remove">
                {{ task.name }}
            </span>
            <span v-if="!isEdit" class="task-date">{{ task.updated_at }}</span>
        </div>

        <TaskActions 
            v-show="!isEdit" 
            @edit="beginEdit" 
            @remove="removeTask" 
        />

    </li>
</template>
<script setup>
import { defineProps, computed, ref } from 'vue';
import TaskActions from '@/components/tasks/TaskActions.vue';
import SelectPriority from '@/components/tasks/SelectPriority.vue';
import { usePriorityStore } from '@/stores/priority';

const props = defineProps({
    task: {
        type: Object,
        required: true
    }
});

const emit = defineEmits(['updated', 'completed', 'removed']);

const isEdit = ref(false);
const editingTask = ref(props.task.name);
const editingPriority = ref(props.task.priority?.id ?? null);

const priorityStore = usePriorityStore();

const completedClass = computed(() => props.task.is_completed ? "completed" : "");
const priorityColor = computed(() =>
    props.task.priority ? priorityStore.colorFor(props.task.priority.name) : ""
);
const checkboxLabel = computed(() => {
    const priority = props.task.priority?.description;
    return priority
        ? `Mark task as completed, priority ${priority}`
        : "Mark task as completed";
});

const vFocus = {
    mounted: (el) => el.focus()
};

const beginEdit = () => {
    editingTask.value = props.task.name;
    editingPriority.value = props.task.priority?.id ?? null;
    isEdit.value = true;
};

const saveTask = () => {
    emit('updated', {
        ...props.task,
        name: editingTask.value,
        priority_id: editingPriority.value,
    });
};

const updatedTask = () => {
    isEdit.value = false;
    saveTask();
};

const changePriority = (id) => {
    editingPriority.value = id;
    saveTask();
};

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
    editingPriority.value = props.task.priority?.id ?? null;
};
</script>

<style scoped>
.task-item.is-editing {
    position: relative;
    z-index: 30;
}

.task-edit {
    display: flex;
    flex: 1 1 auto;
    flex-direction: column;
    align-items: stretch;
    gap: 0.35rem;
    width: 100%;
    min-width: 0;
}

.task-body.is-editing {
    align-items: center;
}

.task-edit .editable-task {
    flex: 1 1 auto;
    width: auto;
    min-width: 0;
}

.task-edit :deep(.dropdown) {
    flex: none;
}

@media (min-width: 576px) {
    .task-edit {
        flex-direction: row;
        align-items: center;
    }
}
</style>