@extends('layouts.front.template_front')

@php
    $title = $dece->nom . ' ' . $dece->prenom . ' :: ' . env('APP_NAME');
    $title2 = $dece->nom . ' ' . $dece->prenom;
    $title3 = $dece->nom . ' ' . $dece->prenom;

    // Construire l'URL du PDF correctement
$pdfPath = $dece->programme_obseque_pdf;

// Vérifier si le chemin commence déjà par http ou https
if (str_starts_with($pdfPath, 'http://') || str_starts_with($pdfPath, 'https://')) {
    $pdfUrl = $pdfPath;
}
// Vérifier si c'est un chemin storage
    elseif (str_starts_with($pdfPath, 'storage/')) {
        $pdfUrl = asset($pdfPath);
    }
    // Sinon utiliser asset normalement
    else {
        $pdfUrl = asset($pdfPath);
    }
@endphp

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/lightbox2@2.11.4/dist/css/lightbox.min.css" rel="stylesheet">
    <style>
        .active_classe {
            text-decoration: underline;
            font-size: 1.3em !important;
            color: black !important;
            font-weight: bold !important;
        }

        .pdf-wrapper {
            width: 100%;
            background: #f5f5f5;
            border-radius: 8px;
            overflow: hidden;
        }

        .pdf-iframe {
            width: 100%;
            height: 80vh;
            border: none;
        }

        .pdf-controls {
            background: #333;
            color: white;
            padding: 10px 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .pdf-canvas-container {
            width: 100%;
            overflow-x: auto;
            text-align: center;
            background: #525659;
            padding: 20px;
            min-height: 500px;
        }

        #pdf-canvas {
            background: white;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            max-width: 100%;
        }

        .pdf-loading {
            text-align: center;
            padding: 100px 50px;
            color: #666;
        }

        .pdf-loading .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #3498db;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .pdf-error {
            text-align: center;
            padding: 50px;
            background: #fff3cd;
            border: 1px solid #ffc107;
            border-radius: 8px;
            margin: 20px 0;
        }

        .view-tabs {
            display: flex;
            gap: 5px;
            margin-bottom: 15px;
        }

        .view-tabs button {
            padding: 8px 16px;
            border: 1px solid #ddd;
            background: #f8f9fa;
            cursor: pointer;
            border-radius: 4px;
        }

        .view-tabs button.active {
            background: #007bff;
            color: white;
            border-color: #007bff;
        }

        .pdf-nav-btn {
            background: #007bff;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            margin: 0 5px;
        }

        .pdf-nav-btn:hover {
            background: #0056b3;
        }

        .pdf-nav-btn:disabled {
            background: #6c757d;
            cursor: not-allowed;
        }
    </style>
@endpush

