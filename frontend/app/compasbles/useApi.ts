export const useApi = () => {
  const config = useRuntimeConfig()

  const apiFetch = async (endpoint: string, options: any = {}) => {
    return await $fetch(`${config.public.apiBase}${endpoint}`, {
      ...options,
      headers: {
        'Accept': 'application/json',
        ...options.headers,
      },
    })
  }

  return { apiFetch }
}