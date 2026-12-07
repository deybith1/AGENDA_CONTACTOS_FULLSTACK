let apiUrlPromise
export function getApiUrl() {
  if (!apiUrlPromise) {
    apiUrlPromise = fetch('./config.json')
      .then(r => {
        if (!r.ok) throw new Error('No se pudo cargar config.json')
        return r.json()
      })
      .then(config => {
        if (!config.API_URL) throw new Error('Falta API_URL en config.json')
        return config.API_URL.replace(/\/$/, '')
      })
  }
  return apiUrlPromise
}
