<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unified Pack Group - Secure Access</title>

    <!-- Tailwind (Use local build in production) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: radial-gradient(circle at top right, #0f172a, #1e293b, #020617);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.6);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-up {
            animation: fadeIn 0.7s ease-out forwards;
        }
    </style>
</head>

<body class="min-h-screen flex flex-col items-center justify-center text-slate-200 px-4">

    <main class="w-full max-w-md text-center animate-up">

        <!-- Logo -->
        <div class="mb-6 flex justify-center">
            <img src="/logo.png" alt="Unified Pack Group Logo" class="h-12 opacity-90">
        </div>

        <!-- Header -->
        <header class="mb-8">
            <h1 class="text-3xl md:text-4xl font-bold text-white mb-2">
                Unified Pack Group
            </h1>
            <div class="h-1 w-16 bg-blue-600 mx-auto rounded-full mb-4"></div>
            <p class="text-slate-400 text-xs uppercase tracking-widest">
                Secure Mail Gateway
            </p>
        </header>

        <!-- Card -->
        <div class="glass-card p-8 md:p-10 rounded-2xl transition-all duration-500 hover:border-blue-500/30">

            <!-- CTA -->
            <a href="/webmail"
               class="w-full inline-flex items-center justify-center px-6 py-4 font-semibold text-white bg-blue-700 rounded-xl hover:bg-blue-600 transition-all duration-300 hover:shadow-lg hover:shadow-blue-500/20 focus:ring-2 focus:ring-blue-400">

                Launch Webmail

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-5 w-5 ml-2 transition-transform duration-300"
                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>

            <!-- Microcopy -->
            <p class="mt-4 text-sm text-slate-400">
                Access your official company email securely using your credentials.
            </p>

            <!-- Security Notice -->
            <div class="mt-6 flex items-center justify-center space-x-2 text-slate-500 text-xs">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd"
                          d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2V7a3 3 0 10-6 0v2h6z"
                          clip-rule="evenodd" />
                </svg>
                <span>SSL Secured • Authorized Personnel Only</span>
            </div>

            <!-- Support -->
            <div class="mt-6 text-xs text-slate-500">
                Having trouble?
                <a href="mailto:support@eslctg.com"
                   class="text-blue-400 hover:text-blue-300 transition-colors">
                    Contact IT Support
                </a>
            </div>

        </div>

        <!-- Footer -->
        <footer class="mt-10 text-slate-600 text-[10px] uppercase tracking-widest leading-relaxed">
            &copy; 2026 Unified Pack Group 
            <span class="mx-2">|</span> 
            Technology Partner: 
            <a href="https://www.eslctg.com" 
               target="_blank"
               class="hover:text-blue-400 transition-colors border-b border-transparent hover:border-blue-400">
               E-Vision Software Ltd
            </a>
        </footer>

    </main>

</body>
</html>