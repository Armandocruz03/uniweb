@extends('layout.app')

@section('title','Universidades')

@section('content')

<section class="text-center mb-16">

<h1 class="text-5xl font-extrabold mb-6 bg-gradient-to-r from-cyan-400 via-purple-400 to-pink-500 bg-clip-text text-transparent">
Explora Universidades
</h1>

<p class="text-gray-300 max-w-2xl mx-auto text-lg">
Encuentra universidades, descubre sus carreras y explora oportunidades académicas para tu futuro profesional.
</p>

</section>

<div class="flex justify-center mb-12">

<input 
type="text"
id="buscador"
placeholder="Buscar universidad..."
class="w-full md:w-1/2 p-4 rounded-xl bg-white/10 backdrop-blur border border-white/20 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-400"
/>

</div>

<div id="contenedorUniversidades" class="grid md:grid-cols-2 lg:grid-cols-3 gap-10">

@foreach($universidades as $universidad)

<div class="universidad glass rounded-2xl overflow-hidden shadow-2xl transform transition duration-500 hover:scale-105 hover:shadow-purple-500/20">

@if($universidad->imagen_url)

<img 
src="{{ $universidad->imagen_url }}"
class="w-full h-48 object-cover"

/>


@else

<div class="h-48 flex items-center justify-center bg-gradient-to-r from-purple-500 to-cyan-500 text-white text-2xl font-bold">
{{ strtoupper(substr($universidad->nombre,0,2)) }}
</div>

@endif

<div class="p-6">

<h2 class="text-2xl font-bold mb-2 universidad-nombre">
{{ $universidad->nombre }}
</h2>

<p class="text-gray-300 text-sm mb-4 line-clamp-3">
{{ $universidad->descripcion }}
</p>

<div class="flex flex-wrap gap-3">

@if($universidad->web)
<a href="{{ $universidad->web }}" target="_blank"
class="px-3 py-2 text-sm rounded-lg bg-cyan-500 hover:bg-cyan-400 transition">
Sitio Web
</a>
@endif

@if($universidad->youtube)
<a href="{{ $universidad->youtube }}" target="_blank"
class="px-3 py-2 text-sm rounded-lg bg-red-500 hover:bg-red-400 transition">
YouTube
</a>
@endif

@if($universidad->facebook)
<a href="{{ $universidad->facebook }}" target="_blank"
class="px-3 py-2 text-sm rounded-lg bg-blue-600 hover:bg-blue-500 transition">
Facebook
</a>
@endif

</div>

</div>

</div>

@endforeach

</div>

<div id="sinResultados" class="text-center mt-16 text-gray-400 hidden">
<p class="text-xl">
No se encontraron universidades
</p>
</div>

<script>

const buscador = document.getElementById("buscador");
const universidades = document.querySelectorAll(".universidad");
const sinResultados = document.getElementById("sinResultados");

buscador.addEventListener("keyup",function(){

let texto = buscador.value.toLowerCase();
let resultados = 0;

universidades.forEach(function(card){

let nombre = card.querySelector(".universidad-nombre").textContent.toLowerCase();

if(nombre.includes(texto)){
card.style.display="block";
resultados++;
}else{
card.style.display="none";
}

});

if(resultados==0){
sinResultados.classList.remove("hidden");
}else{
sinResultados.classList.add("hidden");
}

});

</script>

@endsection