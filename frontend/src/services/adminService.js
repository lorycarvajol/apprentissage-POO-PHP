import api from './api';

// ===== MODULES =====
export const createModule = async (data) => {
  const response = await api.post('/api/modules', data);
  return response.data;
};

export const updateModule = async (id, data) => {
  const response = await api.put(`/api/modules/${id}`, data);
  return response.data;
};

export const deleteModule = async (id) => {
  const response = await api.delete(`/api/modules/${id}`);
  return response.data;
};

// ===== CHAPITRES =====
export const createChapitre = async (data) => {
  const response = await api.post('/api/chapitres', data);
  return response.data;
};

export const updateChapitre = async (id, data) => {
  const response = await api.put(`/api/chapitres/${id}`, data);
  return response.data;
};

export const deleteChapitre = async (id) => {
  const response = await api.delete(`/api/chapitres/${id}`);
  return response.data;
};

// ===== THEORIES =====
export const createTheorie = async (data) => {
  const response = await api.post('/api/theories', data);
  return response.data;
};

export const updateTheorie = async (id, data) => {
  const response = await api.put(`/api/theories/${id}`, data);
  return response.data;
};

export const deleteTheorie = async (id) => {
  const response = await api.delete(`/api/theories/${id}`);
  return response.data;
};

// ===== EXERCICES =====
export const createExercice = async (data) => {
  const response = await api.post('/api/exercices', data);
  return response.data;
};

export const updateExercice = async (id, data) => {
  const response = await api.put(`/api/exercices/${id}`, data);
  return response.data;
};

export const deleteExercice = async (id) => {
  const response = await api.delete(`/api/exercices/${id}`);
  return response.data;
};
