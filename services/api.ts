import axios from 'axios'

const api = axios.create({
  baseURL: '/api',
  headers: { 'Content-Type': 'application/json' },
})

// MOTOS
export const motosService = {
  listar: (params?: { status?: string; search?: string }) =>
    api.get('/motos', { params }).then(r => r.data),
  buscar: (id: string) => api.get(`/motos/${id}`).then(r => r.data),
  criar: (data: any) => api.post('/motos', data).then(r => r.data),
  atualizar: (id: string, data: any) => api.put(`/motos/${id}`, data).then(r => r.data),
  deletar: (id: string) => api.delete(`/motos/${id}`).then(r => r.data),
}

// CLIENTES
export const clientesService = {
  listar: (params?: { search?: string }) =>
    api.get('/clientes', { params }).then(r => r.data),
  buscar: (id: string) => api.get(`/clientes/${id}`).then(r => r.data),
  criar: (data: any) => api.post('/clientes', data).then(r => r.data),
  atualizar: (id: string, data: any) => api.put(`/clientes/${id}`, data).then(r => r.data),
  deletar: (id: string) => api.delete(`/clientes/${id}`).then(r => r.data),
}

// VENDAS
export const vendasService = {
  listar: (params?: { status?: string; mes?: string }) =>
    api.get('/vendas', { params }).then(r => r.data),
  buscar: (id: string) => api.get(`/vendas/${id}`).then(r => r.data),
  criar: (data: any) => api.post('/vendas', data).then(r => r.data),
  atualizar: (id: string, data: any) => api.put(`/vendas/${id}`, data).then(r => r.data),
}

// DASHBOARD
export const dashboardService = {
  obter: () => api.get('/dashboard').then(r => r.data),
}
