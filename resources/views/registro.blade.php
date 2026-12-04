
@extends('layouts.app')

@section('title', 'Crear cuenta')
@section('meta_description', 'Regístrate en TechFix Pro')

@section('content')

<style>
    .auth-section {
        min-height: 80vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 55px 20px;
        background:
            radial-gradient(circle at 15% 20%, rgba(237, 53, 71, .10), transparent 35%),
            radial-gradient(circle at 85% 85%, rgba(237, 53, 71, .07), transparent 35%);
    }

    .auth-container {
        width: 100%;
        max-width: 480px;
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
        margin-bottom: 28px;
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

    .auth-note {
        color: #a5b0bd;
        font-size: 11px;
        text-align: center;
        margin-top: 18px;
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
                &#128100;
            </div>

            <h1 class="auth-title">
                Crear una cuenta
            </h1>

            <p class="auth-subtitle">
                Regístrate para comenzar a utilizar nuestra plataforma.
            </p>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('registro.guardar') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="nombre">
                        Nombre completo
                    </label>

                    <input
                        type="text"
                        id="nombre"
                        name="nombre"
                        value="{{ old('nombre') }}"
                        placeholder="Escribe tu nombre"
                        autocomplete="name"
                        maxlength="100"
                        required
                    >
                </div>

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
                        maxlength="150"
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
                        placeholder="Mínimo 6 caracteres"
                        autocomplete="new-password"
                        minlength="6"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password_confirmation">
                        Confirmar contraseña
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Repite tu contraseña"
                        autocomplete="new-password"
                        minlength="6"
                        required
                    >
                </div>

                <button type="submit">
                    Crear mi cuenta
                </button>

            </form>

            <div class="auth-divider"></div>

            <div class="auth-footer">
                ¿Ya tienes una cuenta?
                <br>
                <a href="/login">Iniciar sesión</a>
            </div>

            <p class="auth-note">
                Al registrarte, tus datos se conservarán temporalmente
                durante la sesión de demostración.
            </p>

        </div>

    </div>

</section>

@endsection
