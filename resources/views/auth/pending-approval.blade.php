<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pending Approval — NextPakistan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        @keyframes pulse-ring {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(234, 179, 8, 0.5); }
            70% { transform: scale(1); box-shadow: 0 0 0 16px rgba(234, 179, 8, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(234, 179, 8, 0); }
        }
        .pulse-icon { animation: pulse-ring 2.5s ease-in-out infinite; }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }
        .float { animation: float 3s ease-in-out infinite; }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-900 via-[#121212] to-gray-900 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md text-center">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 mb-10 group">
            <svg class="h-8 w-8 text-green-500" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M15 9H9v6h6V9zM7 7a2 2 0 00-2 2v6a2 2 0 002 2h10a2 2 0 002-2V9a2 2 0 00-2-2H7z" clip-rule="evenodd" />
                <path d="M9 2H7v3h2V2zm4 0h-2v3h2V2zm4 0h-2v3h2V2zm0 17h-2v3h2v-3zm-4 0h-2v3h2v-3zm-4 0H7v3h2v-3zM5 7H2v2h3V7zm0 4H2v2h3v-2zm0 4H2v2h3v-2zm14-8h3v2h-3V7zm0 4h3v2h-3v-2zm0 4h3v2h-3v-2z" />
            </svg>
            <span class="text-xl font-bold text-green-500 tracking-tight">NextPakistan</span>
        </a>

        {{-- Card --}}
        <div class="bg-[#1a1a1a] border border-[#2a2a2a] rounded-2xl p-8 shadow-2xl">

            {{-- Animated Icon --}}
            <div class="flex justify-center mb-6">
                <div class="pulse-icon float w-20 h-20 rounded-full bg-yellow-500/10 border-2 border-yellow-500/30 flex items-center justify-center">
                    <svg class="w-10 h-10 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>

            <h1 class="text-2xl font-bold text-white mb-2">Approval Pending</h1>
            <p class="text-[#a3a3a3] text-sm leading-relaxed mb-6">
                Your organization account has been created and is currently
                <span class="text-yellow-400 font-semibold">awaiting admin review</span>.
                You'll be able to log in once an administrator approves your registration.
            </p>

            {{-- Steps --}}
            <div class="space-y-3 mb-8 text-left">
                <div class="flex items-start gap-3 p-3 rounded-xl bg-green-500/10 border border-green-500/20">
                    <div class="w-6 h-6 rounded-full bg-green-500 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-green-400">Registration Submitted</p>
                        <p class="text-xs text-[#737373]">Your account details have been saved successfully.</p>
                    </div>
                </div>

                <div class="flex items-start gap-3 p-3 rounded-xl bg-yellow-500/10 border border-yellow-500/20">
                    <div class="w-6 h-6 rounded-full bg-yellow-500/20 border-2 border-yellow-500 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <div class="w-2 h-2 rounded-full bg-yellow-400 animate-pulse"></div>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-yellow-400">Admin Review</p>
                        <p class="text-xs text-[#737373]">An administrator will review and approve your request.</p>
                    </div>
                </div>

                <div class="flex items-start gap-3 p-3 rounded-xl bg-[#242424] border border-[#2a2a2a]">
                    <div class="w-6 h-6 rounded-full bg-[#2a2a2a] border-2 border-[#3a3a3a] flex items-center justify-center flex-shrink-0 mt-0.5">
                        <div class="w-2 h-2 rounded-full bg-[#4a4a4a]"></div>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-[#737373]">Access Granted</p>
                        <p class="text-xs text-[#555555]">Log in and access your organization dashboard.</p>
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="space-y-3">
                <a href="{{ route('login') }}"
                   class="flex items-center justify-center w-full px-4 py-2.5 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-xl transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14"/>
                    </svg>
                    Go to Login
                </a>
                <a href="{{ route('home') }}"
                   class="flex items-center justify-center w-full px-4 py-2.5 bg-transparent border border-[#3a3a3a] hover:bg-[#242424] text-[#a3a3a3] hover:text-white text-sm font-medium rounded-xl transition-colors">
                    Back to Home
                </a>
            </div>
        </div>

        <p class="mt-6 text-xs text-[#4a4a4a]">
            If you have questions, please contact the platform administrator.
        </p>
    </div>

</body>
</html>
