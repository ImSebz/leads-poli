<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cache;

class LeadController extends Controller
{
    private $baseUrl = 'https://app-poli-back.ilumno.com';

    // Datos estáticos como fallback
    private $staticCatalogos = [
        'departamentos' => [
            ['code' => 'ANTIOQUIA', 'label' => 'Antioquia'],
            ['code' => 'CUNDINAMARCA', 'label' => 'Cundinamarca'],
            ['code' => 'VALLE', 'label' => 'Valle del Cauca'],
            ['code' => 'ATLANTICO', 'label' => 'Atlántico'],
            ['code' => 'SANTANDER', 'label' => 'Santander']
        ],
        'tipos_documento' => [
            ['code' => 'CC', 'label' => 'Cédula de Ciudadanía'],
            ['code' => 'TI', 'label' => 'Tarjeta de Identidad'],
            ['code' => 'CE', 'label' => 'Cédula de Extranjería'],
            ['code' => 'PASAPORTE', 'label' => 'Pasaporte']
        ]
    ];

    public function index()
    {
        return view('lead.form', [
            'departamentos' => $this->getStates(),
            'tipos_documento' => $this->getDocumentTypes(),
            'tipos_programa' => $this->getProgramTypes(),
            'sedes' => $this->getCampuses(),
            'programas' => $this->getPrograms()
        ]);
    }

    // Método para obtener departamentos/estados
    public function getStates()
    {
        try {
            $response = Http::timeout(10)->get($this->baseUrl . '/api/app-cms/catalog?entityType=app-state');
            if ($response->successful()) {
                return $response->json();
            }
        } catch (\Exception $e) {
            \Log::error('Error getting states: ' . $e->getMessage());
        }
        return $this->staticCatalogos['departamentos'];
    }

    // Método para obtener ciudades filtradas por departamento
    public function getCities(Request $request)
    {
        $stateCode = $request->get('departamento');
        if (!$stateCode) {
            return response()->json([]);
        }

        try {
            $url = $this->baseUrl . '/api/app-cms/catalog?entityType=app-city&filters[app_state][code]=' . $stateCode;
            $response = Http::timeout(10)->get($url);
            if ($response->successful()) {
                return response()->json($response->json());
            }
        } catch (\Exception $e) {
            \Log::error('Error getting cities: ' . $e->getMessage());
        }
        
        return response()->json([]);
    }

    // Método para obtener tipos de programa
    public function getProgramTypes()
    {
        try {
            $response = Http::timeout(10)->get($this->baseUrl . '/api/app-cms/catalog?entityType=app-program-type');
            if ($response->successful()) {
                return $response->json();
            }
        } catch (\Exception $e) {
            \Log::error('Error getting program types: ' . $e->getMessage());
        }
        
        return [
            ['code' => 'PROF-PRE', 'label' => 'Profesional'],
            ['code' => 'POSGRADO', 'label' => 'Posgrado'],
            ['code' => 'EDUCACION_CONTINUA', 'label' => 'Educación Continua']
        ];
    }

    // Método para obtener modalidades filtradas por tipo de programa
    public function getModalities(Request $request)
    {
        $programType = $request->get('tipo_programa'); // Mantener el parámetro de la URL
        if (!$programType) {
            return response()->json([]);
        }

        try {
            // Nota: El endpoint puede necesitar filtros específicos según la implementación
            $response = Http::timeout(10)->get($this->baseUrl . '/api/app-cms/catalog?entityType=app-modality');
            if ($response->successful()) {
                return response()->json($response->json());
            }
        } catch (\Exception $e) {
            \Log::error('Error getting modalities: ' . $e->getMessage());
        }
        
        return response()->json([]);
    }

    // Método para obtener sedes/campus
    public function getCampuses()
    {
        try {
            $response = Http::timeout(10)->get($this->baseUrl . '/api/app-cms/catalog?entityType=app-campus');
            if ($response->successful()) {
                return $response->json();
            }
        } catch (\Exception $e) {
            \Log::error('Error getting campuses: ' . $e->getMessage());
        }
        
        return [
            ['code' => 'MDE', 'label' => 'Medellín'],
            ['code' => 'BOG', 'label' => 'Bogotá'],
            ['code' => 'CAL', 'label' => 'Cali']
        ];
    }

