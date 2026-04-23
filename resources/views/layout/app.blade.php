<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>@yield('title','UniWeb Armando Cruz 67')</title>

<script src="https://cdn.tailwindcss.com"></script>

<style>

body{
background: linear-gradient(135deg,#0f172a,#1e293b,#020617);
min-height:100vh;
overflow-x:hidden;
}


.bg-animation{
position:fixed;
width:100%;
height:100%;
top:0;
left:0;
z-index:-1;
overflow:hidden;
}

.bg-animation span{
position:absolute;
display:block;
width:25px;
height:25px;
background:rgba(255, 255, 255, 0.25);
animation:float 25s linear infinite;
border-radius:50%;
}

@keyframes float{

0%{
transform:translateY(100vh) scale(0);
opacity:0;
}

50%{
opacity:1;
}

100%{
transform:translateY(-10vh) scale(1);
opacity:0;
}

}

.glass{
background: rgba(158, 7, 7, 0.05);
backdrop-filter: blur(15px);
border:1px solid rgba(255,255,255,0.1);
}

</style>

</head>

<body class="text-white">


<div class="bg-animation">

<span style="left:10%;animation-delay:0s"></span>
<span style="left:20%;animation-delay:3s"></span>
<span style="left:35%;animation-delay:6s"></span>
<span style="left:50%;animation-delay:2s"></span>
<span style="left:65%;animation-delay:8s"></span>
<span style="left:80%;animation-delay:5s"></span>
<span style="left:90%;animation-delay:7s"></span>

</div>



<nav class="glass sticky top-0 z-50 shadow-lg">

<div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

<h1 class="text-2xl font-extrabold tracking-widest bg-gradient-to-r from-cyan-400 to-purple-500 bg-clip-text text-transparent">
Uniweb Armando 
</h1>

<div class="space-x-6 text-lg">

<a href="https://www.instagram.com/aarmandoocruzz/" 
target="_blank"
class="hover:text-cyan-400 transition duration-300">
Instagram
</a>

</a>


</div>

</div>

</nav>



<main class="max-w-7xl mx-auto px-6 py-10">

@yield('content')

</main>


<footer class="glass mt-20">

<div class="text-center py-6">

<p class="text-gray-300 text-sm">
José Armando Cruz Garcia
</p>

<p class="text-xs text-gray-500 mt-1">
Diseño realizado por themandysh
</p>

</div>

</footer>


</body>
</html>