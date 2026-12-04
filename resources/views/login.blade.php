@extends('layouts.app')

@section('title', 'Iniciar sesión')
@section('meta_description', 'Accede a tu cuenta de TechFix Pro')

@section('content')

<style>
    .auth-section {
        min-height: 75vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 55px 20px;
        background:
            radial-gradient(circle at 20% 30%, rgba(237, 53, 71, .10), transparent 35%),
            radial-gradient(circle at 80% 80%, rgba(237, 53, 71, .07), transparent 35%);
    }

    .auth-container {
        width: 100%;
        max-width: 440px;
    }

    .auth-card {
        background: #1b242f;
        border: 1px solid #303d4b;
        border-radius: 18px;
        padding: 38px;
        box-shadow: 0 20px 55px rgba(0, 0, 0, .35);
    }

    .auth-icon {
        width: 65px;
        height: 65px;
        margin: 0 auto 20px;
        display: grid;
        place-items: center;
        border-radius: 17px;
        background: rgba(237, 53, 71, .13);
        color: #ff5363;
        font-size: 30px;
        border: 1px solid rgba(237, 53, 71, .25);
    }

    .auth-title {
        text-align: center;
        font-size: 27px;
        margin-bottom: 8px;
    }

    .auth-subtitle {
        text-align: center;
        color: #a5b0bd;
        font-size: 13px;
        margin-bottom: 30px;
    }

    .auth-footer {
        text-align: center;
        margin-top: 25px;
        font-size: 13px;
        color: #a5b0bd;
    }

    .auth-footer a {
        color: #ff5363;
        font-weight: 700;
    }

    .auth-footer a:hover {
        text-decoration: underline;
    }

    .auth-divider {
        height: 1px;
        background: #303d4b;
        margin: 25px 0;
    }

    .auth-brand {
        text-align: center;
        color: #ff5363;
        font-weight: 800;
        font-size: 12px;
        letter-spacing: 2px;
        margin-bottom: 18px;
    }

    @media (max-width: 500px) {
        .auth-card {
            padding: 27px 20px;
        }
    }
</style>

<section class="auth-section">

    <div class="auth-container">

        <div class="auth-card">

            <div class="auth-brand">
                TECHFIX PRO
            </div>

            <div class="auth-icon">
                &#128274;
            </div>

            <h1 class="auth-title">
                Bienvenido de nuevo
            </h1>

            <p class="auth-subtitle">
                Inicia sesión para acceder a la plataforma.
            </p>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <<form action="{{ route('login.autenticar') }}" method="POST">>
                @csrf

                <div class="form-group">
                    <label for="email">
                        Correo electrónico
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nombre@ejemplo.com"
                        autocomplete="email"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">
                        Contraseña
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Ingresa tu contraseña"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    Iniciar sesión
                </button>

            </form>

            <div class="auth-divider"></div>

            <div class="auth-footer">
                ¿Todavía no tienes una cuenta?
                <br>
                <a href="/registro">Crear una cuenta nueva</a>
            </div>

        </div>

        <p class="text-center text-muted mt-20" style="font-size: 11px;">
            Sistema de acceso de TechFix Pro
        </p>

    </div>

</section>

@endsection
