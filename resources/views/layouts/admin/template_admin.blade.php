<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>{{ isset($title) ? $title : '' }}</title>
    <!-- CSS files -->
    <link href="{{ url('storage/admin/dist/css/tabler.min.css') }}" rel="stylesheet" />
    <link href="{{ url('storage/admin/dist/css/tabler-flags.min.css') }}" rel="stylesheet" />
    <link href="{{ url('storage/admin/dist/css/tabler-payments.min.css') }}" rel="stylesheet" />
    <link href="{{ url('storage/admin/dist/css/tabler-vendors.min.css') }}" rel="stylesheet" />
    <link href="{{ url('storage/admin/dist/css/demo.min.css') }}" rel="stylesheet" />

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>

    <style>
        @import url('https://rsms.me/inter/inter.css');

        :root {
            --tblr-font-sans-serif: 'Inter Var', -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif;
        }

        body {
            font-feature-settings: "cv03", "cv04", "cv11";
        }
    </style>
    @livewireStyles()
    @stack('trix')
</head>
@stack('body')
@yield('container')
<div data-bs-backdrop="static" class="modal modal-blur fade" id="modal-deconnexion" tabindex="-1" role="dialog"
    aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-status bg-danger"></div>
            <div class="modal-body text-center py-4">
                <!-- Download SVG icon from http://tabler-icons.io/i/alert-triangle -->
                <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24"
                    height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path
                        d="M10.24 3.957l-8.422 14.06a1.989 1.989 0 0 0 1.7 2.983h16.845a1.989 1.989 0 0 0 1.7 -2.983l-8.423 -14.06a1.989 1.989 0 0 0 -3.4 0z" />
                    <path d="M12 9v4" />
                    <path d="M12 17h.01" />
                </svg>
                <h3>Etes-vous sûr?</h3>
                <div class="text-secondary">Voulez-vous vraiment vous déconnectez</div>
            </div>
            <div class="modal-footer">
                <div class="w-100">
                    <div class="row">
                        <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
                                Annuler
                            </a>
                        </div>



                        <div class="col">
                            <a class="btn btn-danger w-100" href="{{ route('admin.logout') }}"
                                onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                Oui se déconnecter
                            </a>

                            <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Libs JS -->


<!-- Tabler Core -->
<script src="{{ url('storage/admin/dist/js/tabler.min.js') }}" defer></script>
<script src="{{ url('storage/admin/dist/js/demo.min.js') }}" defer></script>
@stack('scripts')
@livewireScripts()


</body>

</html>
