@extends('layouts.app')

@section('title', 'Consorcios para Licitaciones y Obras por Impuestos en Perú | Comunidad de la Construcción AI')

@section('navbar')
    <x-comunidades.consorcios.navbar />
@endsection

@section('content')
<div class="consorcios-page">
    <!-- 1. Hero -->
    @include('pages.comunidades.consorcios.sections.hero')

    <!-- 2. Resultados -->
    @include('pages.comunidades.consorcios.sections.resultados')

    <!-- 3. Rutas de Conexión -->
    @include('pages.comunidades.consorcios.sections.rutas')

    <!-- 4. El Desafío -->
    @include('pages.comunidades.consorcios.sections.desafio')

    <!-- 5. Para Quién es -->
    @include('pages.comunidades.consorcios.sections.para-quien')

    <!-- 6. Oportunidades -->
    @include('pages.comunidades.consorcios.sections.oportunidades')

    <!-- 7. Cómo Funciona -->
    @include('pages.comunidades.consorcios.sections.como-funciona')

    <!-- 8. Seguridad y Verificación -->
    @include('pages.comunidades.consorcios.sections.seguridad')

    <!-- 9. Casos de Conexión -->
    @include('pages.comunidades.consorcios.sections.casos')

    <!-- 10. Preguntas Frecuentes -->
    @include('pages.comunidades.consorcios.sections.faq')

    <!-- 11. Solicitar Acceso, CTA Final y Banco de la Construcción -->
    @include('pages.comunidades.consorcios.sections.cta-final')
</div>
@endsection

@section('footer')
    <x-comunidades.consorcios.footer />
@endsection
