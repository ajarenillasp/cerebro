<!-- revisado: 2026-12-29 -->

# Datos, estándares y normativa para investigar y desarrollar

Punto de partida para investigadores, desarrolladores y empresas de tecnología sanitaria. Situación a diciembre de 2026. La parte legal es información general: consulta con un especialista antes de lanzar un producto.

## Datos que puedes usar

| Recurso | Contenido | Acceso |
|---|---|---|
| **OpenNeuro** | Resonancia, EEG, MEG y más, en formato BIDS | Abierto |
| **ADNI** | Alzhéimer: imagen, biomarcadores, cognición | Con solicitud |
| **PPMI** | Parkinson: cohorte con biomarcadores | Con solicitud |
| **UK Biobank** | Unas 500.000 personas; genética, imagen, hábitos | Con proyecto y coste |
| **Human Connectome Project** | Conectividad de alta calidad | Con condiciones |
| **ABIDE** | Autismo: resonancia funcional | Abierto con registro |
| **PhysioNet** | Señales: EEG, sueño, cuidados intensivos | Según el conjunto |
| **Allen Brain Map** | Atlas celulares y de expresión génica | Abierto |
| **Global Burden of Disease** | Carga de enfermedad por país | Uso no comercial |

También puedes descargar en CSV las [cifras citadas en esta guía](/datos), con su DOI.

## Estándares

- **FAIR:** datos localizables, accesibles, interoperables y reutilizables (Wilkinson y cols., 2016).
- **BIDS:** cómo ordenar un estudio de neuroimagen o EEG (Gorgolewski y cols., 2016). Es lo que pide OpenNeuro (Markiewicz y cols., 2021).
- **NWB:** electrofisiología.
- **HL7 FHIR, SNOMED CT, LOINC:** intercambio y vocabulario clínico.
- **CIE-11 y DSM-5-TR:** clasificación diagnóstica. En España la codificación hospitalaria usa la **CIE-10-ES**.

## Herramientas de análisis abiertas

fMRIPrep, FSL, FreeSurfer y Nilearn (imagen); MNE-Python y EEGLAB (EEG y MEG); PsychoPy y jsPsych (experimentos); R, JASP y jamovi (estadística). Publica versión, parámetros y código.

## Cómo informar

| Diseño | Guía |
|---|---|
| Ensayo clínico | **CONSORT**; protocolo: **SPIRIT**; con IA: CONSORT-AI |
| Observacional | **STROBE** |
| Revisión sistemática | **PRISMA** |
| Prueba diagnóstica | **STARD** |
| Modelo predictivo o IA | **TRIPOD+AI** (Collins y cols., 2024) |

Están en equator-network.org.

## Normativa europea

**¿Es un producto sanitario?** Manda la **finalidad declarada**. Una aplicación que informa o anota no suele serlo. Si diagnostica, predice, monitoriza o recomienda tratamiento **a una persona concreta**, probablemente sí, y necesita marcado CE según el **Reglamento (UE) 2017/745**. Casi todo el software de este tipo cae en la **clase IIa o superior** (regla 11), con organismo notificado.

**Inteligencia artificial.** El Reglamento (UE) 2024/1689 está en vigor, y el **Reglamento (UE) 2026/1744** retrasó sus obligaciones de alto riesgo:

| Fecha | Qué se aplica |
|---|---|
| Ya en vigor | Prácticas prohibidas |
| **2 de diciembre de 2027** | Sistemas autónomos de alto riesgo (anexo III) |
| **2 de agosto de 2028** | IA integrada en productos regulados, **incluidos los sanitarios** (anexo I) |

**Datos de salud.** Son categoría especial en el **RGPD** (artículo 9): base legal específica, minimización y, casi siempre, evaluación de impacto. **Seudonimizado no es anónimo.** Una resonancia de la cabeza permite reconstruir la cara: elimínala antes de compartir.

**Espacio Europeo de Datos de Salud** (Reglamento (UE) 2025/327): en vigor desde marzo de 2025; aplicación general el 26 de marzo de 2027, y **uso secundario** para investigación desde marzo de 2029, con algunas categorías en 2031.

**Investigación con personas en España:** comité de ética (CEIm) antes de empezar, Ley 14/2007 de Investigación Biomédica y Real Decreto 1090/2015 para ensayos con medicamentos.

## Lista de control para una herramienta de salud mental

::: {custom-style="Recuadro Practico"}
1. **Finalidad** escrita en una frase, y lo que **no** hace.
2. Cuestionarios **validados, con licencia** y sin alterar.
3. **Protocolo de riesgo suicida** visible siempre: 024 y 112.
4. Los datos **mínimos**; si puedes, calcular en el dispositivo.
5. Rendimiento **por subgrupos**: edad, sexo, idioma y origen.
6. **Validación externa** antes de afirmar precisión.
7. Calibración y utilidad clínica, no solo área bajo la curva.
8. Una persona responsable de revisar los errores.
9. Lenguaje claro y **accesibilidad** (WCAG 2.2, nivel AA).
10. Codiseño con personas que tengan el problema.
11. Vigilancia tras el lanzamiento y forma de retirarla.
:::

::: {custom-style="Recuadro Ciencia"}
**Terapia con IA generativa: primeros datos.** En el primer ensayo aleatorizado de un sistema diseñado para ello, los síntomas de depresión bajaron 6,1 puntos a las cuatro semanas, frente a 2,6 en el grupo sin tratamiento (Heinz y cols., 2025). El control era una lista de espera, que tiende a inflar el efecto, y los propios autores piden muestras mayores.
:::

## Preguntas abiertas

- ¿Cómo tratar **antes** de los síntomas sin medicar a quien nunca enfermará?
- ¿Qué define a un trastorno mental: categorías o dimensiones?
- ¿Por qué el mismo tratamiento funciona a unos y a otros no?
- ¿Cómo protege la **reserva cognitiva**?
- ¿Cómo estudiar mejor a mujeres, mayores y poblaciones no occidentales?
