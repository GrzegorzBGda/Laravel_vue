import api from './api';

const apiPath = import.meta.env.VITE_API_PATH
const resource = apiPath + '/tasks';

export const allTasks = (sortBy = 'time', sortDir = 'desc', dueDate = null) => {
    const params = { sort_by: sortBy, sort_dir: sortDir };

    if (dueDate) {
        params.due_date = dueDate;
    }

    return api.get(resource, { params });
};
export const createTask = task => api.post(resource, task);
export const updateTask = (id, task) => api.put(`${resource}/${id}`, task);
export const removeTask = id => api.delete(`${resource}/${id}`);
export const completeTask = (id, task) => api.patch(`${resource}/${id}/complete`, task);