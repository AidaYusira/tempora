@extends('layouts.app')

@section('content')
<!-- BACKGROUND COKLAT SOFT -->
<div class="min-h-screen bg-[#d4c3b3] relative overflow-hidden">
    
    <!-- HERO SECTION -->
    <div class="relative bg-[#d4c3b3] overflow-hidden border-b border-[#b8a590]">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1596402184320-417e7178b2cd?q=80&w=2000&auto=format&fit=crop" alt="Candi" class="w-full h-full object-cover opacity-30 mix-blend-multiply">
            <div class="absolute inset-0 bg-gradient-to-r from-[#d4c3b3] via-[#d4c3b3]/80 to-transparent"></div>
        </div>

        <div class="relative container mx-auto px-8 py-16 max-w-6xl z-10">
            <div class="max-w-2xl">
                <div class="flex items-center gap-2 mb-4">
                    <span class="w-12 h-[2px] bg-[#5c4033]"></span>
                    <span class="text-[#5c4033] font-semibold tracking-widest text-sm uppercase">Uji Pengetahuan</span>
                </div>
                
                <h1 class="text-5xl md:text-6xl font-serif font-bold text-[#1b263b] mb-4 leading-tight drop-shadow-sm">
                    History Quiz
                </h1>
                <p class="text-lg text-[#4a3b2c] leading-relaxed font-medium">
                    Uji seberapa dalam pengetahuanmu tentang sejarah dan kekayaan budaya Nusantara.
                </p>
            </div>
        </div>
    </div>

    <!-- AREA KUIS -->
    <div class="container mx-auto px-4 max-w-5xl py-12 relative z-10">
        
        <!-- Card Kuis Utama -->
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden border border-[#e8dcc5]">
            
            <!-- Top Bar Kuis (Navy) -->
            <div class="flex flex-wrap justify-between items-center bg-[#1b263b] p-4 text-white border-b-4 border-[#b48c4b]">
                <div class="flex items-center gap-4">
                    <span class="bg-white/10 px-4 py-1.5 rounded-full text-sm font-semibold border border-white/20">Budaya Nusantara</span>
                    <span class="bg-[#b48c4b]/20 text-[#b48c4b] px-3 py-1.5 rounded-full text-sm font-bold border border-[#b48c4b]/30 flex items-center gap-1">
                        🔥 3 Streak
                    </span>
                </div>
                
                <div class="flex items-center gap-6 mt-2 md:mt-0">
                    <div class="flex items-center gap-2">
                        <span class="text-gray-300 text-sm">Skor:</span>
                        <span class="font-bold text-xl" id="live-score">0</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-[#b48c4b]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="font-bold text-lg" id="timer-display">00:45</span>
                    </div>
                    <div class="text-sm text-gray-300">Pertanyaan <span id="current-q-num" class="text-white font-bold text-lg">1</span> / 10</div>
                </div>
            </div>

            <!-- Konten Kuis -->
            <div class="flex flex-col md:flex-row">
                
                <!-- KIRI: Soal, Pilihan, & Tombol Navigasi -->
                <div class="md:w-3/4 p-6 md:p-10 flex flex-col">
                    
                    <!-- Area Pertanyaan -->
                    <div id="quiz-container" class="flex-grow">
                        <!-- Dirender oleh JS -->
                    </div>

                    <!-- Tombol Navigasi (Dipindah ke Bawah Pilihan Ganda) -->
                    <div class="flex justify-between items-center mt-8 pt-6 border-t border-gray-200">
                        <button onclick="skipQuestion()" class="px-6 py-3 text-sm font-bold text-[#1b263b] bg-gray-100 hover:bg-gray-200 rounded-xl transition shadow-sm border border-gray-300">
                            Lewati Soal
                        </button>
                        
                        <button id="btn-next" class="px-8 py-3 bg-[#1b263b] text-white font-bold rounded-xl hover:bg-[#b48c4b] transition shadow-md flex justify-center items-center gap-2">
                            Selanjutnya &rarr;
                        </button>
                    </div>
                </div>

                <!-- KANAN: Navigasi Soal (Hanya Kotak Angka) -->
                <div class="md:w-1/4 bg-[#fcfaf6] border-l border-[#e8dcc5] p-6 flex flex-col">
                    <h3 class="font-bold text-[#1b263b] mb-6 text-center text-sm uppercase tracking-wider">Navigasi Soal</h3>
                    
                    <div id="nav-grid" class="grid grid-cols-2 gap-3 mb-8">
                        <!-- Tombol nomor dirender lewat JS -->
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const questions = @json($quiz->questions);
        let currentIdx = 0;
        let userAnswers = {};

        const container = document.getElementById('quiz-container');
        const btnNext = document.getElementById('btn-next');
        const navGrid = document.getElementById('nav-grid');
        const currentQNum = document.getElementById('current-q-num');

        function render() {
            const q = questions[currentIdx];
            currentQNum.innerText = currentIdx + 1;

            // Cek apakah image_url ada dan memanggil folder lokal
            let imgHtml = q.image_url ? `
                <div class="mb-6 rounded-xl overflow-hidden border border-gray-200 shadow-sm relative h-48 md:h-64">
                    <img src="{{ asset('images') }}/${q.image_url}" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                </div>
            ` : '';

            let html = `
                <div class="animate-fade-in">
                    ${imgHtml}
                    <h2 class="text-2xl font-serif font-bold text-[#1b263b] mb-8 leading-snug">${q.question_text}</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        ${renderOption('a', q.option_a)}
                        ${renderOption('b', q.option_b)}
                        ${renderOption('c', q.option_c)}
                        ${renderOption('d', q.option_d)}
                    </div>
                </div>
            `;
            container.innerHTML = html;
            renderNav();
        }

        function renderOption(letter, text) {
            const isChecked = userAnswers[currentIdx] === letter;
            const bgClass = isChecked ? 'border-2 border-[#b48c4b] bg-[#fcfaf6] shadow-md text-[#1b263b]' : 'border border-gray-200 bg-white hover:border-[#b48c4b] text-gray-700';
            const circleClass = isChecked ? 'bg-[#b48c4b] text-white' : 'bg-gray-100 text-gray-500';

            return `
                <div onclick="selectOption('${letter}')" class="flex items-center p-4 rounded-xl cursor-pointer transition-all duration-200 ${bgClass}">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm ${circleClass} mr-4 shrink-0">
                        ${letter.toUpperCase()}
                    </div>
                    <span class="font-semibold text-sm">${text}</span>
                </div>
            `;
        }

        window.selectOption = function(letter) {
            userAnswers[currentIdx] = letter;
            render();
        }

        function renderNav() {
            navGrid.innerHTML = '';
            questions.forEach((q, index) => {
                const isAnswered = userAnswers[index] !== undefined;
                const isActive = index === currentIdx;
                
                let btnClass = 'w-full aspect-square rounded-xl font-bold text-lg flex items-center justify-center transition ';
                if (isActive) {
                    btnClass += 'bg-[#1b263b] text-white shadow-lg';
                } else if (isAnswered) {
                    btnClass += 'bg-[#b48c4b] text-white';
                } else {
                    btnClass += 'bg-white border border-gray-300 text-gray-600 hover:border-[#b48c4b]';
                }

                const btn = document.createElement('button');
                btn.className = btnClass;
                btn.innerText = index + 1;
                btn.onclick = () => { currentIdx = index; render(); };
                navGrid.appendChild(btn);
            });
        }

        window.skipQuestion = function() {
            if (currentIdx < questions.length - 1) {
                currentIdx++;
                render();
            }
        }

        btnNext.addEventListener('click', function() {
            if (currentIdx < questions.length - 1) {
                currentIdx++;
                render();
            } else {
                // Selesai
                let correctCount = 0;
                questions.forEach((q, index) => {
                    if (userAnswers[index] === q.correct_answer) correctCount++;
                });
                let finalScore = Math.round((correctCount / questions.length) * 100);
                
                fetch('/quiz/save-score', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ score: finalScore, correct_answers: correctCount, total_questions: questions.length })
                });

                container.innerHTML = `
                    <div class="text-center py-10 flex flex-col items-center justify-center h-full animate-fade-in">
                        <div class="text-6xl font-bold text-[#1b263b] mb-4">${finalScore}</div>
                        <p class="text-gray-500 mb-2">Skor Akhir Kamu</p>
                        <h2 class="text-2xl font-serif font-bold text-[#1b263b] mb-8">${finalScore >= 70 ? 'Luar Biasa!' : 'Terus Belajar Ya!'}</h2>
                        <a href="/quiz" class="bg-[#1b263b] text-white px-8 py-3 rounded-xl font-bold hover:bg-[#b48c4b] transition shadow-md">Ulangi Kuis</a>
                    </div>
                `;
                // Sembunyikan tombol navigasi bawah
                document.querySelector('button[onclick="skipQuestion()"]').style.display = 'none';
                btnNext.style.display = 'none';
                currentQNum.innerText = questions.length;
            }
        });

        // Timer Visual
        let timeLeft = 45;
        const timerDisplay = document.getElementById('timer-display');
        setInterval(() => {
            if(timeLeft > 0) {
                timeLeft--;
                let m = Math.floor(timeLeft / 60).toString().padStart(2, '0');
                let s = (timeLeft % 60).toString().padStart(2, '0');
                timerDisplay.innerText = `${m}:${s}`;
            }
        }, 1000);

        render();
    });
</script>

<style>
    @keyframes fadeIn {
        from { opacity: 0; transform: scale(0.98); }
        to { opacity: 1; transform: scale(1); }
    }
    .animate-fade-in {
        animation: fadeIn 0.3s ease-out forwards;
    }
</style>

@auth
<script>
    fetch('/history/save', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ item_id: 0, item_type: 'quiz', title: 'History Quiz' })
    });
</script>
@endauth

@endsection