    // Método para obtener programas
    public function getPrograms()
    {
        try {
            $response = Http::timeout(10)->get($this->baseUrl . '/api/app-cms/catalog?entityType=app-program');
            if ($response->successful()) {
                return $response->json();
            }
        } catch (\Exception $e) {
            \Log::error('Error getting programs: ' . $e->getMessage());
        }
        
        return [
            ['code' => 'PGCOPME4COP', 'label' => 'Contaduría Pública'],
            ['code' => 'PGINDSYS', 'label' => 'Ingeniería de Sistemas'],
            ['code' => 'PGADMEMP', 'label' => 'Administración de Empresas']
        ];
    }

    // Método para obtener tipos de documento
    public function getDocumentTypes()
    {
        try {
            $response = Http::timeout(10)->get($this->baseUrl . '/api/app-cms/catalog?entityType=app-document-type');
            if ($response->successful()) {
                return $response->json();
            }
        } catch (\Exception $e) {
            \Log::error('Error getting document types: ' . $e->getMessage());
        }
        
        return $this->staticCatalogos['tipos_documento'];
    }

    // Método de prueba para verificar conectividad
    public function testEndpoints()
    {
        $results = [];
        
        $endpoints = [
            'states' => '/api/app-cms/catalog?entityType=app-state',
            'document-types' => '/api/app-cms/catalog?entityType=app-document-type',
            'program-types' => '/api/app-cms/catalog?entityType=app-program-type',
            'modalities' => '/api/app-cms/catalog?entityType=app-modality',
            'campuses' => '/api/app-cms/catalog?entityType=app-campus',
            'programs' => '/api/app-cms/catalog?entityType=app-program'
        ];

        foreach ($endpoints as $name => $endpoint) {
            try {
                $response = Http::timeout(10)->get($this->baseUrl . $endpoint);
                $results[$name] = [
                    'status' => $response->status(),
                    'success' => $response->successful(),
                    'data_count' => $response->successful() ? count($response->json()) : 0,
                    'url' => $this->baseUrl . $endpoint
                ];
            } catch (\Exception $e) {
                $results[$name] = [
                    'status' => 'error',
                    'success' => false,
                    'error' => $e->getMessage(),
                    'url' => $this->baseUrl . $endpoint
                ];
            }
        }

        return response()->json($results);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'mobilephone' => 'required|string|max:20',
            'departamento' => 'required|string',
            'ciudad' => 'required|string',
            'tipo_documento' => 'required|string',
            'numero_documento' => 'required|string|max:50',
            'Tprograma' => 'required|string',
            'modalidad' => 'required|string',
            'sede' => 'required|string',
            'programa' => 'required|string',
            'contacto_preferido' => 'required|string',
            'tratamiento_datos' => 'required|boolean',
            'acepta_terminos' => 'required|boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Preparar payload basado en el leadPayload del React
            $leadPayload = $this->prepareLeadPayload($request->all());

            // Debug: Log del payload (para verificar que coincida con React)
            \Log::info('Laravel leadPayload:', ['payload' => $leadPayload]);

            // Enviar al endpoint principal
            $response = Http::timeout(30)->post('https://app-poli-back.ilumno.com/api/app-cms/lead', $leadPayload);

            // También enviar al endpoint PHP (opcional)
            $phpPayload = $this->preparePhpPayload($request->all());
            Http::timeout(30)->post('https://politecnico.desarrolloiglu.com/api/usuario_registro.php', $phpPayload);

            if ($response->successful()) {
                return redirect()->back()->with('success', 'Lead enviado exitosamente');
            } else {
                \Log::error('Error en respuesta del endpoint: ' . $response->body());
                return redirect()->back()->with('error', 'Error al enviar el lead: ' . $response->body());
            }

        } catch (\Exception $e) {
            \Log::error('Error al procesar lead: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error al procesar la solicitud: ' . $e->getMessage());
        }
    }

    private function prepareLeadPayload($data)
    {
        return [
            "so" => "Windows",
            "app" => "BTL-CAMPAING",
            "owner" => [
                "nameOwner" => "N/A",
                "siteCodeOwner" => "N/A",
                "emailCandidate" => $data['email'],
                "documentNumberOwner" => "N/A",
                "documentNumberCandidate" => $data['numero_documento']
            ],
            "source" => "BTL-CAMPAING",
            "browser" => request()->header('User-Agent', 'Laravel Application'),
            "dataCMS" => [
                "so" => request()->header('User-Agent') ? 'Windows' : 'Android',
                "app" => "BTL-CAMPAING",
                "owner" => [
                    "userName" => "N/A",
                    "userEmail" => "N/A",
                    "userDocumentNumber" => "N/A"
                ],
                "email" => $data['email'] ?: "N/A",
                "campus" => [
                    "code" => $data['sede'] ?: "MDE",
                    "label" => $this->getLabelFromCode('sedes', $data['sede']) ?: "MEDELLÍN"
                ],
                "source" => "BTL-CAMPAING",
                "browser" => request()->header('User-Agent', 'Laravel Application'),
                "program" => [
                    "code" => $data['programa'] ?: "PGCOPME4COP",
                    "label" => $this->getLabelFromCode('programas', $data['programa']) ?: "CONTADURÍA PÚBLICA"
                ],
                "lastname" => $data['lastname'],
                "modality" => [
                    "code" => $data['modalidad'] ?: "PRE",
                    "label" => $this->getLabelFromModalidad($data['Tprograma'], $data['modalidad']) ?: "PRESENCIAL"
                ],
                "timeZone" => "",
                "utm_term" => "organico",
                "appFormId" => "btl-campaing-001",
                "firstname" => $data['firstname'],
                "appVersion" => "btl-campaing v1.0",
                "habeasData" => $data['tratamiento_datos'],
                "personType" => "1",
                "urlReferer" => request()->header('Referer', 'https://poli.edu.co'),
                "utm_medium" => "organico",
                "utm_source" => "organico",
                "acceptTerms" => $data['acepta_terminos'],
                "mobilephone" => "+57" . $data['mobilephone'],
                "programType" => [
                    "code" => $data['Tprograma'] ?: "PROF-PRE",
                    "label" => $this->getLabelFromCode('tipos_programa', $data['Tprograma']) ?: "PROFESIONAL"
                ],
                "utm_content" => "organico",
                "dataTypeCode" => "LEAD",
                "documentType" => [
                    "code" => $data['tipo_documento'] ?: "CC",
                    "label" => $this->getLabelFromCode('tipos_documento', $data['tipo_documento']) ?: "CÉDULA DE CIUDADANÍA"
                ],
                "utm_campaign" => "organico",
                "contactOrigin" => "OL-5580",
                "contactChannel" => "2",
                "documentNumber" => $data['numero_documento'],
                "doNotDisturBlaw" => "Si",
                "opportunityType" => $this->getOpportunityTypeObject($data['Tprograma']),
                "requiresApproval" => "Si"
            ],
            "dataCRM" => [
                "contact" => [
                    "email" => $data['email'],
                    "lastname" => $data['lastname'],
                    "utm_term" => "organico",
                    "firstname" => $data['firstname'],
                    "utm_medium" => "organico",
                    "utm_source" => "organico",
                    "mobilephone" => "+57" . $data['mobilephone'],
                    "utm_content" => "organico",
                    "tipo_persona" => "1",
                    "utm_campaign" => "organico",
                    "es_bachiller_" => "Si",
                    "ilu_habeasdata" => $data['tratamiento_datos'],
                    "ilu_originlead" => "OL-5580",
                    "tipo_de_documento" => $data['tipo_documento'] ?: "CC",
                    "ilu_donotdisturblaw" => "Si",
                    "ilu_numerodocumento" => $data['numero_documento'],
                    "ilu_canal_de_captacion" => "2",
                    "preferredcontactmethodcode" => "4",
                    "ilu_cityofresidencecolombia" => $data['ciudad'] ?: "CO91001",
                    "aceptacion_de_terminos_y_condiciones" => $data['acepta_terminos']
                ],
                "program" => [
                    "productnumber" => $data['programa'] ?: "PGCOPME4COP"
                ],
                "bussiness" => [
                    "dealstage" => "183090528",
                    "ilu_opportunitytype" => $this->getOpportunityTypeCode($data['Tprograma']),
                    "ilu_origen_automatico" => "OL-5580"
                ],
                "bussinessDetail" => [
                    "statecode" => "0",
                    "ilu_campus" => $data['sede'] ?: "MDE",
                    "statuscode" => "0",
                    "ilu_program" => $data['programa'] ?: "PGCOPME4COP",
                    "ilu_utmterm" => "organico",
                    "modalidad" => $data['modalidad'] ?: "PRE",
                    "ilu_utmmedium" => "organico",
                    "ilu_utmsource" => "organico",
                    "ilu_utmcontent" => "organico",
                    "ilu_programtype" => $data['Tprograma'] ?: "PROF-PRE",
                    "ilu_utmcampaing" => "organico",
                    "ilu_id_formulario" => "btl-campaing-001",
                    "ilu_origen_automatico" => "OL-5580"
                ]
            ],
            "urlReferer" => request()->header('Referer', 'https://poli.edu.co'),
            "dataTypeCode" => "LEAD"
        ];
    }

    private function preparePhpPayload($data)
    {
        return [
            'nombre' => $data['firstname'],
            'apellido' => $data['lastname'],
            'email' => $data['email'],
            'celular' => $data['mobilephone'],
            'departamento' => $this->getLabelFromCode('departamentos', $data['departamento']),
            'ciudad' => $this->getLabelFromCiudad($data['departamento'], $data['ciudad']),
            'tipo_documento' => $this->getLabelFromCode('tipos_documento', $data['tipo_documento']),
            'numero_documento' => $data['numero_documento'],
            'tipo_programa' => $this->getLabelFromCode('tipos_programa', $data['Tprograma']),
            'modalidad' => $this->getLabelFromModalidad($data['Tprograma'], $data['modalidad']),
            'sede' => $this->getLabelFromCode('sedes', $data['sede']),
            'programa' => $this->getLabelFromCode('programas', $data['programa']),
            'contacto_preferido' => $data['contacto_preferido'],
            'tratamiento_datos' => $data['tratamiento_datos'] ? 1 : 0,
            'acepta_terminos' => $data['acepta_terminos'] ? 1 : 0,
        ];
    }

    private function getLabelFromCode($catalog, $code)
    {
        $items = [];
        switch ($catalog) {
            case 'departamentos':
                $items = $this->getStates();
                break;
            case 'tipos_documento':
                $items = $this->getDocumentTypes();
                break;
            case 'tipos_programa':
                $items = $this->getProgramTypes();
                break;
            case 'sedes':
                $items = $this->getCampuses();
                break;
            case 'programas':
                $items = $this->getPrograms();
                break;
        }
        
        foreach ($items as $item) {
            if ($item['code'] === $code) {
                return $item['label'];
            }
        }
        return '';
    }

    private function getLabelFromCiudad($departamento, $code)
    {
        try {
            $url = $this->baseUrl . '/api/app-cms/catalog?entityType=app-city&filters[app_state][code]=' . $departamento;
            $response = Http::timeout(10)->get($url);
            if ($response->successful()) {
                $ciudades = $response->json();
                foreach ($ciudades as $ciudad) {
                    if ($ciudad['code'] === $code) {
                        return $ciudad['label'];
                    }
                }
            }
        } catch (\Exception $e) {
            \Log::error('Error getting city label: ' . $e->getMessage());
        }
        return '';
    }

    private function getLabelFromModalidad($tipoPrograma, $code)
    {
        try {
            $response = Http::timeout(10)->get($this->baseUrl . '/api/app-cms/catalog?entityType=app-modality');
            if ($response->successful()) {
                $modalidades = $response->json();
                foreach ($modalidades as $modalidad) {
                    if ($modalidad['code'] === $code) {
                        return $modalidad['label'];
                    }
                }
            }
        } catch (\Exception $e) {
            \Log::error('Error getting modality label: ' . $e->getMessage());
        }
        return '';
    }

    // Método para obtener opportunityType como objeto (para dataCMS)
    private function getOpportunityTypeObject($tipoPrograma)
    {
        $codeMap = [
            "ESPEC-POS" => "POS",
            "MAEST-POS" => "POS",
            "PROF-PRE" => "PRE",
            "TECNI-PRO" => "PRE",
            "TECNO-PRE" => "PRE"
        ];
        
        $mappedCode = $codeMap[$tipoPrograma] ?? "PRE";
        $label = $this->getLabelFromCode('tipos_programa', $tipoPrograma) ?: "PREGRADO";
        
        return [
            "code" => $mappedCode,
            "label" => $label
        ];
    }

    // Método para obtener opportunityType como string (para dataCRM)
    private function getOpportunityTypeCode($tipoPrograma)
    {
        $codeMap = [
            "ESPEC-POS" => "POS",
            "MAEST-POS" => "POS", 
            "PROF-PRE" => "PRE",
            "TECNI-PRO" => "PRE",
            "TECNO-PRE" => "PRE"
        ];
        
        return $codeMap[$tipoPrograma] ?? "PRE";
    }

    private function getOpportunityType($tipoPrograma)
    {
        $mapping = [
            'PROF-PRE' => '183090528',
            'POSGRADO' => '183090529',
            'EDUCACION_CONTINUA' => '183090530',
            'DIPLOMADOS' => '183090531'
        ];
        return $mapping[$tipoPrograma] ?? '183090528';
    }
}
