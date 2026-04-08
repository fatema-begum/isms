<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ISMS Admin - The Digital Registrar</title>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "inverse-surface": "#263142",
                        "surface-dim": "#cfdaf1",
                        "surface": "#f9f9ff",
                        "on-error": "#ffffff",
                        "surface-variant": "#d8e3fa",
                        "surface-container": "#e7eeff",
                        "surface-tint": "#455f88",
                        "inverse-on-surface": "#ebf1ff",
                        "surface-container-lowest": "#ffffff",
                        "tertiary-container": "#7d3500",
                        "on-tertiary": "#ffffff",
                        "on-tertiary-container": "#ffa473",
                        "on-surface-variant": "#42474f",
                        "on-tertiary-fixed-variant": "#773200",
                        "outline-variant": "#c2c7d1",
                        "surface-bright": "#f9f9ff",
                        "secondary-fixed-dim": "#83d8a6",
                        "tertiary-fixed-dim": "#ffb68f",
                        "error": "#ba1a1a",
                        "on-secondary-container": "#167249",
                        "on-secondary-fixed": "#002111",
                        "primary-fixed": "#d6e3ff",
                        "on-secondary": "#ffffff",
                        "tertiary": "#5a2400",
                        "error-container": "#ffdad6",
                        "on-primary-fixed": "#001b3c",
                        "on-error-container": "#93000a",
                        "on-tertiary-fixed": "#331100",
                        "on-primary-container": "#a1bbea",
                        "on-background": "#111c2c",
                        "background": "#f9f9ff",
                        "outline": "#727780",
                        "primary-container": "#304b73",
                        "surface-container-high": "#dee8ff",
                        "surface-container-low": "#f0f3ff",
                        "secondary-fixed": "#9ff5c1",
                        "secondary-container": "#9ff5c1",
                        "surface-container-highest": "#d8e3fa",
                        "on-secondary-fixed-variant": "#005231",
                        "tertiary-fixed": "#ffdbca",
                        "inverse-primary": "#adc7f7",
                        "primary": "#17345b",
                        "on-surface": "#111c2c",
                        "primary-fixed-dim": "#adc7f7",
                        "on-primary-fixed-variant": "#2d476f",
                        "secondary": "#0a6c44",
                        "on-primary": "#ffffff"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "fontFamily": {
                        "headline": ["Manrope"],
                        "body": ["Inter"],
                        "label": ["Inter"]
                    },
                    "fontSize": {
                        "xs": ["0.75rem", { "lineHeight": "1rem" }], // 12px
                        "sm": ["0.8125rem", { "lineHeight": "1.125rem" }], // 13px
                        "base": ["0.875rem", { "lineHeight": "1.25rem" }], // 14px
                        "lg": ["1rem", { "lineHeight": "1.5rem" }], // 16px
                        "xl": ["1.125rem", { "lineHeight": "1.75rem" }], // 18px
                        "2xl": ["1.25rem", { "lineHeight": "1.75rem" }], // 20px
                        "3xl": ["1.5rem", { "lineHeight": "2rem" }], // 24px
                        "4xl": ["1.875rem", { "lineHeight": "2.25rem" }], // 30px
                        "5xl": ["2.25rem", { "lineHeight": "2.5rem" }] // 36px
                    }
                },
            },
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f9f9ff; color: #111c2c; font-size: 0.8125rem; }
        .font-headline { font-family: 'Manrope', sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; font-size: 20px; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-surface selection:bg-primary-fixed selection:text-on-primary-fixed text-sm" x-data="{ sidebarOpen: false }">

    <!-- Sidebar -->
    @include('superadmin.body.sidebar')

    <!-- Header -->
    @include('superadmin.body.header')

    <!-- Main Content Canvas -->
    <main class="lg:ml-56 pt-14 flex flex-col min-h-screen transition-all duration-300">
        <div class="flex-1 p-4 lg:p-6">
            @yield('superadmin')
        </div>
        
        <!-- Footer -->
        @include('superadmin.body.footer')
    </main>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        @if(Session::has('message'))
            var type = "{{ Session::get('alert-type', 'info') }}";
            var message = {!! json_encode(Session::get('message')) !!};
    
            switch(type) {
                case 'info':
                    toastr.info(message);
                    break;
                case 'success':
                    toastr.success(message);
                    break;
                case 'warning':
                    toastr.warning(message);
                    break;
                case 'error':
                    toastr.error(message);
                    break;
            }
        @endif
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>

    <script>
        $('#class_id').on('change', function () {
            let classId = $(this).val();

            $('#section_id').html('<option value="">Loading...</option>');

            $.ajax({
                url: '/get-sections/' + classId,
                type: 'GET',
                success: function (data) {
                    $('#section_id').empty();
                    $('#section_id').append('<option value="">Select Section</option>');
                    
                    $.each(data, function (key, section) {
                        $('#section_id').append('<option value="'+ section.id +'">'+ section.section_name +'</option>');
                    });
                }
            });
        });
    </script>

    <script type="text/javascript">
      $(document).ready(function(){
          // Handle change event on class dropdown
          $('#class_id').change(function(){
              var classId = $(this).val();
              // Make Ajax request to get matching subjects
              $.ajax({
                  url: '/get-subjects/' + classId,
                  type: 'get',
                  success:function(data){
                      // Populate subject dropdown with returned data
                      $('#subject_id').empty().append('<option value="">Choose...</option>');
                      $.each(data.subjects, function(index, subject) {
                          $('#subject_id').append('<option value="'+ subject.id +'">'+ subject.subject_name +'</option>');
                      });
                  }
              });
          });

      });
    </script>

    <!-- AI ChatBot Floating Interface -->
    <div x-data="{ 
        isOpen: false, 
        messages: [{ role: 'bot', text: 'Hello! I am your Institutional AI Assistant. How can I help you today?' }],
        input: '',
        isLoading: false,
        submitQuery() {
            if (!this.input.trim() || this.isLoading) return;
            let query = this.input;
            this.messages.push({ role: 'user', text: query });
            this.input = '';
            this.isLoading = true;

            // Scroll to bottom
            setTimeout(() => {
                const el = document.getElementById('chat-scroll-area');
                el.scrollTop = el.scrollHeight;
            }, 50);

            fetch('{{ route('superadmin.chatbot.ask') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                },
                body: JSON.stringify({ message: query })
            })
            .then(res => res.json())
            .then(data => {
                this.messages.push({ role: 'bot', text: data.response });
                this.isLoading = false;
                setTimeout(() => {
                    const el = document.getElementById('chat-scroll-area');
                    el.scrollTop = el.scrollHeight;
                }, 50);
            })
            .catch(err => {
                this.messages.push({ role: 'bot', text: 'Sorry, I encountered an error. Please try again later.' });
                this.isLoading = false;
            });
        }
    }" class="fixed bottom-6 right-6 z-[9999] font-body" x-cloak>
        
        <!-- Bubble Button -->
        <button @click="isOpen = !isOpen" 
                :class="isOpen ? 'rotate-90 bg-error scale-90' : 'bg-primary hover:scale-110'"
                class="w-14 h-14 rounded-full flex items-center justify-center text-white shadow-2xl transition-all duration-300 transform active:scale-95">
            <template x-if="!isOpen">
                <span class="material-symbols-outlined !text-3xl">smart_toy</span>
            </template>
            <template x-if="isOpen">
                <span class="material-symbols-outlined !text-3xl">close</span>
            </template>
        </button>

        <!-- Chat Window -->
        <div x-show="isOpen" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-10 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 translate-y-10 scale-95"
             class="absolute bottom-20 right-0 w-[400px] max-w-[calc(100vw-2rem)] h-[600px] max-h-[calc(100vh-8rem)] bg-white/95 backdrop-blur-xl border border-slate-200/60 rounded-3xl shadow-[0_20px_50px_rgba(0,0,0,0.2)] flex flex-col overflow-hidden">
            
            <!-- Header -->
            <div class="bg-gradient-to-r from-primary to-[#2d476f] p-5 flex items-center gap-3">
                <div class="w-10 h-10 bg-white/20 backdrop-blur rounded-xl flex items-center justify-center text-white border border-white/20">
                    <span class="material-symbols-outlined !text-2xl animate-pulse">smart_toy</span>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-white leading-none">ISMS AI Assistant</h3>
                    <p class="text-[10px] text-white/70 mt-1 uppercase tracking-widest font-bold">Always Online</p>
                </div>
            </div>

            <!-- Messages Area -->
            <div id="chat-scroll-area" class="flex-1 overflow-y-auto p-5 space-y-4 bg-slate-50/50 scroll-smooth">
                <template x-for="msg in messages">
                    <div :class="msg.role === 'user' ? 'flex justify-end' : 'flex justify-start'">
                        <div :class="msg.role === 'user' ? 'bg-primary text-white rounded-2xl rounded-tr-none' : 'bg-white text-slate-800 border border-slate-100 rounded-2xl rounded-tl-none'"
                             class="px-4 py-3 max-w-[85%] shadow-sm transition-all animate-in fade-in slide-in-from-bottom-2 duration-300">
                             <p class="text-sm leading-relaxed" x-html="msg.text"></p>
                        </div>
                    </div>
                </template>
                <div x-show="isLoading" class="flex justify-start">
                    <div class="bg-white px-4 py-3 rounded-2xl rounded-tl-none border border-slate-100 shadow-sm flex items-center gap-2">
                        <div class="flex gap-1">
                            <span class="w-1.5 h-1.5 bg-slate-300 rounded-full animate-bounce"></span>
                            <span class="w-1.5 h-1.5 bg-slate-400 rounded-full animate-bounce delay-100"></span>
                            <span class="w-1.5 h-1.5 bg-slate-500 rounded-full animate-bounce delay-200"></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Input Area -->
            <div class="p-4 bg-white border-t border-slate-100">
                <div class="relative flex items-center">
                    <input type="text" 
                           x-model="input" 
                           @keydown.enter="submitQuery"
                           placeholder="Ask something about students, results..."
                           class="w-full bg-slate-100 border-none rounded-2xl py-3.5 pl-4 pr-14 text-sm font-medium focus:ring-2 focus:ring-primary/20 transition-all shadow-inner">
                    <button @click="submitQuery" 
                            class="absolute right-2 w-10 h-10 bg-primary text-white rounded-xl flex items-center justify-center hover:bg-[#0F4C81] transition-colors shadow-sm">
                        <span class="material-symbols-outlined !text-xl">send</span>
                    </button>
                </div>
                <div class="mt-3 flex gap-2 overflow-x-auto no-scrollbar pb-1">
                    <button @click="input = 'Student count'; submitQuery()" class="whitespace-nowrap px-3 py-1 bg-slate-50 border border-slate-200 rounded-full text-[10px] font-bold text-slate-500 hover:bg-slate-100 transition-colors">Total Students</button>
                    <button @click="input = 'Who are employee'; submitQuery()" class="whitespace-nowrap px-3 py-1 bg-slate-50 border border-slate-200 rounded-full text-[10px] font-bold text-slate-500 hover:bg-slate-100 transition-colors">Faculty Staff</button>
                    <button @click="input = 'Latest exam'; submitQuery()" class="whitespace-nowrap px-3 py-1 bg-slate-50 border border-slate-200 rounded-full text-[10px] font-bold text-slate-500 hover:bg-slate-100 transition-colors">Recent Exams</button>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
