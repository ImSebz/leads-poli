import React, { useState, useEffect } from "react";
import { useNavigate } from "react-router-dom";
import poliLogo from "../assets/politecnico-logo-1.png";
import tratamiento_datos from "../assets/tratamiento-de-datos-personales-politecnico-grancolombiano-2025.pdf";
import {
    usePrograms,
    useCampuses,
    useModalities,
    useDocumentTypes,
    useStates,
    useCities,
    useProgramTypes
} from "../hooks";
import useApi from "../hooks/useApi";
import "./Home.css";

const initialState = {
    firstname: "",
    lastname: "",
    email: "",
    mobilephone: "",
    departamento: "",
    ciudad: "",
    Tprograma: "",
    modalidad: "",
    sede: "",
    programa: "",
    tipo_de_documento: "",
    ilu_numerodocumento: "",
    preferred_contact_method: "",
    ilu_habeasdata: false,
    aceptacion_de_terminos_y_condiciones: false,
};

export default function Home() {
    const [form, setForm] = useState(initialState);
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState("");
    const navigate = useNavigate();
    const api = useApi();

    // Limpiar localStorage al montar Home
    useEffect(() => {
        localStorage.removeItem("leadData");
        localStorage.removeItem("curriculumData");
    }, []);

    // Catálogos
    const { data: departamentos, refetch: refetchDepartamentos } = useStates();
    const { data: ciudades, refetch: refetchCiudades } = useCities(form.departamento);
    const { data: tipos_programa, refetch: refetchTiposPrograma } = useProgramTypes();
    const { data: modalidades, refetch: refetchModalidades } = useModalities(form.Tprograma);
    const { data: sedes, refetch: refetchSedes } = useCampuses(form.Tprograma, form.modalidad);
    const { data: programas, refetch: refetchProgramas } = usePrograms(form.Tprograma, form.modalidad);
    const { data: tipos_documento, refetch: refetchTiposDocumento } = useDocumentTypes();

    // Fetch catálogos al montar si están vacíos
    useEffect(() => { if (!departamentos) refetchDepartamentos(); }, [departamentos, refetchDepartamentos]);
    useEffect(() => { if (!tipos_programa) refetchTiposPrograma(); }, [tipos_programa, refetchTiposPrograma]);
    useEffect(() => { if (!sedes) refetchSedes(); }, [sedes, refetchSedes]);
    useEffect(() => { if (!tipos_documento) refetchTiposDocumento(); }, [tipos_documento, refetchTiposDocumento]);

    // Actualizar ciudades cuando cambie departamento SOLO una vez
    useEffect(() => {
        if (form.departamento) {
            refetchCiudades();
        }
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [form.departamento]);

    // Actualizar modalidades cuando cambie tipo de programa SOLO una vez
    useEffect(() => {
        if (form.Tprograma) {
            refetchModalidades();
        }
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [form.Tprograma]);

    // Actualizar programas cuando cambie tipo de programa o modalidad SOLO una vez
    useEffect(() => {
        if (form.Tprograma && form.modalidad) {
            refetchProgramas();
        }
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [form.Tprograma, form.modalidad]);

    const handleChange = (e) => {
        const { name, value, type, checked } = e.target;
        let newValue = value;
        if (name === "preferred_contact_method") {
            if (value === undefined || value === null || value === "0") {
                newValue = "";
            } else {
                newValue = String(value);
            }
        }
        setForm((prev) => {
            let updated = { ...prev, [name]: type === "checkbox" ? checked : newValue };
            // Si cambia departamento, limpiar ciudad
            if (name === "departamento") {
                updated.ciudad = "";
            }
            // Si cambia tipo de programa, limpiar modalidad y programa
            if (name === "Tprograma") {
                updated.modalidad = "";
                updated.programa = "";
            }
            // Si cambia modalidad, limpiar programa
            if (name === "modalidad") {
                updated.programa = "";
            }
            return updated;
        });
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        setLoading(true);
        setError("");
        try {
            if (!form.aceptacion_de_terminos_y_condiciones) {
                setError("Debes aceptar los términos y condiciones.");
                setLoading(false);
                return;
            }

            // Utilidades para obtener el label a partir del code seleccionado
            const getLabel = (arr, code) => {
                if (!arr) return '';
                const found = arr.find((item) => String(item.code) === String(code));
                return found ? found.label : '';
            };

            // Payload para backend PHP
            const payload = {
                nombre: form.firstname,
                apellido: form.lastname,
                email: form.email,
                celular: form.mobilephone,
                departamento: getLabel(departamentos, form.departamento),
                ciudad: getLabel(ciudades, form.ciudad),
                tipo_documento: getLabel(tipos_documento, form.tipo_de_documento),
                numero_documento: form.ilu_numerodocumento,
                tipo_programa: getLabel(tipos_programa, form.Tprograma),
                modalidad: getLabel(modalidades, form.modalidad),
                sede: getLabel(sedes, form.sede),
                programa: getLabel(programas, form.programa),
                contacto_preferido: form.preferred_contact_method || "",
                tratamiento_datos: form.ilu_habeasdata ? 1 : 0,
                acepta_terminos: form.aceptacion_de_terminos_y_condiciones ? 1 : 0,
            };

            // Payload para endpoint /api/app-cms/lead (valores dinámicos según formulario y catálogos)
            const getCode = (arr, code) => {
                if (!arr) return '';
                const found = arr.find((item) => String(item.code) === String(code));
                return found ? found.code : '';
            };

            const leadPayload = {
                so: "Windows",
                app: "BTL-CAMPAING",
                owner: {
                    nameOwner: "N/A",
                    siteCodeOwner: "N/A",
                    emailCandidate: form.email,
                    documentNumberOwner: "N/A",
                    documentNumberCandidate: form.ilu_numerodocumento
                }, 
                
                source: "BTL-CAMPAING",
                browser: window.navigator.userAgent,
                dataCMS: {
                    so: window.navigator.platform || "Android",
                    app: "BTL-CAMPAING",
                    owner: {
                        userName: "N/A",
                        userEmail: "N/A",
                        userDocumentNumber: "N/A"
                    },
                    email: form.email || "N/A",
                    campus: {
                        code: getCode(sedes, form.sede) || "MDE",
                        label: getLabel(sedes, form.sede) || "MEDELLÍN"
                    },
                    source: "BTL-CAMPAING",
                    browser: window.navigator.userAgent,
                    program: {
                        code: getCode(programas, form.programa) || "PGCOPME4COP",
                        label: getLabel(programas, form.programa) || "CONTADURÍA PÚBLICA"
                    },
                    lastname: form.lastname,
                    modality: {
                        code: getCode(modalidades, form.modalidad) || "PRE",
                        label: getLabel(modalidades, form.modalidad) || "PRESENCIAL"
                    },
                    timeZone: "",
                    utm_term: "organico",
                    appFormId: "btl-campaing-001",
                    firstname: form.firstname,
                    appVersion: "btl-campaing v1.0",
                    habeasData: form.ilu_habeasdata,
                    personType: "1",
                    urlReferer: document.referrer || "https://poli.edu.co",
                    utm_medium: "organico",
                    utm_source: "organico",
                    acceptTerms: form.aceptacion_de_terminos_y_condiciones,
                    mobilephone: "+57" + form.mobilephone,
                    programType: {
                        code: getCode(tipos_programa, form.Tprograma) || "PROF-PRE",
                        label: getLabel(tipos_programa, form.Tprograma) || "PROFESIONAL"
                    },
                    utm_content: "organico",
                    dataTypeCode: "LEAD",
                    documentType: {
                        code: getCode(tipos_documento, form.tipo_de_documento) || "CC",
                        label: getLabel(tipos_documento, form.tipo_de_documento) || "CÉDULA DE CIUDADANÍA"
                    },
                    utm_campaign: "organico",
                    contactOrigin: "OL-5580", // Nuevo codigo
                    contactChannel: "2",
                    documentNumber: form.ilu_numerodocumento,
                    doNotDisturBlaw: "Si",
                    // Mapeo de code para opportunityType
                    opportunityType: (() => {
                        const codeMap = {
                            "ESPEC-POS": "POS",
                            "MAEST-POS": "POS",
                            "PROF-PRE": "PRE",
                            "TECNI-PRO": "PRE",
                            "TECNO-PRE": "PRE"
                        };
                        const selectedCode = getCode(tipos_programa, form.Tprograma);
                        return {
                            code: codeMap[selectedCode] || "PRE",
                            label: getLabel(tipos_programa, form.Tprograma) || "PREGRADO"
                        };
                    })(),
                    requiresApproval: "Si"
                },
                dataCRM: {
                    contact: {
                        email: form.email,
                        lastname: form.lastname,
                        utm_term: "organico",
                        firstname: form.firstname,
                        utm_medium: "organico",
                        utm_source: "organico",
                        mobilephone: "+57" + form.mobilephone,
                        utm_content: "organico",
                        tipo_persona: "1",
                        utm_campaign: "organico",
                        es_bachiller_: "Si",
                        ilu_habeasdata: form.ilu_habeasdata,
                        ilu_originlead: "OL-5580",
                        tipo_de_documento: getCode(tipos_documento, form.tipo_de_documento) || "CC",
                        ilu_donotdisturblaw: "Si",
                        ilu_numerodocumento: form.ilu_numerodocumento,
                        ilu_canal_de_captacion: "2",
                        preferredcontactmethodcode: "4",
                        ilu_cityofresidencecolombia: getCode(ciudades, form.ciudad) || "CO91001",
                        aceptacion_de_terminos_y_condiciones: form.aceptacion_de_terminos_y_condiciones
                    },
                    program: {
                        productnumber: getCode(programas, form.programa) || "PGCOPME4COP"
                    },
                    bussiness: {
                        dealstage: "183090528",
                        ilu_opportunitytype: (() => {
                            const codeMap = {
                                "ESPEC-POS": "POS",
                                "MAEST-POS": "POS",
                                "PROF-PRE": "PRE",
                                "TECNI-PRO": "PRE",
                                "TECNO-PRE": "PRE"
                            };
                            const selectedCode = getCode(tipos_programa, form.Tprograma);
                            return codeMap[selectedCode] || "PRE";
                        })(),
                        ilu_origen_automatico: "OL-5580"
                    },
                    bussinessDetail: {
                        statecode: "0",
                        ilu_campus: getCode(sedes, form.sede) || "MDE",
                        statuscode: "0",
                        ilu_program: getCode(programas, form.programa) || "PGCOPME4COP",
                        ilu_utmterm: "organico",
                        modalidad: getCode(modalidades, form.modalidad) || "PRE",
                        ilu_utmmedium: "organico",
                        ilu_utmsource: "organico",
                        ilu_utmcontent: "organico",
                        ilu_programtype: getCode(tipos_programa, form.Tprograma) || "PROF-PRE", 
                        ilu_utmcampaing: "organico",
                        ilu_id_formulario: "btl-campaing-001",
                        ilu_origen_automatico: "OL-5580" // Origin
                    }
                },
                urlReferer: document.referrer || "https://poli.edu.co",
                dataTypeCode: "LEAD"
            };

            // Llamada al endpoint PHP
            const response = await fetch("https://politecnico.desarrolloiglu.com/api/usuario_registro.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                },
                body: JSON.stringify(payload),
            });

            // Llamada al endpoint /api/app-cms/lead
            await fetch("https://app-poli-back.ilumno.com/api/app-cms/lead", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                },
                body: JSON.stringify(leadPayload),
            });

            const result = await response.json();
            if (!response.ok) {
                setError(result.error || "Error al registrar usuario");
                setLoading(false);
                return;
            }

            // Debug: mostrar el payload que se envía
            // console.log('DEBUG leadPayload:', JSON.stringify(leadPayload, null, 2));
            // Guardar datos en localStorage para el flujo
            localStorage.setItem("leadData", JSON.stringify(form));
            navigate("/curriculum");
        } catch (err) {
            setError(err.message);
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="home-container">
            <img src={poliLogo} alt="Politécnico" className="home-logo" />
            <form onSubmit={handleSubmit} className="lead-form">
                <input
                    type="text"
                    id="firstname"
                    name="firstname"
                    value={form.firstname}
                    onChange={handleChange}
                    className="form-input"
                    placeholder="Nombre"
                    required
                />
                <input
                    type="text"
                    id="lastname"
                    name="lastname"
                    value={form.lastname}
                    onChange={handleChange}
                    className="form-input"
                    placeholder="Apellido"
                    required
                />
                <input
                    type="email"
                    id="email"
                    name="email"
                    value={form.email}
                    onChange={handleChange}
                    className="form-input"
                    placeholder="Email"
                    required
                />
                <input
                    type="number"
                    id="mobilephone"
                    name="mobilephone"
                    value={form.mobilephone}
                    onChange={handleChange}
                    className="form-input"
                    placeholder="Número de celular"
                    required
                />
                {/* Departamento (dinámico) */}
                <select
                    id="departamento"
                    name="departamento"
                    value={form.departamento}
                    onChange={handleChange}
                    className="form-select"
                    required
                >
                    <option value="">Departamento</option>
                    {departamentos?.map((dep) => (
                        <option key={dep.code} value={dep.code}>{dep.label}</option>
                    ))}
                </select>
                {/* Ciudad (dinámico) */}
                <select
                    id="ciudad"
                    name="ciudad"
                    value={form.ciudad}
                    onChange={handleChange}
                    className="form-select"
                    required
                    disabled={!form.departamento}
                >
                    <option value="">Ciudad</option>
                    {ciudades?.map((c) => (
                        <option key={c.code} value={c.code}>{c.label}</option>
                    ))}
                </select>
                {/* Tipo de documento (dinámico) */}
                <select
                    id="tipo_de_documento"
                    name="tipo_de_documento"
                    value={form.tipo_de_documento}
                    onChange={handleChange}
                    className="form-select"
                    required
                >
                    <option value="">Tipo de documento</option>
                    {tipos_documento?.map((tipo) => (
                        <option key={tipo.code} value={tipo.code}>{tipo.label}</option>
                    ))}
                </select>
                    {/* Número de documento */}
                    <input
                        type="text"
                        id="ilu_numerodocumento"
                        name="ilu_numerodocumento"
                        value={form.ilu_numerodocumento}
                        onChange={handleChange}
                        className="form-input"
                        placeholder="Número de documento"
                        required
                    />
                {/* Tipo de programa (dinámico) */}
                <select
                    id="Tprograma"
                    name="Tprograma"
                    value={form.Tprograma}
                    onChange={handleChange}
                    className="form-select"
                    required
                >
                    <option value="">Tipo de programa</option>
                    {tipos_programa?.map((tp) => (
                        <option key={tp.code} value={tp.code}>{tp.label}</option>
                    ))}
                </select>
                {/* Modalidad (dinámico) */}
                <select
                    id="modalidad"
                    name="modalidad"
                    value={form.modalidad}
                    onChange={handleChange}
                    className="form-select"
                    required
                    disabled={!form.Tprograma}
                >
                    <option value="">Modalidad</option>
                    {modalidades?.map((m) => (
                        <option key={m.code} value={m.code}>{m.label}</option>
                    ))}
                </select>
                {/* Sede (dinámico) */}
                <select
                    id="sede"
                    name="sede"
                    value={form.sede}
                    onChange={handleChange}
                    className="form-select"
                    required
                    disabled={!form.Tprograma || !form.modalidad}
                >
                    <option value="">Sede</option>
                    {sedes?.map((s) => (
                        <option key={s.code} value={s.code}>{s.label}</option>
                    ))}
                </select>
                {/* Programa (dinámico) */}
                <select
                    id="programa"
                    name="programa"
                    value={form.programa}
                    onChange={handleChange}
                    className="form-select"
                    required
                    disabled={!form.Tprograma || !form.modalidad}
                >
                    <option value="">Programa</option>
                    {programas?.map((p) => (
                        <option key={p.code} value={p.code}>{p.label}</option>
                    ))}
                </select>
                {/* Contacto preferido (estático, value backend) */}
                <select
                    id="preferred_contact_method"
                    name="preferred_contact_method"
                    value={form.preferred_contact_method}
                    onChange={handleChange}
                    className="form-select"
                    required
                >
                    <option value="">Contacto preferido</option>
                    <option value="correo_electronico">Correo electrónico</option>
                    <option value="cualquiera">Cualquiera</option>
                    <option value="llamada">Llamada</option>
                    <option value="redes_sociales">Redes Sociales</option>
                    <option value="whatsapp">Whatsapp</option>
                </select>
                <div style={{display:'flex',alignItems:'center'}}>
                    <input
                        type="checkbox"
                        id="ilu_habeasdata"
                        name="ilu_habeasdata"
                        checked={form.ilu_habeasdata}
                        onChange={handleChange}
                        className="form-check-input"
                        required
                    />
                    <a className="terms-label" href={tratamiento_datos} target="_blank" rel="noopener noreferrer"> Tratamiento de datos</a>
                </div>
                <div style={{display:'flex',alignItems:'center'}}>
                    <input
                        type="checkbox"
                        id="aceptacion_de_terminos_y_condiciones"
                        name="aceptacion_de_terminos_y_condiciones"
                        checked={form.aceptacion_de_terminos_y_condiciones}
                        onChange={handleChange}
                        className="form-check-input"
                        required
                    />
                    <span className="terms-label">Aceptación de términos y condiciones</span>
                </div>

                {error && <div className="error">{error}</div>}
                <button className="submit-button" type="submit" disabled={loading} style={{marginTop:0}}>
                    {loading ? "Enviando..." : "ENVIAR"}
                </button>
            </form>
        </div>
    );
}
