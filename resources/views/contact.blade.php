@extends('layouts.app')

@section('content')
    <h1>📞 Contact</h1>
    <p>¿Quieres ponerte en contacto? Llena el formulario y te responderemos a la brevedad.</p>
    <div style="margin-top: 30px;">
        <a href="{{ route('home') }}" style="padding: 10px 20px; background-color: #007BFF; color: white; text-decoration: none; border-radius: 5px; margin-right: 10px;">Home</a>
        <a href="{{ route('photos') }}" style="padding: 10px 20px; background-color: #28a745; color: white; text-decoration: none; border-radius: 5px; margin-right: 10px;">Photos</a>
        <a href="{{ route('contact') }}" style="padding: 10px 20px; background-color: #dc3545; color: white; text-decoration: none; border-radius: 5px;">Contact</a>
    </div>

    <form style="margin-top: 20px; max-width: 500px;">
        <label for="name" style="display:block; margin-bottom:5px;">Nombre:</label>
        <input type="text" id="name" name="name" placeholder="Tu nombre" style="width:100%; padding:8px; margin-bottom:15px; border-radius:4px; border:1px solid #ccc;">

        <label for="email" style="display:block; margin-bottom:5px;">Correo electrónico:</label>
        <input type="email" id="email" name="email" placeholder="tuemail@ejemplo.com" style="width:100%; padding:8px; margin-bottom:15px; border-radius:4px; border:1px solid #ccc;">

        <label for="message" style="display:block; margin-bottom:5px;">Mensaje:</label>
        <textarea id="message" name="message" rows="4" placeholder="Escribe tu mensaje aquí..." style="width:100%; padding:8px; border-radius:4px; border:1px solid #ccc;"></textarea>

        <button type="submit" style="margin-top: 15px; background-color:#007BFF; color:white; border:none; padding:10px 20px; border-radius:5px; cursor:pointer;">Enviar</button>
    </form>
@endsection