@section('container')
    <div id="content" class="bg-white">
        <div id="breadcrumb" class="bg-white">
            <div class="container-fluid py-3">
                <ol itemscope itemtype="https://schema.org/BreadcrumbList">
                    <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                        <a itemprop="item" href="{{ route('home.homePage') }}"><span itemprop="name">Accueil</span></a>
                        <meta itemprop="position" content="1">
                    </li>
                    <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                        <a itemprop="item" href="{{ route('deces.details', ['identifiant' => $dece->identifiant]) }}">
                            <span itemprop="name">{{ $title3 }}</span>
                        </a>
                        <meta itemprop="position" content="2">
                    </li>
                </ol>
            </div>
        </div>

        <div class="lumo page-title text-white bg-secondary">
            <div class="row justify-content-lg-end flex-row-reverse g-0">
                <div class="col-xl-5 col-lg-8">
                    <div class="page-title-text px-3 px-lg-5 text-center text-lg-start container">
                        <h1 class="section-title section-title--large lh-1">{{ $title3 }}</h1>
                        <p>{{ date('d/m/Y', strtotime($dece->date_naissance)) }} -
                            {{ date('d/m/Y', strtotime($dece->date_dece)) }}</p>
                    </div>
                </div>
                <div class="page-title-thumbnail col-xl-5 col-lg-4"
                    style="background-image: url({{ asset($dece->photo) }});"></div>
            </div>
        </div>

        <div class="container">
            @include('layouts.front.include.menu_dece', ['dece' => $dece])

            <div class="row">
                <div class="col-12">
                    <div class="my-1">
                        <h2 class="mb-4">Programme des obsèques de {{ $dece->nom }} {{ $dece->prenom }}</h2>

                        @if ($dece->programme_obseque_pdf)
                            {{-- Boutons pour changer de mode d'affichage --}}
                            <div class="view-tabs">
                                <button id="tab-iframe" class="active" onclick="showView('iframe')">📄 Vue Intégrée</button>
                                <button id="tab-canvas" onclick="showView('canvas')">🖼️ Vue Canvas</button>
                                <button id="tab-embed" onclick="showView('embed')">📎 Vue Embed</button>
                                <a href="{{ $pdfUrl }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                    🔗 Ouvrir dans un nouvel onglet
                                </a>
                                <a href="{{ $pdfUrl }}" download class="btn btn-success btn-sm">
                                    ⬇️ Télécharger
                                </a>
                            </div>

                            {{-- DEBUG: Afficher l'URL (à supprimer en production) --}}
                            <div class="alert alert-info small mb-3">
                                <strong>URL du PDF:</strong> <code>{{ $pdfUrl }}</code>
                            </div>

                            {{-- MÉTHODE 1: IFRAME (la plus compatible) --}}
                            <div id="view-iframe" class="pdf-wrapper">
                                <iframe src="{{ $pdfUrl }}" class="pdf-iframe" title="PDF Viewer" loading="lazy">
                                </iframe>
                            </div>

                            {{-- MÉTHODE 2: CANVAS avec PDF.js --}}
                            <div id="view-canvas" class="pdf-wrapper" style="display: none;">
                                <div class="pdf-controls">
                                    <div>
                                        <button id="prev-page" class="pdf-nav-btn" disabled>◀ Précédent</button>
                                        <button id="next-page" class="pdf-nav-btn" disabled>Suivant ▶</button>
                                        <span class="ms-3">Page <span id="current-page">-</span> / <span
                                                id="total-pages">-</span></span>
                                    </div>
                                    <div>
                                        <button id="zoom-out" class="pdf-nav-btn">−</button>
                                        <span id="zoom-percent" class="mx-2">100%</span>
                                        <button id="zoom-in" class="pdf-nav-btn">+</button>
                                    </div>
                                </div>
                                <div class="pdf-canvas-container">
                                    <div id="canvas-loading" class="pdf-loading">
                                        <div class="spinner"></div>
                                        <p>Chargement du PDF...</p>
                                    </div>
                                    <canvas id="pdf-canvas" style="display: none;"></canvas>
                                </div>
                            </div>

                            {{-- MÉTHODE 3: EMBED/OBJECT --}}
                            <div id="view-embed" class="pdf-wrapper" style="display: none;">
                                <object data="{{ $pdfUrl }}" type="application/pdf" width="100%" height="600px">
                                    <embed src="{{ $pdfUrl }}" type="application/pdf" width="100%" height="600px">
                                    <p>Votre navigateur ne supporte pas l'affichage PDF.
                                        <a href="{{ $pdfUrl }}" target="_blank">Cliquez ici pour télécharger le
                                            PDF</a>
                                    </p>
                                    </embed>
                                </object>
                            </div>
                        @else
                            <div class="alert alert-warning">
                                <strong>Aucun document PDF disponible.</strong>
                                <p class="mb-0">Le programme des obsèques n'a pas encore été téléchargé.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @if ($dece->programme_obseque_pdf)
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
        <script>
            // URL du PDF
            const PDF_URL = "{{ $pdfUrl }}";

            // Fonction pour changer de vue
            function showView(view) {
                // Cacher toutes les vues
                document.getElementById('view-iframe').style.display = 'none';
                document.getElementById('view-canvas').style.display = 'none';
                document.getElementById('view-embed').style.display = 'none';

                // Désactiver tous les onglets
                document.getElementById('tab-iframe').classList.remove('active');
                document.getElementById('tab-canvas').classList.remove('active');
                document.getElementById('tab-embed').classList.remove('active');

                // Afficher la vue sélectionnée
                document.getElementById('view-' + view).style.display = 'block';
                document.getElementById('tab-' + view).classList.add('active');

                // Charger PDF.js si vue canvas
                if (view === 'canvas' && !window.pdfLoaded) {
                    loadPdfWithCanvas();
                }
            }

            // Variables PDF.js
            let pdfDoc = null;
            let pageNum = 1;
            let pageRendering = false;
            let pageNumPending = null;
            let scale = 1.5;
            const canvas = document.getElementById('pdf-canvas');
            const ctx = canvas.getContext('2d');

            // Charger PDF avec Canvas
            function loadPdfWithCanvas() {
                // Configurer le worker
                pdfjsLib.GlobalWorkerOptions.workerSrc =
                    'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

                console.log('Chargement PDF:', PDF_URL);

                pdfjsLib.getDocument({
                    url: PDF_URL,
                    cMapUrl: 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/cmaps/',
                    cMapPacked: true
                }).promise.then(function(pdf) {
                    console.log('PDF chargé! Pages:', pdf.numPages);
                    pdfDoc = pdf;
                    window.pdfLoaded = true;

                    document.getElementById('total-pages').textContent = pdf.numPages;
                    document.getElementById('prev-page').disabled = false;
                    document.getElementById('next-page').disabled = false;

                    renderPage(pageNum);

                }).catch(function(error) {
                    console.error('Erreur chargement PDF:', error);
                    document.getElementById('canvas-loading').innerHTML = `
                <div class="pdf-error">
                    <h4>❌ Erreur de chargement</h4>
                    <p>${error.message}</p>
                    <p>Essayez la vue "Intégrée" ou "Embed", ou <a href="${PDF_URL}" target="_blank">ouvrez le PDF directement</a>.</p>
                </div>
            `;
                });
            }

            // Rendre une page
            function renderPage(num) {
                pageRendering = true;

                pdfDoc.getPage(num).then(function(page) {
                    const viewport = page.getViewport({
                        scale: scale
                    });
                    canvas.height = viewport.height;
                    canvas.width = viewport.width;

                    const renderContext = {
                        canvasContext: ctx,
                        viewport: viewport
                    };

                    page.render(renderContext).promise.then(function() {
                        pageRendering = false;

                        // Masquer loading, afficher canvas
                        document.getElementById('canvas-loading').style.display = 'none';
                        canvas.style.display = 'block';

                        if (pageNumPending !== null) {
                            renderPage(pageNumPending);
                            pageNumPending = null;
                        }
                    });

                    document.getElementById('current-page').textContent = num;
                    updateNavButtons();
                });
            }

            // Mettre en file d'attente le rendu
            function queueRenderPage(num) {
                if (pageRendering) {
                    pageNumPending = num;
                } else {
                    renderPage(num);
                }
            }

            // Mettre à jour les boutons
            function updateNavButtons() {
                document.getElementById('prev-page').disabled = (pageNum <= 1);
                document.getElementById('next-page').disabled = (pageNum >= pdfDoc.numPages);
            }

            // Navigation
            document.getElementById('prev-page').addEventListener('click', function() {
                if (pageNum <= 1) return;
                pageNum--;
                queueRenderPage(pageNum);
            });

            document.getElementById('next-page').addEventListener('click', function() {
                if (pageNum >= pdfDoc.numPages) return;
                pageNum++;
                queueRenderPage(pageNum);
            });

            // Zoom
            document.getElementById('zoom-in').addEventListener('click', function() {
                scale = Math.min(scale + 0.25, 3);
                document.getElementById('zoom-percent').textContent = Math.round(scale / 1.5 * 100) + '%';
                queueRenderPage(pageNum);
            });

            document.getElementById('zoom-out').addEventListener('click', function() {
                scale = Math.max(scale - 0.25, 0.5);
                document.getElementById('zoom-percent').textContent = Math.round(scale / 1.5 * 100) + '%';
                queueRenderPage(pageNum);
            });

            // Navigation clavier
            document.addEventListener('keydown', function(e) {
                if (document.getElementById('view-canvas').style.display !== 'none') {
                    if (e.key === 'ArrowLeft' && pageNum > 1) {
                        pageNum--;
                        queueRenderPage(pageNum);
                    }
                    if (e.key === 'ArrowRight' && pageNum < pdfDoc.numPages) {
                        pageNum++;
                        queueRenderPage(pageNum);
                    }
                }
            });
        </script>
    @endif
@endpush
