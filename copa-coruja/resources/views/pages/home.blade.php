@extends('layouts.app')

@section('content')
<section class="py-20 bg-black border-t border-yellow-500 overflow-hidden">
    <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">

            <!-- Lista à esquerda -->
<div class="space-y-8">
    <!-- título -->
    <h2 class="text-3xl md:text-100xl font-bold text-yellow-400 mb-6 uppercase tracking-wide animate-fade-in-down">
        Bem-vindo à Copa Coruja!
    </h2>
    <!-- subtítulo -->
    <p class="text-8xl md:text-4xl text-yellow-200 mb-6 animate-fade-in-down delay-100">
        Organize seu campeonato do jeito mais fácil e rápido!
    </p>
    <!-- botão -->
    <a href="#começar" class="inline-block bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-4 px-8 rounded-lg text-2xl md:text-3xl transition-all duration-300 animate-fade-in-down delay-200">
        Começar agora
    </a>
</div>


        <!-- Imagem à direita -->
        <div class="flex justify-center md:justify-end animate-fade-in-up">
            <img src=""
                 alt="Ilustração de como funciona"
                 class="rounded-xl shadow-lg hover:scale-105 hover:rotate-1 transition-transform duration-500">
        </div>
    </div>
</section>

<!-- Exemplo de animação shine para botões -->
<style>
@keyframes shine {
  0% { background-position: -200px; }
  100% { background-position: 200px; }
}
.animate-shine {
  background-image: linear-gradient(120deg, transparent 0%, #fff8 50%, transparent 100%);
  background-size: 200% 100%;
  animation: shine 2s linear infinite;
}
.neon-glow {
  text-shadow: 0 0 8px #ffe066, 0 0 16px #ffd700, 0 0 32px #fff200;
}
</style>

<!-- COMO FUNCIONA -->
<section class="py-20 bg-black border-t border-yellow-500 overflow-hidden">
    <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">

        <!-- Imagem à esquerda -->
        <div class="flex justify-center md:justify-start animate-fade-in-up">
            <img src="https://via.placeholder.com/400x400.png?text=Imagem+do+Campeonato"
                 alt="Ilustração de como funciona"
                 class="rounded-xl shadow-lg hover:scale-105 hover:rotate-1 transition-transform duration-500">
        </div>

        <!-- Lista à direita -->
        <div class="space-y-8">
            <h2 class="text-3xl font-bold text-yellow-400 mb-6 uppercase tracking-wide animate-fade-in-down">
                Como funciona
            </h2>
            <p class="text-yellow-200 mb-6 animate-fade-in-down delay-100">
                Tudo para organizar o seu campeonato! Nosso objetivo é ajudar os organizadores a gerenciar os torneios,
                permitindo publicar tabelas, resultados, fotos e vídeos para que todos possam acompanhar.
            </p>
            <ul class="space-y-4 text-yellow-200 list-disc list-inside">
                <li class="text-lg font-semibold animate-slide-in-left delay-200">📝 Crie sua conta gratuitamente e entre no universo da Copa Coruja.</li>
                <li class="text-lg font-semibold animate-slide-in-left delay-300">📅 Cadastre seu campeonato com times, jogadores e horários organizados.</li>
                <li class="text-lg font-semibold animate-slide-in-left delay-400">📊 Gerador automático de partidas e ranking personalizado de jogadores.</li>
                <li class="text-lg font-semibold animate-slide-in-left delay-500">📸 Publique fotos, vídeos e notícias do torneio.</li>
                <li class="text-lg font-semibold animate-slide-in-left delay-600">🖨 Imprima súmula das partidas e estatísticas detalhadas.</li>
                <li class="text-lg font-semibold animate-slide-in-left delay-700">🖊 Formulário de inscrição das equipes.</li>
            </ul>
        </div>

    </div>
</section>


<!-- Animações com Tailwind + CSS adicional -->
<style>
/* Fade in down */
@keyframes fadeInDown {
  0% { opacity: 0; transform: translateY(-20px); }
  100% { opacity: 1; transform: translateY(0); }
}

/* Slide in left */
@keyframes slideInLeft {
  0% { opacity: 0; transform: translateX(-50px); }
  100% { opacity: 1; transform: translateX(0); }
}

/* Fade in up (para a imagem) */
@keyframes fadeInUp {
  0% { opacity: 0; transform: translateY(20px); }
  100% { opacity: 1; transform: translateY(0); }
}

.animate-fade-in-down { animation: fadeInDown 0.8s ease forwards; }
.animate-fade-in-down.delay-100 { animation-delay: 0.1s; }

.animate-slide-in-left { animation: slideInLeft 0.8s ease forwards; }
.animate-slide-in-left.delay-200 { animation-delay: 0.2s; }
.animate-slide-in-left.delay-300 { animation-delay: 0.3s; }
.animate-slide-in-left.delay-400 { animation-delay: 0.4s; }
.animate-slide-in-left.delay-500 { animation-delay: 0.5s; }
.animate-slide-in-left.delay-600 { animation-delay: 0.6s; }
.animate-slide-in-left.delay-700 { animation-delay: 0.7s; }

.animate-fade-in-up { animation: fadeInUp 0.8s ease forwards; }
</style>


<!-- DEPOIMENTOS -->
<section class="py-20 bg-black border-t border-yellow-500">
    <div class="max-w-5xl mx-auto px-6">
        <!-- título -->
        <h2 class="text-3xl md:text-4xl font-bold text-yellow-400 mb-12 uppercase tracking-wide text-center flex items-center justify-center gap-2">
            <span>💬</span> DEPOIMENTOS
        </h2>

        <!-- cards -->
        <div class="flex flex-col md:flex-row md:space-x-6 space-y-6 md:space-y-0 justify-center">

            <!-- Card 1 -->
            <div class="flex-1 max-w-md border border-yellow-400 rounded-xl bg-yellow-500/10 p-6 transition duration-300 hover:scale-105 hover:bg-yellow-500/20">
                <p class="text-yellow-200 italic mb-4 text-base md:text-lg leading-relaxed text-center font-sans">
                    “Usamos a Copa Coruja no campeonato da cidade e foi incrível! O sistema é fácil de usar e deixou a organização muito mais profissional.”
                </p>
                <h4 class="text-yellow-300 font-semibold text-center text-base md:text-lg">
                    — Associação Esportiva Paranaguá FC
                </h4>
            </div>

            <!-- Card 2 -->
            <div class="flex-1 max-w-md border border-yellow-400 rounded-xl bg-yellow-500/10 p-6 transition duration-300 hover:scale-105 hover:bg-yellow-500/20">
                <p class="text-yellow-200 italic mb-4 text-base md:text-lg leading-relaxed text-center font-sans">
                    “Acompanhei todos os jogos do meu time em tempo real. É sensacional ver como a plataforma valoriza o futebol amador!”
                </p>
                <h4 class="text-yellow-300 font-semibold text-center text-base md:text-lg">
                    — Lucas Andrade, Jogador do Grêmio Pontal
                </h4>
            </div>

        </div>
    </div>
</section>


<section class="py-16 bg-black">

        <div class="flex flex-col justify-center items-center h-[100vh]">

        <div
        class="flex w-full flex-col rounded-md bg-cover px-[30px] py-[30px] md:px-[64px] md:py-[56px] max-w-[95%] xl:max-w-[800px] w-[95%]"
        style='background-image: url("https://imgcentauro-a.akamaihd.net/strapi/centauro/prod/capa200_f67a7c4e6e/capa200_f67a7c4e6e.png");'
        >
            <div class="w-full">
                <h4 class="mb-[14px] max-w-full text-xl font-bold text-white md:w-[64%] md:text-3xl md:leading-[42px] lg:w-[46%] xl:w-[85%] 2xl:w-[75%] 3xl:w-[52%]">
                Pronto para entrar em campo?
                </h4>
                <p class="mb-[40px] max-w-full text-base font-medium text-[#E3DAFF] md:w-[64%] lg:w-[40%] xl:w-[72%] 2xl:w-[60%] 3xl:w-[45%]">
                Entre agora mesmo e organize seu campeonato!
                </p>
                <div class="mt-[36px] flex items-center justify-between gap-4 sm:justify-start 2xl:gap-10">
                <button class="text-blue-500 linear rounded-md bg-blue px-4 py-2 text-center text-base font-medium transition duration-200 hover:!bg-white/80 active:!bg-white/70">
                    Entrar
                </button>
            </div>
        </div>
                <p class="font-normal text-navy-700 mt-20 mx-auto w-max"> </p>
        </div>
</section>
<!-- RODAPÉ -->
<footer class="bg-black border-t border-yellow-500 py-10">
    <div class="max-w-6xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-6">
        <!-- Direitos autorais -->
        <p class="text-yellow-400 text-sm md:text-base">
            &copy; 2025 Copa Coruja. Todos os direitos reservados.
        </p>

        <!-- Links de contato -->
        <div class="flex gap-6 text-yellow-400 text-sm md:text-base">
            <a href="#">Contato</a>
            <a href="#">Sobre</a>
            <a href="#">Suporte</a>
        </div>

        <!-- Redes sociais -->
        <div class="flex gap-4">
            <a href="#" class="text-yellow-400 hover:text-yellow-300 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M22 12c0-5.522-4.477-10-10-10S2 6.478 2 12c0 4.991 3.657 9.128 8.438 9.877v-6.987h-2.54v-2.89h2.54v-2.203c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.465h-1.26c-1.243 0-1.63.771-1.63 1.562v1.871h2.773l-.443 2.89h-2.33v6.987C18.343 21.128 22 16.991 22 12z"/>
                </svg>
            </a>
            <a href="#" class="text-yellow-400 hover:text-yellow-300 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M24 4.557a9.993 9.993 0 0 1-2.828.775 4.932 4.932 0 0 0 2.165-2.724 9.864 9.864 0 0 1-3.127 1.195 4.916 4.916 0 0 0-8.38 4.482A13.944 13.944 0 0 1 1.671 3.149 4.917 4.917 0 0 0 3.195 9.723 4.897 4.897 0 0 1 .96 9.092v.061a4.916 4.916 0 0 0 3.946 4.817 4.902 4.902 0 0 1-2.212.084 4.919 4.919 0 0 0 4.588 3.417 9.867 9.867 0 0 1-6.102 2.104c-.396 0-.788-.023-1.175-.069a13.945 13.945 0 0 0 7.548 2.212c9.056 0 14.01-7.506 14.01-14.01 0-.213-.004-.425-.014-.636A10.025 10.025 0 0 0 24 4.557z"/>
                </svg>
            </a>
            <a href="#" class="text-yellow-400 hover:text-yellow-300 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2.163c3.204 0 3.584.012 4.849.07 1.366.062 2.633.336 3.608 1.31.975.975 1.248 2.242 1.31 3.608.058 1.265.07 1.645.07 4.849s-.012 3.584-.07 4.849c-.062 1.366-.336 2.633-1.31 3.608-.975.975-2.242 1.248-3.608 1.31-1.265.058-1.645.07-4.849.07s-3.584-.012-4.849-.07c-1.366-.062-2.633-.336-3.608-1.31-.975-.975-1.248-2.242-1.31-3.608C2.175 15.584 2.163 15.204 2.163 12s.012-3.584.07-4.849c.062-1.366.336-2.633 1.31-3.608C4.518 2.499 5.785 2.226 7.151 2.163 8.416 2.105 8.796 2.163 12 2.163zm0 1.838c-3.17 0-3.54.012-4.787.069-1.144.052-1.761.24-2.175.399-.535.203-.918.445-1.322.849-.404.404-.646.787-.849 1.322-.159.414-.347 1.031-.399 2.175-.057 1.247-.069 1.617-.069 4.787s.012 3.54.069 4.787c.052 1.144.24 1.761.399 2.175.203.535.445.918.849 1.322.404.404.787.646 1.322.849.414.159 1.031.347 2.175.399 1.247.057 1.617.069 4.787.069s3.54-.012 4.787-.069c1.144-.052 1.761-.24 2.175-.399.535-.203.918-.445 1.322-.849.404-.404.646-.787.849-1.322.159-.414.347-1.031.399-2.175.057-1.247.069-1.617.069-4.787s-.012-3.54-.069-4.787c-.052-1.144-.24-1.761-.399-2.175-.203-.535-.445-.918-.849-1.322-.404-.404-.787-.646-1.322-.849-.414-.159-1.031-.347-2.175-.399-1.247-.057-1.617-.069-4.787-.069zM12 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324zm0 10.162a3.999 3.999 0 1 1 0-7.998 3.999 3.999 0 0 1 0 7.998zm6.406-11.845a1.44 1.44 0 1 1 0-2.881 1.44 1.44 0 0 1 0 2.881z"/>
                </svg>
            </a>
        </div>
    </div>
</footer>

@endsection
