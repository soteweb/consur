<div class="w-full bg-[#f5f5f4] dark:bg-neutral-950 text-neutral-900 dark:text-neutral-100 min-h-screen select-none transition-colors">

    <!-- 1. ENCABEZADO EDITORIAL MINIMALISTA -->
    <section class="bg-white dark:bg-neutral-900 border-b border-neutral-200 dark:border-neutral-800 py-6 md:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-neutral-500 dark:text-neutral-400 mb-1.5">
                        {{ $edition }} &bull; Revista Interactiva
                    </p>
                    <h1 class="text-2xl sm:text-3xl md:text-4xl font-light text-neutral-900 dark:text-white tracking-tight font-heading leading-tight uppercase">
                        Catálogo <span class="font-normal text-[#eb0a1e]">CONSUR</span>
                    </h1>
                </div>

                <!-- Botones de Acción Directa -->
                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="{{ $pdfUrl }}"
                       download
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-md bg-[#eb0a1e] hover:bg-[#c80819] text-white text-xs font-bold uppercase tracking-wider transition-colors">
                        <i class="fas fa-file-arrow-down text-sm"></i>
                        <span>Descargar PDF</span>
                    </a>

                    <a href="{{ $pdfUrl }}"
                       target="_blank"
                       rel="noopener"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-md bg-white hover:bg-neutral-100 text-neutral-800 border border-neutral-300 dark:bg-neutral-800 dark:hover:bg-neutral-700 dark:text-neutral-100 dark:border-neutral-700 text-xs font-semibold uppercase tracking-wider transition-colors">
                        <i class="fas fa-arrow-up-right-from-square text-xs"></i>
                        <span>Abrir PDF</span>
                    </a>

                    <a href="https://wa.me/{{ \App\Models\Setting::get('contact_whatsapp', '595985204106') }}?text=Hola%20Consur,%20estoy%20viendo%20el%20Cat%C3%A1logo%20Digital%20y%20quisiera%20consultar%20sobre%20un%20modelo."
                       target="_blank"
                       rel="noopener"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-md bg-neutral-900 hover:bg-neutral-800 text-white dark:bg-white dark:hover:bg-neutral-200 dark:text-neutral-900 text-xs font-bold uppercase tracking-wider transition-colors">
                        <i class="fab fa-whatsapp text-emerald-400 dark:text-emerald-600 text-sm"></i>
                        <span>Contactános</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. ESCENARIO EDITORIAL DE LA REVISTA (MESA DE ESTUDIO) -->
    <section class="relative py-6 md:py-10 px-3 sm:px-6 lg:px-8" id="catalog-stage-wrapper" wire:ignore>
        <div class="max-w-[1440px] mx-auto">

            <!-- Contenedor Principal del Visor (Soporta Fullscreen Nativo) -->
            <div id="magazine-fullscreen-container"
                 class="relative rounded-xl bg-[#eaeae8] dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 shadow-sm overflow-hidden flex flex-col justify-between">

                <!-- BARRA SUPERIOR DE CONTROLES DEL VISOR -->
                <div class="relative z-20 flex flex-wrap items-center justify-between gap-3 px-4 sm:px-6 py-3 bg-white dark:bg-neutral-950 border-b border-neutral-200 dark:border-neutral-800">
                    <!-- Indicador de Página y Título -->
                    <div class="flex items-center gap-3">
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-md bg-neutral-100 dark:bg-neutral-800 text-xs font-mono font-semibold text-neutral-800 dark:text-neutral-100 border border-neutral-200/80 dark:border-neutral-700">
                            <i class="fas fa-book-open text-[#eb0a1e]"></i>
                            <span id="mag-page-indicator">Cargando...</span>
                        </span>
                        <span class="hidden md:inline-block text-xs text-neutral-500 dark:text-neutral-400">
                            Arrastrá las esquinas o usá las flechas para hojear la revista
                        </span>
                    </div>

                    <!-- Switcher de Modo (Revista 3D vs Cuadrícula) + Controles de Zoom y Pantalla Completa -->
                    <div class="flex items-center gap-1.5 sm:gap-2">
                        <!-- Botón Modo Revista 3D -->
                        <button type="button" id="btn-mode-flipbook"
                                class="px-3 py-1.5 rounded-md text-xs font-semibold uppercase tracking-wider transition-colors flex items-center gap-1.5 bg-[#eb0a1e] text-white cursor-pointer"
                                title="Vista Revista">
                            <i class="fas fa-book-open"></i>
                            <span class="hidden sm:inline">Revista</span>
                        </button>

                        <!-- Botón Modo Cuadrícula -->
                        <button type="button" id="btn-mode-grid"
                                class="px-3 py-1.5 rounded-md text-xs font-semibold uppercase tracking-wider transition-colors flex items-center gap-1.5 bg-neutral-100 hover:bg-neutral-200 text-neutral-700 dark:bg-neutral-800 dark:hover:bg-neutral-700 dark:text-neutral-300 cursor-pointer"
                                title="Ver todas las páginas en cuadrícula">
                            <i class="fas fa-grip"></i>
                            <span class="hidden sm:inline">Páginas</span>
                        </button>

                        <span class="h-5 w-px bg-neutral-200 dark:bg-neutral-700 mx-1"></span>

                        <!-- Zoom Out -->
                        <button type="button" id="btn-zoom-out"
                                class="w-8 h-8 rounded-md bg-neutral-100 hover:bg-neutral-200 text-neutral-700 dark:bg-neutral-800 dark:hover:bg-neutral-700 dark:text-neutral-300 flex items-center justify-center transition-colors cursor-pointer"
                                title="Alejar">
                            <i class="fas fa-magnifying-glass-minus text-xs"></i>
                        </button>

                        <!-- Zoom Nivel -->
                        <span id="mag-zoom-label" class="text-[11px] font-mono text-neutral-600 dark:text-neutral-300 min-w-[42px] text-center">100%</span>

                        <!-- Zoom In -->
                        <button type="button" id="btn-zoom-in"
                                class="w-8 h-8 rounded-md bg-neutral-100 hover:bg-neutral-200 text-neutral-700 dark:bg-neutral-800 dark:hover:bg-neutral-700 dark:text-neutral-300 flex items-center justify-center transition-colors cursor-pointer"
                                title="Acercar">
                            <i class="fas fa-magnifying-glass-plus text-xs"></i>
                        </button>

                        <!-- Miniaturas -->
                        <button type="button" id="btn-toggle-thumbs"
                                class="w-8 h-8 rounded-md bg-neutral-100 hover:bg-neutral-200 text-neutral-700 dark:bg-neutral-800 dark:hover:bg-neutral-700 dark:text-neutral-300 flex items-center justify-center transition-colors cursor-pointer"
                                title="Mostrar/Ocultar Miniaturas">
                            <i class="fas fa-images text-xs"></i>
                        </button>

                        <!-- Pantalla Completa -->
                        <button type="button" id="btn-fullscreen"
                                class="w-8 h-8 rounded-md bg-neutral-100 hover:bg-neutral-900 text-neutral-700 hover:text-white dark:bg-neutral-800 dark:hover:bg-white dark:text-neutral-300 dark:hover:text-neutral-900 flex items-center justify-center transition-colors cursor-pointer"
                                title="Pantalla Completa">
                            <i class="fas fa-expand text-xs" id="icon-fullscreen"></i>
                        </button>
                    </div>
                </div>

                <!-- ESTADO DE CARGA CON PROGRESO -->
                <div id="mag-loader" class="relative z-20 flex-1 flex flex-col items-center justify-center py-28 px-6 text-center">
                    <div class="w-12 h-12 rounded-full bg-white dark:bg-neutral-800 border border-neutral-200 dark:border-neutral-700 flex items-center justify-center mb-4 shadow-xs">
                        <i class="fas fa-circle-notch fa-spin text-lg text-[#eb0a1e]"></i>
                    </div>
                    <h3 class="text-base font-semibold text-neutral-900 dark:text-white font-heading uppercase tracking-wider">
                        Preparando Catálogo Digital...
                    </h3>
                    <p id="mag-loader-status" class="text-xs text-neutral-500 dark:text-neutral-400 mt-1.5 font-mono">
                        Procesando páginas en alta definición
                    </p>
                    <div class="w-56 h-1 bg-neutral-300 dark:bg-neutral-700 rounded-full overflow-hidden mt-4">
                        <div id="mag-loader-bar" class="h-full bg-[#eb0a1e] transition-all duration-300" style="width: 12%"></div>
                    </div>
                </div>

                <!-- ÁREA CENTRAL: REVISTA INTERACTIVA SOBRE MESA DE ESTUDIO -->
                <div id="mag-flipbook-stage" class="relative z-10 flex-1 hidden items-center justify-center py-6 sm:py-8 px-2 sm:px-14 overflow-hidden min-h-[520px] sm:min-h-[680px] lg:min-h-[780px]">
                    <!-- Botón Anterior Lateral -->
                    <button type="button" id="btn-prev-page"
                            class="hidden sm:flex absolute left-4 lg:left-6 z-30 w-11 h-11 rounded-full bg-white hover:bg-neutral-900 text-neutral-800 hover:text-white dark:bg-neutral-800 dark:hover:bg-white dark:text-neutral-100 dark:hover:text-neutral-900 border border-neutral-200 dark:border-neutral-700 items-center justify-center shadow-md transition-all duration-200 focus:outline-hidden cursor-pointer"
                            title="Página Anterior">
                        <i class="fas fa-chevron-left text-sm"></i>
                    </button>

                    <!-- Contenedor Escalable del Libro -->
                    <div id="mag-zoom-wrapper" class="w-full h-full flex items-center justify-center transition-transform duration-200 origin-center">
                        <div id="flipbook-canvas-root"></div>
                    </div>

                    <!-- Botón Siguiente Lateral -->
                    <button type="button" id="btn-next-page"
                            class="hidden sm:flex absolute right-4 lg:right-6 z-30 w-11 h-11 rounded-full bg-white hover:bg-neutral-900 text-neutral-800 hover:text-white dark:bg-neutral-800 dark:hover:bg-white dark:text-neutral-100 dark:hover:text-neutral-900 border border-neutral-200 dark:border-neutral-700 items-center justify-center shadow-md transition-all duration-200 focus:outline-hidden cursor-pointer"
                            title="Página Siguiente">
                        <i class="fas fa-chevron-right text-sm"></i>
                    </button>

                    <!-- Banner de Fin de Catálogo (Aparece dinámicamente al llegar a la última página/pliego) -->
                    <div id="mag-end-banner" class="hidden absolute bottom-4 sm:bottom-6 z-30 inset-x-4 max-w-xl mx-auto bg-white/95 dark:bg-neutral-900/95 backdrop-blur-md border border-neutral-200 dark:border-neutral-700 rounded-xl p-3.5 sm:p-4 shadow-lg text-center transition-all duration-300">
                        <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                            <div class="flex items-center gap-3 text-left">
                                <span class="w-8 h-8 rounded-lg bg-neutral-100 dark:bg-neutral-800 border border-neutral-200 dark:border-neutral-700 flex items-center justify-center text-[#eb0a1e] shrink-0">
                                    <i class="fas fa-check text-xs"></i>
                                </span>
                                <div>
                                    <p class="text-xs font-bold text-neutral-900 dark:text-white uppercase tracking-wider">Fin del catálogo</p>
                                    <p class="text-[11px] text-neutral-500 dark:text-neutral-400">¿Querés consultar por algún modelo o plan?</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0 w-full sm:w-auto">
                                <button type="button" id="btn-end-restart" class="flex-1 sm:flex-initial px-3 py-1.5 rounded-md bg-neutral-100 hover:bg-neutral-200 text-neutral-800 dark:bg-neutral-800 dark:hover:bg-neutral-700 dark:text-neutral-100 text-xs font-semibold transition-colors flex items-center justify-center gap-1.5 cursor-pointer" title="Volver a la portada">
                                    <i class="fas fa-rotate-left text-[10px]"></i>
                                    <span>Portada</span>
                                </button>
                                <a href="https://wa.me/{{ \App\Models\Setting::get('contact_whatsapp', '595985204106') }}?text=Hola%20Consur,%20acabo%20de%20ver%20el%20Cat%C3%A1logo%20Digital%20completo%20y%20quiero%20recibir%20asesoramiento."
                                   target="_blank" rel="noopener"
                                   class="flex-1 sm:flex-initial px-3.5 py-1.5 rounded-md bg-neutral-900 hover:bg-neutral-800 text-white dark:bg-white dark:hover:bg-neutral-200 dark:text-neutral-900 text-xs font-bold uppercase tracking-wider transition-colors flex items-center justify-center gap-1.5">
                                    <i class="fab fa-whatsapp text-emerald-400 dark:text-emerald-600 text-xs"></i>
                                    <span>Contactános</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ÁREA ALTERNATIVA: VISTA EN CUADRÍCULA DE TODAS LAS PÁGINAS -->
                <div id="mag-grid-stage" class="relative z-10 flex-1 hidden p-6 sm:p-10 overflow-y-auto max-h-[780px]">
                    <div class="mb-6 flex items-center justify-between">
                        <div>
                            <h3 class="text-base font-bold text-neutral-900 dark:text-white font-heading uppercase tracking-wider">Vista Rápida de Páginas</h3>
                            <p class="text-xs text-neutral-500 dark:text-neutral-400 mt-0.5">Hacé clic en cualquier página para abrirla en el lector.</p>
                        </div>
                    </div>
                    <div id="mag-grid-container" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-5"></div>
                </div>

                <!-- CAJÓN DESPLEGABLE DE MINIATURAS (THUMBNAIL STRIP) -->
                <div id="mag-thumbs-drawer" class="relative z-20 hidden bg-white dark:bg-neutral-950 border-t border-neutral-200 dark:border-neutral-800 px-4 py-3">
                    <div id="mag-thumbs-strip" class="flex items-center gap-3 overflow-x-auto pb-1 no-scrollbar"></div>
                </div>

                <!-- BARRA INFERIOR DE NAVEGACIÓN Y DESLIZADOR -->
                <div class="relative z-20 flex flex-col sm:flex-row items-center justify-between gap-4 px-4 sm:px-6 py-3 bg-white dark:bg-neutral-950 border-t border-neutral-200 dark:border-neutral-800">
                    <!-- Controles rápidos móvil/escritorio -->
                    <div class="flex items-center gap-2">
                        <button type="button" id="btn-first-page"
                                class="px-2.5 py-1.5 rounded-md bg-neutral-100 hover:bg-neutral-200 text-neutral-700 dark:bg-neutral-800 dark:hover:bg-neutral-700 dark:text-neutral-300 text-xs transition-colors cursor-pointer"
                                title="Primera Página">
                            <i class="fas fa-angles-left"></i>
                        </button>
                        <button type="button" id="btn-bottom-prev"
                                class="px-3.5 py-1.5 rounded-md bg-neutral-100 hover:bg-neutral-900 text-neutral-800 hover:text-white dark:bg-neutral-800 dark:hover:bg-white dark:text-neutral-100 dark:hover:text-neutral-900 text-xs font-semibold uppercase tracking-wider transition-colors flex items-center gap-1.5 cursor-pointer">
                            <i class="fas fa-chevron-left text-[10px]"></i>
                            <span>Anterior</span>
                        </button>
                        <button type="button" id="btn-bottom-next"
                                class="px-3.5 py-1.5 rounded-md bg-neutral-100 hover:bg-neutral-900 text-neutral-800 hover:text-white dark:bg-neutral-800 dark:hover:bg-white dark:text-neutral-100 dark:hover:text-neutral-900 text-xs font-semibold uppercase tracking-wider transition-colors flex items-center gap-1.5 cursor-pointer">
                            <span>Siguiente</span>
                            <i class="fas fa-chevron-right text-[10px]"></i>
                        </button>
                        <button type="button" id="btn-last-page"
                                class="px-2.5 py-1.5 rounded-md bg-neutral-100 hover:bg-neutral-200 text-neutral-700 dark:bg-neutral-800 dark:hover:bg-neutral-700 dark:text-neutral-300 text-xs transition-colors cursor-pointer"
                                title="Última Página">
                            <i class="fas fa-angles-right"></i>
                        </button>
                    </div>

                    <!-- Slider de progreso de lectura -->
                    <div class="flex items-center gap-3 w-full sm:max-w-xs">
                        <span class="text-[11px] font-mono text-neutral-500 dark:text-neutral-400">Pág.</span>
                        <input type="range" id="mag-page-slider" min="1" max="1" value="1"
                               class="w-full accent-[#eb0a1e] h-1.5 bg-neutral-200 dark:bg-neutral-700 rounded-lg cursor-pointer">
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ESTILOS EDITORIALES DEL LIBRO -->
    <style>
        .stf__parent {
            margin: 0 auto !important;
        }
        #flipbook-canvas-root {
            border-radius: 2px;
            box-shadow: 0 22px 50px rgba(0, 0, 0, 0.16), 0 4px 14px rgba(0, 0, 0, 0.08);
            background-color: #ffffff;
        }
        .mag-page {
            background-color: #ffffff;
            overflow: hidden;
            box-shadow: inset 0 0 18px rgba(0, 0, 0, 0.05);
            outline: 1px solid rgba(0, 0, 0, 0.07);
        }
        .mag-page.--left {
            border-right: 1px solid rgba(0, 0, 0, 0.10);
            background-image: linear-gradient(to right, rgba(0,0,0,0) 92%, rgba(0,0,0,0.14) 100%);
        }
        .mag-page.--right {
            border-left: 1px solid rgba(0, 0, 0, 0.10);
            background-image: linear-gradient(to left, rgba(0,0,0,0) 92%, rgba(0,0,0,0.14) 100%);
        }
        .mag-page img {
            width: 100%;
            height: 100%;
            object-fit: fill;
            display: block;
            pointer-events: none;
            user-select: none;
        }
        #magazine-fullscreen-container:fullscreen {
            border-radius: 0;
            border: none;
            width: 100vw;
            height: 100vh;
            background: #eaeae8;
        }
        .dark #magazine-fullscreen-container:fullscreen {
            background: #171717;
        }
        #magazine-fullscreen-container:fullscreen #mag-flipbook-stage {
            min-height: calc(100vh - 115px);
        }
    </style>

    <!-- SCRIPTS: PDF.JS + STPAGEFLIP (CON AUTO-SPLIT DE PLIEGOS DOBLES Y ESCALADO FULL-STAGE) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/page-flip@2.0.7/dist/js/page-flip.browser.js"></script>
    <script>
        (function () {
            const pdfUrl = @json($pdfUrl);
            const loaderEl = document.getElementById('mag-loader');
            const loaderStatus = document.getElementById('mag-loader-status');
            const loaderBar = document.getElementById('mag-loader-bar');
            const flipbookStage = document.getElementById('mag-flipbook-stage');
            const gridStage = document.getElementById('mag-grid-stage');
            const gridContainer = document.getElementById('mag-grid-container');
            const flipRoot = document.getElementById('flipbook-canvas-root');
            const thumbsDrawer = document.getElementById('mag-thumbs-drawer');
            const thumbsStrip = document.getElementById('mag-thumbs-strip');
            const pageIndicator = document.getElementById('mag-page-indicator');
            const pageSlider = document.getElementById('mag-page-slider');
            const zoomWrapper = document.getElementById('mag-zoom-wrapper');
            const zoomLabel = document.getElementById('mag-zoom-label');
            const fullscreenContainer = document.getElementById('magazine-fullscreen-container');

            let pageFlip = null;
            let totalPages = 0;
            let currentZoom = 1;
            let singlePageAspect = 0.707;
            const extractedPages = [];

            pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

            async function initMagazine() {
                try {
                    const loadingTask = pdfjsLib.getDocument(pdfUrl);
                    const pdf = await loadingTask.promise;
                    const rawNumPages = pdf.numPages;

                    for (let i = 1; i <= rawNumPages; i++) {
                        loaderStatus.textContent = `Procesando pliego ${i} de ${rawNumPages}...`;
                        loaderBar.style.width = `${Math.round((i / rawNumPages) * 100)}%`;

                        const page = await pdf.getPage(i);
                        const renderScale = window.innerWidth < 768 ? 1.8 : 2.4;
                        const viewport = page.getViewport({ scale: renderScale });

                        const canvas = document.createElement('canvas');
                        const ctx = canvas.getContext('2d', { alpha: false });
                        canvas.width = viewport.width;
                        canvas.height = viewport.height;

                        await page.render({ canvasContext: ctx, viewport }).promise;

                        const rawAspect = viewport.width / viewport.height;

                        // Si la hoja del PDF es un pliego doble horizontal (2 páginas pegadas), la dividimos exactamente por la mitad
                        if (rawAspect > 1.15) {
                            const halfWidth = Math.floor(viewport.width / 2);
                            const fullHeight = viewport.height;
                            singlePageAspect = halfWidth / fullHeight;

                            // Mitad Izquierda
                            const leftCanvas = document.createElement('canvas');
                            leftCanvas.width = halfWidth;
                            leftCanvas.height = fullHeight;
                            leftCanvas.getContext('2d', { alpha: false }).drawImage(
                                canvas,
                                0, 0, halfWidth, fullHeight,
                                0, 0, halfWidth, fullHeight
                            );
                            const leftDataUrl = leftCanvas.toDataURL('image/jpeg', 0.92);

                            // Mitad Derecha
                            const rightCanvas = document.createElement('canvas');
                            rightCanvas.width = halfWidth;
                            rightCanvas.height = fullHeight;
                            rightCanvas.getContext('2d', { alpha: false }).drawImage(
                                canvas,
                                halfWidth, 0, viewport.width - halfWidth, fullHeight,
                                0, 0, halfWidth, fullHeight
                            );
                            const rightDataUrl = rightCanvas.toDataURL('image/jpeg', 0.92);

                            // En móvil (vista de 1 página), en el primer pliego colocamos primero la Portada (mitad derecha)
                            if (i === 1 && window.innerWidth < 768) {
                                extractedPages.push(rightDataUrl);
                                extractedPages.push(leftDataUrl);
                            } else {
                                extractedPages.push(leftDataUrl);
                                extractedPages.push(rightDataUrl);
                            }
                        } else {
                            singlePageAspect = rawAspect;
                            extractedPages.push(canvas.toDataURL('image/jpeg', 0.92));
                        }
                    }

                    totalPages = extractedPages.length;
                    pageSlider.max = totalPages;

                    // Construir elementos DOM para cada página individual
                    extractedPages.forEach((dataUrl, idx) => {
                        const pageNum = idx + 1;

                        const pageDiv = document.createElement('div');
                        pageDiv.className = 'mag-page';
                        pageDiv.setAttribute('data-density', 'soft');

                        const img = document.createElement('img');
                        img.src = dataUrl;
                        img.alt = `Página ${pageNum}`;
                        pageDiv.appendChild(img);
                        flipRoot.appendChild(pageDiv);

                        // Miniatura
                        const thumbBtn = document.createElement('button');
                        thumbBtn.type = 'button';
                        thumbBtn.dataset.pageIndex = idx;
                        thumbBtn.className = 'mag-thumb-item group relative shrink-0 w-16 sm:w-20 rounded-md overflow-hidden border-2 border-neutral-200 dark:border-neutral-700 hover:border-[#eb0a1e] transition-all focus:outline-hidden cursor-pointer bg-white';
                        thumbBtn.innerHTML = `
                            <img src="${dataUrl}" alt="Pág ${pageNum}" class="w-full h-auto object-cover">
                            <span class="absolute bottom-0 inset-x-0 bg-neutral-900/80 text-[10px] font-mono text-white py-0.5 text-center">${pageNum}</span>
                        `;
                        thumbBtn.addEventListener('click', () => {
                            if (pageFlip) pageFlip.flip(idx);
                        });
                        thumbsStrip.appendChild(thumbBtn);

                        // Tarjeta de Vista Cuadrícula
                        const gridCard = document.createElement('div');
                        gridCard.className = 'group relative rounded-lg overflow-hidden bg-white dark:bg-neutral-800 border border-neutral-200 dark:border-neutral-700 hover:border-neutral-900 dark:hover:border-white cursor-pointer shadow-xs transition-all hover:-translate-y-0.5';
                        gridCard.innerHTML = `
                            <div class="bg-white overflow-hidden">
                                <img src="${dataUrl}" alt="Página ${pageNum}" class="w-full h-auto object-contain group-hover:scale-[1.03] transition-transform duration-300">
                            </div>
                            <div class="px-3 py-2.5 bg-white dark:bg-neutral-900 border-t border-neutral-100 dark:border-neutral-800 flex items-center justify-between">
                                <span class="text-xs font-semibold text-neutral-800 dark:text-neutral-100 font-heading uppercase">Página ${pageNum}</span>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-[#eb0a1e] flex items-center gap-1">
                                    Ver <i class="fas fa-arrow-right text-[9px]"></i>
                                </span>
                            </div>
                        `;
                        gridCard.addEventListener('click', () => {
                            switchMode('flipbook');
                            setTimeout(() => {
                                if (pageFlip) pageFlip.flip(idx);
                            }, 80);
                        });
                        gridContainer.appendChild(gridCard);
                    });

                    // Mostrar escenario y ocultar loader
                    loaderEl.classList.add('hidden');
                    flipbookStage.classList.remove('hidden');
                    flipbookStage.classList.add('flex');

                    // Calcular el tamaño exacto de cada hoja para que la revista abierta ocupe todo el visor sin franjas vacías
                    const isMobile = window.innerWidth < 768;
                    const stageAvailWidth = Math.min(window.innerWidth - (isMobile ? 20 : 180), 1240);
                    const stageAvailHeight = isMobile ? Math.min(window.innerHeight * 0.76, 660) : Math.min(window.innerHeight * 0.80, 780);

                    let pageWidth, pageHeight;
                    if (isMobile) {
                        pageWidth = Math.round(stageAvailWidth);
                        pageHeight = Math.round(pageWidth / singlePageAspect);
                        if (pageHeight > stageAvailHeight) {
                            pageHeight = Math.round(stageAvailHeight);
                            pageWidth = Math.round(pageHeight * singlePageAspect);
                        }
                    } else {
                        // En escritorio se muestran 2 páginas abiertas lado a lado (pliego completo)
                        const maxSingleWidth = Math.floor(stageAvailWidth / 2);
                        pageHeight = Math.round(stageAvailHeight);
                        pageWidth = Math.round(pageHeight * singlePageAspect);

                        if (pageWidth > maxSingleWidth) {
                            pageWidth = maxSingleWidth;
                            pageHeight = Math.round(pageWidth / singlePageAspect);
                        }
                    }

                    pageFlip = new St.PageFlip(flipRoot, {
                        width: pageWidth,
                        height: pageHeight,
                        size: 'fixed',
                        maxShadowOpacity: 0.38,
                        showCover: false,
                        mobileScrollSupport: false,
                        swipeDistance: 25,
                        usePortrait: isMobile,
                        flippingTime: 650,
                        drawShadow: true
                    });

                    pageFlip.loadFromHTML(document.querySelectorAll('#flipbook-canvas-root .mag-page'));

                    updatePageUI(0);

                    pageFlip.on('flip', (e) => {
                        updatePageUI(e.data);
                    });
                } catch (err) {
                    console.error('Error al cargar el catálogo PDF:', err);
                    loaderEl.innerHTML = `
                        <div class="max-w-md mx-auto space-y-4">
                            <i class="fas fa-file-pdf text-4xl text-[#eb0a1e]"></i>
                            <h3 class="text-lg font-bold text-neutral-900 dark:text-white">Visualizador Directo Disponible</h3>
                            <p class="text-xs text-neutral-500 dark:text-neutral-400">Podés abrir o descargar el catálogo directamente desde el siguiente botón:</p>
                            <a href="${pdfUrl}" target="_blank" class="inline-flex items-center gap-2 px-6 py-3 rounded-md bg-[#eb0a1e] text-white text-xs font-bold uppercase tracking-wider">
                                <i class="fas fa-external-link-alt"></i> Abrir Catálogo PDF
                            </a>
                        </div>
                    `;
                }
            }

            const endBanner = document.getElementById('mag-end-banner');
            const btnPrevPage = document.getElementById('btn-prev-page');
            const btnNextPage = document.getElementById('btn-next-page');
            const btnBottomPrev = document.getElementById('btn-bottom-prev');
            const btnBottomNext = document.getElementById('btn-bottom-next');
            const btnFirstPage = document.getElementById('btn-first-page');
            const btnLastPage = document.getElementById('btn-last-page');

            function updatePageUI(pageIndex) {
                const isMobile = window.innerWidth < 768;
                const currentNum = pageIndex + 1;
                const isAtStart = pageIndex === 0;
                // En modo escritorio (2 páginas), el final se alcanza cuando el pliego cubre la última página
                const isAtEnd = isMobile ? (pageIndex >= totalPages - 1) : (pageIndex + 2 >= totalPages || currentNum >= totalPages);

                if (!isMobile && currentNum < totalPages) {
                    pageIndicator.textContent = `Páginas ${currentNum}–${currentNum + 1} de ${totalPages}`;
                } else if (isAtEnd) {
                    pageIndicator.textContent = `Página ${currentNum} de ${totalPages} • Final`;
                } else {
                    pageIndicator.textContent = `Página ${currentNum} de ${totalPages}`;
                }
                pageSlider.value = currentNum;

                // Controles de retroceso (Inicio)
                if (btnPrevPage) {
                    btnPrevPage.classList.toggle('opacity-0', isAtStart);
                    btnPrevPage.classList.toggle('pointer-events-none', isAtStart);
                }
                if (btnBottomPrev) {
                    btnBottomPrev.disabled = isAtStart;
                    btnBottomPrev.classList.toggle('opacity-30', isAtStart);
                    btnBottomPrev.classList.toggle('cursor-not-allowed', isAtStart);
                    btnBottomPrev.classList.toggle('pointer-events-none', isAtStart);
                }
                if (btnFirstPage) {
                    btnFirstPage.disabled = isAtStart;
                    btnFirstPage.classList.toggle('opacity-30', isAtStart);
                    btnFirstPage.classList.toggle('cursor-not-allowed', isAtStart);
                    btnFirstPage.classList.toggle('pointer-events-none', isAtStart);
                }

                // Controles de avance (Fin)
                if (btnNextPage) {
                    btnNextPage.classList.toggle('opacity-0', isAtEnd);
                    btnNextPage.classList.toggle('pointer-events-none', isAtEnd);
                }
                if (btnBottomNext) {
                    btnBottomNext.disabled = isAtEnd;
                    btnBottomNext.classList.toggle('opacity-30', isAtEnd);
                    btnBottomNext.classList.toggle('cursor-not-allowed', isAtEnd);
                    btnBottomNext.classList.toggle('pointer-events-none', isAtEnd);
                }
                if (btnLastPage) {
                    btnLastPage.disabled = isAtEnd;
                    btnLastPage.classList.toggle('opacity-30', isAtEnd);
                    btnLastPage.classList.toggle('cursor-not-allowed', isAtEnd);
                    btnLastPage.classList.toggle('pointer-events-none', isAtEnd);
                }

                // Banner de Fin de Catálogo
                if (endBanner) {
                    if (isAtEnd) {
                        endBanner.classList.remove('hidden');
                    } else {
                        endBanner.classList.add('hidden');
                    }
                }

                document.querySelectorAll('.mag-thumb-item').forEach((btn) => {
                    const idx = parseInt(btn.dataset.pageIndex, 10);
                    if (idx === pageIndex || (!isMobile && idx === pageIndex + 1)) {
                        btn.classList.add('border-[#eb0a1e]', 'ring-2', 'ring-[#eb0a1e]/30');
                        btn.classList.remove('border-neutral-200', 'dark:border-neutral-700');
                    } else {
                        btn.classList.remove('border-[#eb0a1e]', 'ring-2', 'ring-[#eb0a1e]/30');
                        btn.classList.add('border-neutral-200', 'dark:border-neutral-700');
                    }
                });
            }

            function switchMode(mode) {
                const btnFlip = document.getElementById('btn-mode-flipbook');
                const btnGrid = document.getElementById('btn-mode-grid');
                const activeClass = 'px-3 py-1.5 rounded-md text-xs font-semibold uppercase tracking-wider transition-colors flex items-center gap-1.5 bg-[#eb0a1e] text-white cursor-pointer';
                const inactiveClass = 'px-3 py-1.5 rounded-md text-xs font-semibold uppercase tracking-wider transition-colors flex items-center gap-1.5 bg-neutral-100 hover:bg-neutral-200 text-neutral-700 dark:bg-neutral-800 dark:hover:bg-neutral-700 dark:text-neutral-300 cursor-pointer';

                if (mode === 'grid') {
                    flipbookStage.classList.add('hidden');
                    flipbookStage.classList.remove('flex');
                    gridStage.classList.remove('hidden');

                    btnGrid.className = activeClass;
                    btnFlip.className = inactiveClass;
                } else {
                    gridStage.classList.add('hidden');
                    flipbookStage.classList.remove('hidden');
                    flipbookStage.classList.add('flex');

                    btnFlip.className = activeClass;
                    btnGrid.className = inactiveClass;
                }
            }

            function applyZoom(newZoom) {
                currentZoom = Math.min(1.6, Math.max(0.8, Number(newZoom.toFixed(2))));
                zoomWrapper.style.transform = `scale(${currentZoom})`;
                zoomLabel.textContent = `${Math.round(currentZoom * 100)}%`;
            }

            // Controles de navegación
            document.getElementById('btn-prev-page')?.addEventListener('click', () => pageFlip && pageFlip.flipPrev());
            document.getElementById('btn-next-page')?.addEventListener('click', () => pageFlip && pageFlip.flipNext());
            document.getElementById('btn-bottom-prev')?.addEventListener('click', () => pageFlip && pageFlip.flipPrev());
            document.getElementById('btn-bottom-next')?.addEventListener('click', () => pageFlip && pageFlip.flipNext());
            document.getElementById('btn-first-page')?.addEventListener('click', () => pageFlip && pageFlip.flip(0));
            document.getElementById('btn-last-page')?.addEventListener('click', () => pageFlip && pageFlip.flip(totalPages - 1));
            document.getElementById('btn-end-restart')?.addEventListener('click', () => pageFlip && pageFlip.flip(0));

            pageSlider?.addEventListener('input', (e) => {
                const targetPage = parseInt(e.target.value, 10) - 1;
                if (pageFlip) pageFlip.flip(targetPage);
            });

            // Teclado <- y ->
            window.addEventListener('keydown', (e) => {
                if (!pageFlip) return;
                if (e.key === 'ArrowLeft') pageFlip.flipPrev();
                if (e.key === 'ArrowRight') pageFlip.flipNext();
            });

            // Modos
            document.getElementById('btn-mode-flipbook')?.addEventListener('click', () => switchMode('flipbook'));
            document.getElementById('btn-mode-grid')?.addEventListener('click', () => switchMode('grid'));

            // Zoom
            document.getElementById('btn-zoom-in')?.addEventListener('click', () => applyZoom(currentZoom + 0.15));
            document.getElementById('btn-zoom-out')?.addEventListener('click', () => applyZoom(currentZoom - 0.15));

            // Miniaturas
            document.getElementById('btn-toggle-thumbs')?.addEventListener('click', () => {
                thumbsDrawer.classList.toggle('hidden');
            });

            // Pantalla Completa
            document.getElementById('btn-fullscreen')?.addEventListener('click', () => {
                if (!document.fullscreenElement) {
                    fullscreenContainer.requestFullscreen().catch(() => {});
                } else {
                    document.exitFullscreen().catch(() => {});
                }
            });

            document.addEventListener('fullscreenchange', () => {
                const icon = document.getElementById('icon-fullscreen');
                if (document.fullscreenElement) {
                    icon.classList.remove('fa-expand');
                    icon.classList.add('fa-compress');
                } else {
                    icon.classList.remove('fa-compress');
                    icon.classList.add('fa-expand');
                }
            });

            initMagazine();
        })();
    </script>
</div>
