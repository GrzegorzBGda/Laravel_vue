import { ref, computed } from "vue";
import { defineStore } from "pinia";
import { taskSummary } from "@/http/summary-api";

export const useSummaryStore = defineStore("summaryStore", () => {
    const summaries = ref({});
    const loading = ref(false);
    const error = ref(false);

    // Guards against an older, slower response overwriting a newer one
    // when the user switches filters quickly.
    let lastRequest = 0;

    const uncompletedTasks = computed(() => summaries.value.uncompleted ?? []);
    const completedTasks = computed(() => summaries.value.completed ?? []);
    const totalCount = computed(() => uncompletedTasks.value.length + completedTasks.value.length);

    const fetchTaskSummary = async (dueDate = null) => {
        const request = ++lastRequest;
        loading.value = true;
        error.value = false;

        try {
            const { data } = await taskSummary(dueDate);

            if (request !== lastRequest) return;
            // The API returns [] when there are no tasks, an object otherwise.
            summaries.value = Array.isArray(data) ? {} : data;
        } catch (e) {
            if (request !== lastRequest) return;
            summaries.value = {};
            error.value = true;
        } finally {
            if (request === lastRequest) loading.value = false;
        }
    };

    return {
        summaries,
        loading,
        error,
        uncompletedTasks,
        completedTasks,
        totalCount,
        fetchTaskSummary,
    };
});
