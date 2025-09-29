import useApi from './useApi'

// Hook para obtener tipos de programa
export const useProgramTypes = () => {
    return useApi('/api/app-cms/catalog?entityType=app-program-type', { autoFetch: false })
}

// Hook para obtener modalidades
export const useModalities = () => {
    return useApi('/api/app-cms/catalog?entityType=app-modality', { autoFetch: false })
}

// Hook para obtener sedes
export const useCampuses = () => {
    return useApi('/api/app-cms/catalog?entityType=app-campus', { autoFetch: false })
}

// Hook para obtener programas básicos
export const usePrograms = () => {
    return useApi('/api/app-cms/catalog?entityType=app-program', { autoFetch: false })
}

// Hook para obtener programas completos
export const useProgramsComplete = () => {
    return useApi('/api/app-cms/catalog?entityType=app-program&fullPopulate=true', { autoFetch: false })
}

// Hook para obtener tipos de documento
export const useDocumentTypes = () => {
    return useApi('/api/app-cms/catalog?entityType=app-document-type', { autoFetch: false })
}

// Hook para obtener departamentos
export const useStates = () => {
    return useApi('/api/app-cms/catalog?entityType=app-state', { autoFetch: false })
}

// Hook para obtener ciudades filtradas por departamento
export const useCities = (stateCode = null) => {
    const endpoint = stateCode
        ? `/api/app-cms/catalog?entityType=app-city&filters[app_state][code]=${stateCode}`
        : null

    return useApi(endpoint, { autoFetch: false })
}

// Hook para obtener métodos de contacto
export const useContactMethods = () => {
    return useApi('/api/app-cms/catalog?entityType=app-contact-method', { autoFetch: false })
}
