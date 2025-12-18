@extends('layouts.admin.template_admin')
@php
    $title = 'Aides & conseils :: ' . env('APP_NAME');
    $title2 = 'Aides & conseils';
@endphp
@push('body')

    <body>
        <script src="{{ url('storage/admin/dist/js/demo-theme.min.js') }}"></script>
    @endpush
    @section('container')
        <div class="page">
            @include('layouts.admin.side_bar')
            @include('layouts.admin.header_admin')
            <div class="page-wrapper">
                <div class="page-header d-print-none">
                    <div class="container-xl">
                        <div class="row g-2 align-items-center">
                            <div class="col">
                                <h2 class="page-title">
                                    {{ $title2 }}
                                </h2>
                            </div>
                            <!-- Page title actions -->
                            <div class="col-auto ms-auto d-print-none">
                                <div class="btn-list">
                                    <a href="{{ route('admin.aides.create') }}"
                                        class="btn btn-primary d-none d-sm-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                            <path d="M12 5l0 14"></path>
                                            <path d="M5 12l14 0"></path>
                                        </svg>
                                        Ajouter une aide
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Page body -->
                <div class="page-body">
                    <div class="container-xl">
                        <div class="row row-deck row-cards">
                            <div class="col-md-12 col-lg-12">
                                @if ($aides->count() > 0)
                                    <div class="card">
                                        <div class="table-responsive">
                                            <table class="table table-vcenter card-table">
                                                <thead>
                                                    <tr>
                                                        <th>Image</th>
                                                        <th>Titre</th>
                                                        <th>Type</th>
                                                        <th>Date</th>
                                                        <th></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($aides as $aide)
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex py-1 align-items-center">
                                                                    <img src="{{ asset($aide->image) }}"
                                                                        style="width:50px !important;height:50px !important;">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <p>{{ $aide->titre }}</p>
                                                            </td>
                                                            <td>
                                                                <p>{{ str_replace('_', ' ', $aide->type) }}</p>
                                                            </td>



                                                            <td>
                                                                {{ date('d/m/Y', strtotime($aide->created_at)) }}
                                                            </td>
                                                            <td>

                                                                <a
                                                                    href="{{ route('admin.aides.edite', ['id' => $aide->id]) }}">Modifier</a>&nbsp;
                                                            </td>

                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                @else
                                    <div class="card">
                                        <div class="card-body">
                                            Pas d'aides pour le moment
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    @endsection
