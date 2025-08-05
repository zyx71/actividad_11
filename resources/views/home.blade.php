@extends('layouts.app')

@section('content')
    <h1>🏠 Home</h1>
    <p>Bienvenido a la página principal de nuestro proyecto <strong>Menus</strong>. Aquí encontrarás una navegación sencilla con estilos mejorados.</p>

    <div style="margin-top:20px;">
        <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=800&q=80" alt="Imagen Home" style="width:100%; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1);">
    </div>

    <div style="margin-top: 30px;">
        <a href="{{ route('home') }}" style="padding: 10px 20px; background-color: #007BFF; color: white; text-decoration: none; border-radius: 5px; margin-right: 10px;">Home</a>
        <a href="{{ route('photos') }}" style="padding: 10px 20px; background-color: #28a745; color: white; text-decoration: none; border-radius: 5px; margin-right: 10px;">Photos</a>
        <a href="{{ route('contact') }}" style="padding: 10px 20px; background-color: #dc3545; color: white; text-decoration: none; border-radius: 5px;">Contact</a>
    </div>
@endsection
