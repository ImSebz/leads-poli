import { useState, useEffect, useCallback } from 'react'

const BASE_URL = import.meta.env.VITE_API_BASE_URL || 'https://app-poli-back.ilumno.com'
const IS_DEV = import.meta.env.DEV

const CORS_PROXIES = [
    'https://api.allorigins.win/get?url=',
    'https://cors-anywhere.herokuapp.com/',
    'https://thingproxy.freeboard.io/fetch/'
]

function useApi(endpoint, options = {}) {
    const [data, setData] = useState(null)
    const [loading, setLoading] = useState(options.autoFetch !== false ? true : false)
    const [error, setError] = useState(null)

    // Memorizar fetchData para evitar bucles
    const fetchData = useCallback(async () => {
        if (!endpoint) return;
        try {
            setLoading(true);
            setError(null);
            let url = `${BASE_URL}${endpoint}`;
            let response;
            try {
                response = await fetch(url, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        ...options.headers
                    },
                    mode: 'cors',
                    ...options
                });
            } catch (corsError) {
                if (!IS_DEV) {
                    setData(getStaticData(endpoint));
                    return;
                }
                throw corsError;
            }
            if (!response.ok) {
                if (!IS_DEV) {
                    setData(getStaticData(endpoint));
                    return;
                }
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
            const result = await response.json();
            setData(result);
        } catch (err) {
            if (!IS_DEV) {
                setData(getStaticData(endpoint));
            } else {
                setError(err.message);
            }
        } finally {
            setLoading(false);
        }
    }, [endpoint, options]);

    useEffect(() => {
        if (options.autoFetch !== false && endpoint) {
            fetchData();
        }
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [endpoint, fetchData, options.autoFetch]);

    const refetch = useCallback(() => {
        fetchData();
    }, [fetchData])

    return { data, loading, error, refetch }
}

// Datos estáticos como fallback para producción
function getStaticData(endpoint) {
    const staticData = {
        '/api/app-cms/catalog?entityType=app-program-type': [
            { code: 'PREGRADO', label: 'Pregrado' },
            { code: 'POSGRADO', label: 'Posgrado' },
            { code: 'EDUCACION_CONTINUA', label: 'Educación Continua' },
            { code: 'DIPLOMADOS', label: 'Diplomados' }
        ],
        '/api/app-cms/catalog?entityType=app-modality': [
            { code: 'PRESENCIAL', label: 'Presencial' },
            { code: 'VIRTUAL', label: 'Virtual' },
            { code: 'BIMODAL', label: 'Bimodal' },
            { code: 'MIXTA', label: 'Mixta' }
        ],
        '/api/app-cms/catalog?entityType=app-campus': [
            { code: 'BOGOTA', label: 'Bogotá' },
            { code: 'MEDELLIN', label: 'Medellín' },
            { code: 'CALI', label: 'Cali' },
            { code: 'BARRANQUILLA', label: 'Barranquilla' },
            { code: 'BUCARAMANGA', label: 'Bucaramanga' }
        ],
        '/api/app-cms/catalog?entityType=app-program': [
            { code: 'ING_SISTEMAS', label: 'Ingeniería de Sistemas' },
            { code: 'ING_INDUSTRIAL', label: 'Ingeniería Industrial' },
            { code: 'ADM_EMPRESAS', label: 'Administración de Empresas' },
            { code: 'DERECHO', label: 'Derecho' },
            { code: 'PSICOLOGIA', label: 'Psicología' },
            { code: 'MEDICINA', label: 'Medicina' },
            { code: 'ENFERMERIA', label: 'Enfermería' },
            { code: 'ARQUITECTURA', label: 'Arquitectura' },
            { code: 'CONTADURIA', label: 'Contaduría Pública' },
            { code: 'MARKETING', label: 'Marketing' }
        ],
        '/api/app-cms/catalog?entityType=app-document-type': [
            { code: 'CC', label: 'Cédula de Ciudadanía' },
            { code: 'TI', label: 'Tarjeta de Identidad' },
            { code: 'CE', label: 'Cédula de Extranjería' },
            { code: 'PASAPORTE', label: 'Pasaporte' },
            { code: 'PEP', label: 'Permiso Especial de Permanencia' }
        ],
        '/api/app-cms/catalog?entityType=app-state': [
            { code: 'ANTIOQUIA', label: 'Antioquia' },
            { code: 'CUNDINAMARCA', label: 'Cundinamarca' },
            { code: 'VALLE', label: 'Valle del Cauca' },
            { code: 'ATLANTICO', label: 'Atlántico' },
            { code: 'SANTANDER', label: 'Santander' },
            { code: 'BOLIVAR', label: 'Bolívar' },
            { code: 'CALDAS', label: 'Caldas' }
        ],
        '/api/app-cms/catalog?entityType=app-city': [
            { code: 'BOGOTA', label: 'Bogotá' },
            { code: 'MEDELLIN', label: 'Medellín' },
            { code: 'CALI', label: 'Cali' },
            { code: 'BARRANQUILLA', label: 'Barranquilla' },
            { code: 'BUCARAMANGA', label: 'Bucaramanga' },
            { code: 'CARTAGENA', label: 'Cartagena' },
            { code: 'MANIZALES', label: 'Manizales' }
        ],
        '/api/app-cms/catalog?entityType=app-contact-method': [
            { code: 'EMAIL', label: 'Email' },
            { code: 'TELEFONO', label: 'Teléfono' },
            { code: 'WHATSAPP', label: 'WhatsApp' },
            { code: 'SMS', label: 'SMS' },
            { code: 'LLAMADA', label: 'Llamada telefónica' }
        ]
    }
    
    return staticData[endpoint] || []
}

export default useApi
