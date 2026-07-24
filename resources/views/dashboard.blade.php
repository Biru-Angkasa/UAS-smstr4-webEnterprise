<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- ========== PROFIL, DATA DIRI, INFO LOKER, CV ========== --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <div class="flex flex-col lg:flex-row gap-6">
                        
                        {{-- Kolom Kiri: Foto + Data Diri --}}
                        <div class="flex flex-col sm:flex-row items-center gap-6 flex-1">
                            <div class="shrink-0">
                                <img src="{{ asset('images/foto.jpg') }}"
                                    alt="Tian Maysa"
                                    class="w-40 h-40 object-cover rounded-full border-4 border-gray-200 shadow-md">
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-gray-800 mb-3">Data Diri</h3>
                                <ul class="space-y-2 text-gray-700">
                                    <li><strong>Nama:</strong> Tian Maysa</li>
                                    <li><strong>NIM:</strong> 2402600031</li>
                                    <li><strong>Kelas:</strong> STI/MALAM</li>
                                    <li><strong>Pelajaran:</strong> Web-Enterprise</li>
                                </ul>
                            </div>
                        </div>

                        {{-- Kolom Kanan: Info Loker & Download CV --}}
                        <div class="flex-1 border-t lg:border-t-0 lg:border-l border-gray-200 pt-4 lg:pt-0 lg:pl-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-3">💼 Siapa tau ada info loker</h3>
                            
                            <ul class="space-y-3 text-sm">
                                <li class="border-b pb-2">
                                    <span class="font-semibold">NETWORK & TECHNICAL SUPPORT ENGINEER I FIBER OPTIC SPECIALIST</span><br>
                                    <span class="text-gray-500">Seorang Technical Support & Network Engineer praktis yang adaptif, siap memberikan kontribusi penuh dalam pemeliharaan infrastruktur jaringan dan optimalisasi layanan purnajual (after-sales). Memiliki fleksibilitas waktu yang baik untuk menjalankan tanggung jawab profesional secara profesional di samping komitmen perkuliahan yang sedang berjalan.</span><br>                                    
                                </li>
                                <div class="mt-6">
                                    <a href="{{ asset('files/cv.pdf') }}"
                                    download
                                    class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow">
                                    ⬇ Download CV
                                </a>
                                <p class="text-xs text-gray-400 mt-1">Klik untuk mengunduh Curriculum Vitae</p>
                            </div>
                            <span class="font-semibold"><a href="https://www.linkedin.com/in/tian-maysa/" target="_blank" class="text-blue-600 hover:text-blue-700">LinkedIn</a></span>
                            <span class="font-semibold">| <a href="https://www.instagram.com/yaanmys/" target="_blank" class="text-blue-600 hover:text-blue-700">Instagram</a></span>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            {{-- ========== TYPING TEST ALA 10FASTFINGERS ========== --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6"
                x-data="typingTest10FF()"
                x-init="initGame()">
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">⌨️ Typing Test Indonesia</h3>
                    <p class="text-sm text-gray-600 mb-4">Ketik kata yang muncul lalu tekan SPASI untuk lanjut. Timer mulai otomatis.</p>

                    {{-- Statistik --}}
                    <div class="flex flex-wrap items-center gap-4 mb-4">
                        <span class="font-bold">WPM: <span x-text="wpm" class="text-blue-600">0</span></span>
                        <span class="font-bold">Akurasi: <span x-text="accuracy" class="text-green-600">100</span>%</span>
                        <span class="font-bold">Waktu: <span x-text="timeLeft" class="text-red-600" :class="{'animate-pulse': timeLeft <= 5}">60</span>s</span>
                        <span class="text-sm text-gray-500">Highscore: <span x-text="highscoreWpm">0</span> WPM</span>
                    </div>

                    {{-- Area kata --}}
                    <div class="bg-gray-100 rounded-lg p-4 mb-4 font-mono text-lg leading-relaxed select-none max-h-48 overflow-y-auto border"
                        x-ref="wordArea">
                        <template x-for="(word, index) in words" :key="index">
                            <span class="inline-block mr-2 mb-1 px-1 rounded"
                                :class="{
                                    'bg-green-200 text-green-800': index < currentIndex && word === typedWords[index],
                                    'bg-red-200 text-red-800': index < currentIndex && word !== typedWords[index],
                                    'bg-yellow-200 text-yellow-800': index === currentIndex,
                                    'text-gray-500': index > currentIndex
                                }"
                                x-text="word"></span>
                        </template>
                    </div>

                    {{-- Input yang terlihat --}}
                    <div class="flex items-center gap-2 mb-4">
                        <input type="text" 
                            x-ref="typingInput"
                            x-model="currentInput"
                            @keydown="handleKeydown($event)"
                            placeholder="Ketik kata di sini..."
                            class="flex-1 border rounded px-4 py-2 text-lg font-mono focus:outline-none focus:ring-2 focus:ring-blue-300"
                            :disabled="gameOver"
                            autofocus>
                        <button @click="resetGame()" 
                                class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Ulang
                        </button>
                    </div>

                    {{-- Hasil akhir --}}
                    <div x-show="gameOver" class="text-center mt-3 bg-gray-50 rounded p-3">
                        <p class="text-lg font-bold">Hasil</p>
                        <p>WPM: <span x-text="wpm" class="text-blue-600 font-bold"></span></p>
                        <p>Akurasi: <span x-text="accuracy" class="text-green-600 font-bold"></span>%</p>
                        <p>Karakter Benar: <span x-text="correctChars"></span> | Salah: <span x-text="incorrectChars"></span></p>
                        <p x-show="wpm > highscoreWpm" class="text-yellow-600 font-bold mt-1">🏆 New Highscore!</p>
                    </div>
                </div>
            </div>

            {{-- ========== GAME TEMBAK-TEMBAKAN ========== --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6"
                 x-data="shootingGame()">
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-3">🔫 Game Tembak Target</h3>
                    <p class="text-sm text-gray-600 mb-4">Klik target secepat mungkin! Waktu 30 detik.</p>
                    
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-lg font-bold">Skor: <span x-text="score" class="text-blue-600">0</span></span>
                        <span class="text-lg font-bold">Waktu: <span x-text="timeLeft" class="text-red-600">30</span>s</span>
                        <span class="text-sm text-gray-500">Highscore: <span x-text="highscore">0</span></span>
                    </div>

                    <div class="relative w-full h-64 bg-gray-900 rounded-lg overflow-hidden cursor-crosshair"
                         @click="missTarget($event)"
                         x-ref="gameArea">
                        
                        <button x-show="!gameActive && !gameOver" 
                                @click="startGame()"
                                class="absolute inset-0 m-auto w-32 h-12 bg-green-500 hover:bg-green-600 text-white font-bold rounded-lg shadow-lg z-10">
                            MULAI
                        </button>

                        <div x-show="targetVisible && gameActive"
                             @click.stop="hitTarget()"
                             :style="'left: ' + targetX + 'px; top: ' + targetY + 'px;'"
                             class="absolute w-12 h-12 bg-red-500 rounded-full shadow-lg transform -translate-x-1/2 -translate-y-1/2 transition-all duration-75 hover:scale-110 cursor-pointer flex items-center justify-center text-white font-bold">
                            🎯
                        </div>

                        <div x-show="gameOver"
                             class="absolute inset-0 bg-gray-800 bg-opacity-80 flex flex-col items-center justify-center text-white z-20">
                            <p class="text-2xl font-bold mb-2">WAKTU HABIS!</p>
                            <p class="mb-1">Skor Kamu: <span x-text="score" class="text-yellow-300 font-bold"></span></p>
                            <p class="mb-4">Highscore: <span x-text="highscore" class="text-yellow-300 font-bold"></span></p>
                            <button @click="startGame()"
                                    class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-6 rounded-lg">
                                Main Lagi
                            </button>
                        </div>
                    </div>
                    <p class="text-xs text-gray-400 mt-2">Klik target 🎯, jangan klik area kosong!</p>
                </div>
            </div>

           {{-- ========== GAME SNAKE (ULER) ========== --}}
<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg"
     x-data="snakeGame()">
    <div class="p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-3">🐍 Game Snake (Uler)</h3>
        <p class="text-sm text-gray-600 mb-4">Gunakan tombol panah (↑ ↓ ← →) untuk menggerakkan ular. Makan makanan (🔴) untuk menambah skor!</p>
        
        <div class="flex flex-wrap items-start gap-4 mb-4">
            <div class="flex gap-4 items-center">
                <span class="font-bold">Skor: <span x-text="score" class="text-green-600">0</span></span>
                <span class="text-sm text-gray-500">Highscore: <span x-text="highscore">0</span></span>
            </div>
            <button @click="startGame()" 
                    x-show="!gameActive"
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-4 rounded">
                Mulai
            </button>
            <button @click="resetGame()" 
                    x-show="gameActive || gameOver"
                    class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-1 px-4 rounded">
                Restart
            </button>
        </div>

        <div class="flex justify-center">
            <canvas x-ref="canvas" width="400" height="400" 
                    class="border-2 border-gray-300 bg-gray-900 rounded-lg shadow-inner focus:outline-none"
                    tabindex="0"
                    @keydown="handleKey($event)"></canvas>
        </div>
        <p class="text-xs text-gray-400 mt-2 text-center">Klik area game lalu gunakan arrow key untuk bermain.</p>
        
        <div x-show="gameOver" class="text-center mt-3">
            <p class="text-red-500 font-bold text-lg">Game Over! Skor akhir: <span x-text="score"></span></p>
        </div>
    </div>
</div>
{{-- ========== SCRIPT TYPING TEST (10FASTFINGERS) ========== --}}
<script>
    function typingTest10FF() {
        return {
            // Daftar kata Indonesia (diambil dari list umum, bisa kamu tambahkan)
            wordPool: [
                'rumah', 'makan', 'minum', 'belajar', 'komputer', 'jaringan',
                'internet', 'aplikasi', 'pemrograman', 'database', 'server',
                'client', 'teknologi', 'informasi', 'keamanan', 'cloud',
                'data', 'sistem', 'operasi', 'jendela', 'pintu', 'meja',
                'kursi', 'laptop', 'mouse', 'keyboard', 'layar', 'printer',
                'telepon', 'gawai', 'cerdas', 'digital', 'kreatif', 'inovatif',
                'solusi', 'masalah', 'proyek', 'tugas', 'ujian', 'nilai',
                'semester', 'kuliah', 'daring', 'luring', 'video', 'audio',
                'grafis', 'animasi', 'tulisan', 'artikel', 'berita', 'cuaca',
                'olahraga', 'musik', 'film', 'buku', 'perpustakaan', 'sekolah',
                'universitas', 'fakultas', 'jurusan', 'program', 'studi',
                'riset', 'inovasi', 'startup', 'bisnis', 'manajemen', 'wirausaha',
                'pemasaran', 'keuangan', 'akuntansi', 'hukum', 'kesehatan',
                'dokter', 'insinyur', 'guru', 'dosen', 'mahasiswa', 'pelajar'
            ],
            words: [],           // array kata yang harus diketik (100 kata)
            typedWords: [],      // kata yang sudah diketik
            currentIndex: 0,     // posisi kata yang sedang diketik
            currentInput: '',    // input saat ini (belum di-submit sebagai kata)
            timeLeft: 60,
            timerInterval: null,
            gameStarted: false,
            gameOver: false,
            correctChars: 0,
            incorrectChars: 0,
            highscoreWpm: parseInt(localStorage.getItem('typing10ffHighscore') || 0),

            initGame() {
                this.generateWords();
                this.resetState();
                this.highscoreWpm = parseInt(localStorage.getItem('typing10ffHighscore') || 0);
                this.$nextTick(() => this.$refs.typingInput.focus());
            },

            generateWords() {
                const pool = [...this.wordPool];
                const wordCount = 100; // jumlah kata yang ditampilkan
                const result = [];
                for (let i = 0; i < wordCount; i++) {
                    const randomIndex = Math.floor(Math.random() * pool.length);
                    result.push(pool[randomIndex]);
                }
                this.words = result;
                this.typedWords = new Array(wordCount).fill('');
            },

            resetState() {
                this.timeLeft = 60;
                this.currentIndex = 0;
                this.currentInput = '';
                this.correctChars = 0;
                this.incorrectChars = 0;
                this.gameStarted = false;
                this.gameOver = false;
                clearInterval(this.timerInterval);
            },

            resetGame() {
                this.generateWords();
                this.resetState();
                this.$nextTick(() => this.$refs.typingInput.focus());
            },

            startTimer() {
                if (this.gameStarted) return;
                this.gameStarted = true;
                this.timerInterval = setInterval(() => {
                    if (this.timeLeft > 0) {
                        this.timeLeft--;
                    } else {
                        this.endGame();
                    }
                }, 1000);
            },

            handleKeydown(event) {
                if (this.gameOver) return;

                // Mulai timer pada ketikan pertama
                if (!this.gameStarted) {
                    this.startTimer();
                }

                const key = event.key;
                
                // Abaikan tombol khusus
                if (key.length > 1 && key !== 'Backspace' && key !== ' ') return;

                if (key === ' ') {
                    event.preventDefault();
                    this.submitWord();
                } else if (key === 'Backspace') {
                    // Biarkan backspace bekerja normal di input
                    return;
                } else {
                    // Karakter biasa, biarkan input menangkapnya
                    return;
                }
            },

            submitWord() {
                const typed = this.currentInput.trim();
                if (typed === '') {
                    // Jika spasi ditekan tanpa mengetik, abaikan dan jangan maju
                    return;
                }

                const currentWord = this.words[this.currentIndex];
                
                // Simpan kata yang diketik
                this.typedWords[this.currentIndex] = typed;
                
                // Hitung karakter benar/salah
                for (let i = 0; i < Math.max(typed.length, currentWord.length); i++) {
                    if (i < typed.length && i < currentWord.length) {
                        if (typed[i] === currentWord[i]) {
                            this.correctChars++;
                        } else {
                            this.incorrectChars++;
                        }
                    } else if (i < typed.length) {
                        // karakter ekstra di input
                        this.incorrectChars++;
                    } else {
                        // karakter hilang dari input
                        this.incorrectChars++;
                    }
                }

                // Pindah ke kata berikutnya
                this.currentIndex++;
                this.currentInput = '';

                // Cek apakah semua kata sudah diketik
                if (this.currentIndex >= this.words.length) {
                    this.endGame();
                }
            },

            endGame() {
                this.gameStarted = false;
                this.gameOver = true;
                clearInterval(this.timerInterval);
                
                // Simpan highscore
                if (this.wpm > this.highscoreWpm) {
                    this.highscoreWpm = this.wpm;
                    localStorage.setItem('typing10ffHighscore', this.wpm);
                }
            },

            // Computed properties
            get wpm() {
                if (!this.gameStarted && !this.gameOver) return 0;
                // WPM = (jumlah karakter benar / 5) / (waktu yang telah berlalu dalam menit)
                const minutes = (60 - this.timeLeft) / 60;
                if (minutes <= 0) return 0;
                return Math.round((this.correctChars / 5) / minutes);
            },

            get accuracy() {
                const total = this.correctChars + this.incorrectChars;
                if (total === 0) return 100;
                return Math.round((this.correctChars / total) * 100);
            },

            focusInput() {
                this.$refs.typingInput.focus();
            }
        }
    }
</script>

    {{-- ========== SCRIPT GAME TEMBAK ========== --}}
    <script>
        function shootingGame() {
            return {
                score: 0,
                timeLeft: 30,
                targetVisible: false,
                targetX: 100,
                targetY: 100,
                gameActive: false,
                gameOver: false,
                timerInterval: null,
                highscore: parseInt(localStorage.getItem('shootingHighscore') || 0),

                startGame() {
                    this.score = 0;
                    this.timeLeft = 30;
                    this.gameActive = true;
                    this.gameOver = false;
                    this.moveTarget();
                    this.startTimer();
                },

                startTimer() {
                    clearInterval(this.timerInterval);
                    this.timerInterval = setInterval(() => {
                        if (this.timeLeft > 0) {
                            this.timeLeft--;
                        } else {
                            this.endGame();
                        }
                    }, 1000);
                },

                moveTarget() {
                    if (!this.gameActive) return;
                    const area = this.$refs.gameArea;
                    const maxX = area.clientWidth - 30;
                    const maxY = area.clientHeight - 30;
                    this.targetX = Math.floor(Math.random() * maxX) + 15;
                    this.targetY = Math.floor(Math.random() * maxY) + 15;
                    this.targetVisible = true;
                },

                hitTarget() {
                    if (!this.gameActive) return;
                    this.score += 10;
                    this.targetVisible = false;
                    this.moveTarget();
                },

                missTarget(event) {
                    if (!this.gameActive) return;
                    if (!event.target.classList.contains('bg-red-500') && !event.target.closest('.bg-red-500')) {
                        this.score = Math.max(0, this.score - 5);
                    }
                },

                endGame() {
                    this.gameActive = false;
                    this.gameOver = true;
                    this.targetVisible = false;
                    clearInterval(this.timerInterval);
                    if (this.score > this.highscore) {
                        this.highscore = this.score;
                        localStorage.setItem('shootingHighscore', this.score);
                    }
                }
            }
        }
    </script>

    {{-- ========== SCRIPT GAME SNAKE (KEPALA FOTO) ========== --}}
<script>
    function snakeGame() {
        return {
            canvas: null,
            ctx: null,
            gridSize: 20,
            tileCount: 20,
            snake: [{x: 10, y: 10}],
            food: {x: 15, y: 15},
            dx: 1,
            dy: 0,
            score: 0,
            gameActive: false,
            gameOver: false,
            gameInterval: null,
            highscore: parseInt(localStorage.getItem('snakeHighscore') || 0),
            headImage: null,  // untuk foto kepala

            init() {
                this.canvas = this.$refs.canvas;
                this.ctx = this.canvas.getContext('2d');
                this.highscore = parseInt(localStorage.getItem('snakeHighscore') || 0);

                // Load foto kepala
                this.headImage = new Image();
                this.headImage.src = '{{ asset("images/foto.jpg") }}';
                this.headImage.onload = () => this.draw(); // gambar ulang setelah foto siap
                this.draw();
            },

            startGame() {
                if (this.gameActive) return;
                this.resetGame();
                this.gameActive = true;
                this.gameOver = false;
                this.dx = 1;
                this.dy = 0;
                this.gameInterval = setInterval(() => this.update(), 100);
                this.$nextTick(() => this.canvas.focus());
            },

            resetGame() {
                clearInterval(this.gameInterval);
                this.gameActive = false;
                this.gameOver = false;
                this.snake = [{x: 10, y: 10}];
                this.dx = 1;
                this.dy = 0;
                this.score = 0;
                this.generateFood();
                this.draw();
            },

            update() {
                if (!this.gameActive) return;
                
                const head = {...this.snake[0]};
                head.x += this.dx;
                head.y += this.dy;

                if (head.x < 0 || head.x >= this.tileCount || head.y < 0 || head.y >= this.tileCount) {
                    this.endGame();
                    return;
                }

                if (this.snake.some(segment => segment.x === head.x && segment.y === head.y)) {
                    this.endGame();
                    return;
                }

                this.snake.unshift(head);

                if (head.x === this.food.x && head.y === this.food.y) {
                    this.score += 10;
                    this.generateFood();
                } else {
                    this.snake.pop();
                }

                this.draw();
            },

            generateFood() {
                const max = this.tileCount - 1;
                let newFood;
                do {
                    newFood = {
                        x: Math.floor(Math.random() * this.tileCount),
                        y: Math.floor(Math.random() * this.tileCount)
                    };
                } while (this.snake.some(segment => segment.x === newFood.x && segment.y === newFood.y));
                this.food = newFood;
            },

            draw() {
                if (!this.ctx) return;
                const ctx = this.ctx;
                const size = this.canvas.width / this.tileCount; // ukuran 1 sel = 20px

                // Background
                ctx.fillStyle = '#1a202c';
                ctx.fillRect(0, 0, this.canvas.width, this.canvas.height);

                // Gambar badan ular (tanpa kepala)
                ctx.fillStyle = '#68d391';
                for (let i = 1; i < this.snake.length; i++) {
                    const segment = this.snake[i];
                    ctx.fillRect(segment.x * size + 1, segment.y * size + 1, size - 2, size - 2);
                }

                // Gambar kepala ular (foto bulat)
                if (this.snake.length > 0) {
                    const head = this.snake[0];
                    const x = head.x * size + size / 2;
                    const y = head.y * size + size / 2;
                    const radius = size / 2 - 1;

                    ctx.save();
                    ctx.beginPath();
                    ctx.arc(x, y, radius, 0, 2 * Math.PI);
                    ctx.closePath();
                    ctx.clip();

                    if (this.headImage && this.headImage.complete) {
                        ctx.drawImage(this.headImage, head.x * size, head.y * size, size, size);
                    } else {
                        // fallback jika foto belum siap
                        ctx.fillStyle = '#38a169';
                        ctx.fill();
                    }
                    ctx.restore();
                }

                // Gambar makanan
                ctx.fillStyle = '#f56565';
                ctx.beginPath();
                ctx.arc(
                    this.food.x * size + size / 2,
                    this.food.y * size + size / 2,
                    size / 2 - 2,
                    0,
                    2 * Math.PI
                );
                ctx.fill();
            },

            handleKey(e) {
                if (!this.gameActive) return;
                const key = e.key;
                e.preventDefault();
                
                if (key === 'ArrowUp' && this.dy === 0) {
                    this.dx = 0; this.dy = -1;
                } else if (key === 'ArrowDown' && this.dy === 0) {
                    this.dx = 0; this.dy = 1;
                } else if (key === 'ArrowLeft' && this.dx === 0) {
                    this.dx = -1; this.dy = 0;
                } else if (key === 'ArrowRight' && this.dx === 0) {
                    this.dx = 1; this.dy = 0;
                }
            },

            endGame() {
                this.gameActive = false;
                this.gameOver = true;
                clearInterval(this.gameInterval);
                if (this.score > this.highscore) {
                    this.highscore = this.score;
                    localStorage.setItem('snakeHighscore', this.score);
                }
                this.draw();
            }
        }
    }
</script>
</x-app-layout>