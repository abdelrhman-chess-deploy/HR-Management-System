// src/api.js
import axios from "axios";

const api = axios.create({
  baseURL: "https://hr-management-api-xsx4.onrender.com/api",
});

// Inject token before each request
api.interceptors.request.use((config) => {
  const token = localStorage.getItem("token");
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

export default api;





