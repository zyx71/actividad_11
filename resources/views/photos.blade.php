@extends('layouts.app')

@section('content')
    <h1>📷 Photos</h1>
    <p>Esta es la galería de fotos. Disfruta de algunas imágenes seleccionadas para mostrar el diseño del proyecto.</p>
    <div style="margin-top: 30px;">
        <a href="{{ route('home') }}" style="padding: 10px 20px; background-color: #007BFF; color: white; text-decoration: none; border-radius: 5px; margin-right: 10px;">Home</a>
        <a href="{{ route('photos') }}" style="padding: 10px 20px; background-color: #28a745; color: white; text-decoration: none; border-radius: 5px; margin-right: 10px;">Photos</a>
        <a href="{{ route('contact') }}" style="padding: 10px 20px; background-color: #dc3545; color: white; text-decoration: none; border-radius: 5px;">Contact</a>
    </div>

    <div style="display: flex; gap: 15px; flex-wrap: wrap; margin-top: 20px;">
        <img src="https://images.unsplash.com/photo-1517816428104-5ed93a72e0e4?auto=format&fit=crop&w=300&q=60" alt="Foto 1" style="border-radius: 8px; box-shadow:0 0 8px rgba(0,0,0,0.1); width: 30%;">
        <img src="https://images.unsplash.com/photo-1504198453319-5ce911bafcde?auto=format&fit=crop&w=300&q=60" alt="Foto 2" style="border-radius: 8px; box-shadow:0 0 8px rgba(0,0,0,0.1); width: 30%;">
        <img src="https://images.unsplash.com/photo-1470770841072-f978cf4d019e?auto=format&fit=crop&w=300&q=60" alt="Foto 3" style="border-radius: 8px; box-shadow:0 0 8px rgba(0,0,0,0.1); width: 30%;">
    </div>
@endsection
