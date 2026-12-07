import axios from 'axios'
import { getApiUrl } from '../config/api'
import { useAuthStore } from '../stores/auth'

const http = axios.create()
http.interceptors.request.use(async config => {
  const baseURL = await getApiUrl()
  config.baseURL = baseURL
  const auth = useAuthStore()
  if (auth.token) config.headers.Authorization = `Bearer ${auth.token}`
  return config
})
export default http
