<!DOCTYPE html>

<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>MedCore Hospital | Clinical Excellence</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-secondary-fixed-variant": "#005236",
                        "on-primary-fixed-variant": "#003ea8",
                        "primary-container": "#1e40af", // Deeper Blue
                        "inverse-surface": "#1e293b",
                        "on-primary-container": "#ffffff",
                        "on-surface": "#0f172a",
                        "surface-variant": "#f1f5f9",
                        "on-tertiary-container": "#ffeedd",
                        "surface-container-lowest": "#ffffff",
                        "primary-fixed-dim": "#b4c5ff",
                        "secondary-container": "#6cf8bb",
                        "tertiary-container": "#996100",
                        "on-secondary-fixed": "#002113",
                        "on-primary-fixed": "#00174b",
                        "on-surface-variant": "#475569",
                        "surface-container-high": "#e2e8f0",
                        "inverse-primary": "#b4c5ff",
                        "on-primary": "#ffffff",
                        "secondary-fixed-dim": "#4edea3",
                        "outline-variant": "#e2e8f0",
                        "on-error-container": "#93000a",
                        "tertiary": "#784b00",
                        "inverse-on-surface": "#f8fafc",
                        "secondary": "#0f766e",
                        "on-error": "#ffffff",
                        "primary-fixed": "#dbe1ff",
                        "surface-container": "#f8fafc",
                        "on-tertiary": "#ffffff",
                        "on-secondary": "#ffffff",
                        "surface-bright": "#ffffff",
                        "on-background": "#0f172a",
                        "outline": "#cbd5e1",
                        "secondary-fixed": "#6ffbbe",
                        "on-tertiary-fixed": "#2a1700",
                        "background": "#ffffff",
                        "tertiary-fixed-dim": "#ffb95f",
                        "surface-container-low": "#f8fafc",
                        "surface-container-highest": "#f1f5f9",
                        "primary": "#1e3a8a", // Clinical Deep Blue
                        "surface-tint": "#1e3a8a",
                        "surface": "#ffffff",
                        "on-secondary-container": "#00714d",
                        "tertiary-fixed": "#ffddb8",
                        "surface-dim": "#f1f5f9",
                        "error": "#b91c1c",
                        "error-container": "#fee2e2",
                        "on-tertiary-fixed-variant": "#653e00"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.375rem",
                        "xl": "0.5rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "sm": "8px",
                        "md": "16px",
                        "margin-desktop": "48px",
                        "max-width": "1280px",
                        "xs": "4px",
                        "margin-mobile": "20px",
                        "gutter": "32px",
                        "base": "4px",
                        "2xl": "64px",
                        "xl": "40px",
                        "lg": "24px"
                    },
                    "fontFamily": {
                        "label-md": ["Inter"],
                        "body-lg": ["Inter"],
                        "caption": ["Inter"],
                        "display-lg": ["Inter"],
                        "body-md": ["Inter"],
                        "headline-md": ["Inter"],
                        "title-md": ["Inter"],
                        "title-lg": ["Inter"],
                        "headline-lg": ["Inter"]
                    },
                    "fontSize": {
                        "label-md": ["12px", { "lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "600" }],
                        "body-lg": ["18px", { "lineHeight": "28px", "fontWeight": "400" }],
                        "caption": ["12px", { "lineHeight": "16px", "fontWeight": "400" }],
                        "display-lg": ["48px", { "lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "800" }],
                        "body-md": ["15px", { "lineHeight": "24px", "fontWeight": "400" }],
                        "headline-md": ["32px", { "lineHeight": "40px", "fontWeight": "700" }],
                        "title-md": ["16px", { "lineHeight": "24px", "fontWeight": "600" }],
                        "title-lg": ["22px", { "lineHeight": "30px", "fontWeight": "700" }],
                        "headline-lg": ["36px", { "lineHeight": "44px", "letterSpacing": "-0.01em", "fontWeight": "700" }]
                    }
                }
            }
        }
    </script>
<style>
        body {
            background-color: #ffffff;
            color: #0f172a;
            scroll-behavior: smooth;
        }
        .hero-gradient {
            background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
        }
    </style>
</head>
<body class="font-body-md text-body-md antialiased flex flex-col min-h-screen">
<!-- TopNavBar -->
<nav aria-label="Main Navigation" class="fixed top-0 w-full z-50 flex justify-between items-center px-margin-desktop h-20 bg-white/95 backdrop-blur-md text-primary font-body-md text-body-md border-b border-slate-100 transition-all duration-200 shadow-sm">
<div class="flex items-center gap-md">
<span class="font-headline-md text-title-lg md:text-headline-md font-bold text-primary tracking-tight">MedCore Hospital</span>
</div>
<div class="hidden lg:flex items-center bg-slate-50 rounded-lg px-md py-2 border border-slate-200 focus-within:border-primary focus-within:bg-white transition-all">
<span class="material-symbols-outlined text-slate-400 mr-xs text-[20px]">search</span>
<input class="bg-transparent border-none focus:ring-0 text-body-md font-body-md text-on-surface w-80 placeholder:text-slate-400" placeholder="Search patient records or facilities..." type="text"/>
</div>
<div class="flex items-center gap-md">
<div class="hidden md:flex gap-lg mr-md">
<a class="text-on-surface-variant font-medium hover:text-primary transition-colors" href="#">Our Network</a>
<a class="text-on-surface-variant font-medium hover:text-primary transition-colors" href="#">Research</a>
</div>
<button aria-label="notifications" class="p-2 rounded-full text-slate-500 hover:bg-slate-100 transition-colors">
<span class="material-symbols-outlined">notifications</span>
</button>
<div class="h-8 w-[1px] bg-slate-200 mx-1"></div>
<a href="login.php" class="flex items-center gap-sm bg-primary text-white px-lg py-2 rounded-lg font-title-md hover:bg-blue-900 transition-all shadow-md">
<span class="material-symbols-outlined text-[20px]">lock</span>
<span>Secure Portal</span>
</a>
</div>
</nav>
<main class="flex-grow pt-20">
<!-- Hero Section -->
<section class="hero-gradient overflow-hidden">
<div class="max-w-max-width mx-auto px-margin-desktop py-2xl lg:py-32 flex flex-col lg:flex-row items-center justify-between gap-2xl">
<div class="flex-1 flex flex-col items-start z-10">
<span class="inline-flex items-center gap-2 px-3 py-1 bg-blue-50 text-primary font-label-md text-label-md rounded-full mb-md uppercase tracking-widest border border-blue-100">
<span class="w-2 h-2 bg-primary rounded-full animate-pulse"></span>
                    Institutional Health Infrastructure
                </span>
<h1 class="font-display-lg text-display-lg text-on-surface mb-lg leading-tight">MedCore Hospital</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant mb-xl max-w-xl leading-relaxed">
                    A secure, high-integrity platform managing medical records and clinical workflows at a national scale. Engineered for uncompromising data security and institutional precision.
                </p>
<div class="flex flex-col sm:flex-row items-center gap-md w-full sm:w-auto">
<a href="login.php" class="w-full sm:w-auto bg-primary text-on-primary font-title-md text-title-md px-xl py-4 rounded-lg hover:bg-blue-900 transition-all shadow-lg hover:shadow-xl text-center flex items-center justify-center">
                        Clinician Login
                    </a>
<a href="register.php" class="w-full sm:w-auto bg-white text-primary border border-slate-200 font-title-md text-title-md px-xl py-4 rounded-lg hover:bg-slate-50 transition-all shadow-sm text-center flex items-center justify-center">
                        Facility Registration
                    </a>
</div>
<div class="mt-xl flex items-center gap-md text-on-surface-variant">
<div class="flex -space-x-2">
<div class="w-8 h-8 rounded-full border-2 border-white bg-slate-200 flex items-center justify-center overflow-hidden"><span class="material-symbols-outlined text-[16px]">person</span></div>
<div class="w-8 h-8 rounded-full border-2 border-white bg-slate-300 flex items-center justify-center overflow-hidden"><span class="material-symbols-outlined text-[16px]">person</span></div>
<div class="w-8 h-8 rounded-full border-2 border-white bg-slate-400 flex items-center justify-center overflow-hidden"><span class="material-symbols-outlined text-[16px]">person</span></div>
</div>
<p class="text-caption font-medium uppercase tracking-wider">Trusted by 85,000+ Providers</p>
</div>
</div>
<div class="flex-1 w-full relative">
<div class="relative rounded-2xl overflow-hidden shadow-2xl border border-white/50">
<img alt="Modern hospital lobby" class="w-full h-[500px] object-cover scale-105 hover:scale-100 transition-transform duration-700" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDb-ELyNMEMlFubT7ohNndRlmOT9cDbGP5LoN8TyaywH6f1BkGqmAvydwAQKUiIIzi2WEE3g2f3WncpP7cFe3uWzHUItleL1gqUIvZHk713GK2DNE3VFWqJCW4FdBqaIMJGTuXxf-4nfN2L-ZcpFSb7f3nKL7inlrJ5C-R2qdRWmcivoI31gtiMeodmn319_1iU9L0eoTeAFJlQGmU69xWuvl2H5HBDrUfMIqE7KXVAMTgsnpuYOny0pB9U2bor8SLTLbcvBYDQ4Rer"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
</div>
<!-- Float card decoration -->
<div class="absolute -bottom-6 -left-6 bg-white p-lg rounded-xl shadow-xl border border-slate-100 hidden md:block">
<div class="flex items-center gap-md mb-2">
<div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-primary">
<span class="material-symbols-outlined">security</span>
</div>
<div>
<p class="text-xs font-bold text-slate-400 uppercase">Status</p>
<p class="text-sm font-bold text-green-600 flex items-center gap-1">
<span class="w-2 h-2 bg-green-500 rounded-full"></span> Secure &amp; Active
                            </p>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Statistics Section -->
<section class="max-w-max-width mx-auto px-margin-desktop -mt-12 mb-32 relative z-20">
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-lg">
<div class="bg-white border border-slate-100 p-xl rounded-2xl shadow-xl flex flex-col items-start hover:border-primary transition-all duration-300 group">
<span class="material-symbols-outlined text-primary mb-md text-[32px] opacity-70 group-hover:opacity-100" style="font-variation-settings: 'FILL' 1;">groups</span>
<h3 class="font-headline-lg text-headline-lg text-on-surface mb-xs tracking-tight">14.2M+</h3>
<p class="font-label-md text-label-md text-slate-400 uppercase tracking-widest">Total Patients</p>
</div>
<div class="bg-white border border-slate-100 p-xl rounded-2xl shadow-xl flex flex-col items-start hover:border-primary transition-all duration-300 group">
<span class="material-symbols-outlined text-primary mb-md text-[32px] opacity-70 group-hover:opacity-100" style="font-variation-settings: 'FILL' 1;">stethoscope</span>
<h3 class="font-headline-lg text-headline-lg text-on-surface mb-xs tracking-tight">85K+</h3>
<p class="font-label-md text-label-md text-slate-400 uppercase tracking-widest">Total Doctors</p>
</div>
<div class="bg-white border border-slate-100 p-xl rounded-2xl shadow-xl flex flex-col items-start hover:border-primary transition-all duration-300 group">
<span class="material-symbols-outlined text-primary mb-md text-[32px] opacity-70 group-hover:opacity-100" style="font-variation-settings: 'FILL' 1;">folder_managed</span>
<h3 class="font-headline-lg text-headline-lg text-on-surface mb-xs tracking-tight">2.4B</h3>
<p class="font-label-md text-label-md text-slate-400 uppercase tracking-widest">Medical Records</p>
</div>
<div class="bg-white border border-slate-100 p-xl rounded-2xl shadow-xl flex flex-col items-start hover:border-primary transition-all duration-300 group">
<span class="material-symbols-outlined text-primary mb-md text-[32px] opacity-70 group-hover:opacity-100" style="font-variation-settings: 'FILL' 1;">verified_user</span>
<h3 class="font-headline-lg text-headline-lg text-on-surface mb-xs tracking-tight">99.9%</h3>
<p class="font-label-md text-label-md text-slate-400 uppercase tracking-widest">Secure Uptime</p>
</div>
</div>
</section>
<!-- Features Section -->
<section class="max-w-max-width mx-auto px-margin-desktop mb-32">
<div class="mb-2xl text-center max-w-3xl mx-auto">
<h2 class="font-headline-md text-headline-md text-on-surface mb-md">Advanced System Capabilities</h2>
<div class="w-20 h-1.5 bg-primary mx-auto mb-lg rounded-full"></div>
<p class="font-body-lg text-body-lg text-on-surface-variant">A comprehensive medical informatics suite designed for clinical precision and high-performance workflow integration across the national healthcare network.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-xl">
<!-- Feature Cards -->
<div class="bg-white border border-slate-100 rounded-2xl p-xl flex flex-col shadow-sm hover:shadow-xl transition-all duration-300 group hover:-translate-y-1">
<div class="w-14 h-14 bg-blue-50 rounded-xl flex items-center justify-center mb-xl border border-blue-100 group-hover:bg-primary group-hover:text-white transition-colors">
<span class="material-symbols-outlined">admin_panel_settings</span>
</div>
<h3 class="font-title-lg text-title-lg text-on-surface mb-md">Role-Based Access Control</h3>
<p class="font-body-md text-body-md text-on-surface-variant flex-grow leading-relaxed">Granular permission architecture ensuring clinical staff access only authorized patient data based on specific medical duties.</p>
</div>
<div class="bg-white border border-slate-100 rounded-2xl p-xl flex flex-col shadow-sm hover:shadow-xl transition-all duration-300 group hover:-translate-y-1">
<div class="w-14 h-14 bg-blue-50 rounded-xl flex items-center justify-center mb-xl border border-blue-100 group-hover:bg-primary group-hover:text-white transition-colors">
<span class="material-symbols-outlined">folder_shared</span>
</div>
<h3 class="font-title-lg text-title-lg text-on-surface mb-md">Medical Records Management</h3>
<p class="font-body-md text-body-md text-on-surface-variant flex-grow leading-relaxed">Unified, immutable storage for patient histories, diagnostic imaging, and longitudinal treatment plans with instant clinical retrieval.</p>
</div>
<div class="bg-white border border-slate-100 rounded-2xl p-xl flex flex-col shadow-sm hover:shadow-xl transition-all duration-300 group hover:-translate-y-1">
<div class="w-14 h-14 bg-blue-50 rounded-xl flex items-center justify-center mb-xl border border-blue-100 group-hover:bg-primary group-hover:text-white transition-colors">
<span class="material-symbols-outlined">prescriptions</span>
</div>
<h3 class="font-title-lg text-title-lg text-on-surface mb-md">Prescription Management</h3>
<p class="font-body-md text-body-md text-on-surface-variant flex-grow leading-relaxed">End-to-end electronic prescribing, integrated with pharmacy networks to enhance patient safety and clinical oversight.</p>
</div>
<div class="bg-white border border-slate-100 rounded-2xl p-xl flex flex-col shadow-sm hover:shadow-xl transition-all duration-300 group hover:-translate-y-1">
<div class="w-14 h-14 bg-blue-50 rounded-xl flex items-center justify-center mb-xl border border-blue-100 group-hover:bg-primary group-hover:text-white transition-colors">
<span class="material-symbols-outlined">health_and_safety</span>
</div>
<h3 class="font-title-lg text-title-lg text-on-surface mb-md">Secure Patient Portal</h3>
<p class="font-body-md text-body-md text-on-surface-variant flex-grow leading-relaxed">Authorized patient access to diagnostic results, records, and appointment scheduling via highly secure personal accounts.</p>
</div>
<div class="bg-white border border-slate-100 rounded-2xl p-xl flex flex-col shadow-sm hover:shadow-xl transition-all duration-300 group hover:-translate-y-1">
<div class="w-14 h-14 bg-blue-50 rounded-xl flex items-center justify-center mb-xl border border-blue-100 group-hover:bg-primary group-hover:text-white transition-colors">
<span class="material-symbols-outlined">manage_accounts</span>
</div>
<h3 class="font-title-lg text-title-lg text-on-surface mb-md">Institutional Administration</h3>
<p class="font-body-md text-body-md text-on-surface-variant flex-grow leading-relaxed">Scalable credentialing systems for healthcare IT departments to manage institutional staff onboarding and security protocols.</p>
</div>
<div class="bg-white border border-slate-100 rounded-2xl p-xl flex flex-col shadow-sm hover:shadow-xl transition-all duration-300 group hover:-translate-y-1">
<div class="w-14 h-14 bg-blue-50 rounded-xl flex items-center justify-center mb-xl border border-blue-100 group-hover:bg-primary group-hover:text-white transition-colors">
<span class="material-symbols-outlined">security</span>
</div>
<h3 class="font-title-lg text-title-lg text-on-surface mb-md">Data Integrity &amp; Security</h3>
<p class="font-body-md text-body-md text-on-surface-variant flex-grow leading-relaxed">Enterprise-grade encryption and failover protocols adhering to the highest national healthcare compliance standards.</p>
</div>
</div>
</section>
<!-- About Section -->
<section class="bg-slate-50 py-2xl lg:py-32 border-y border-slate-200/60">
<div class="max-w-max-width mx-auto px-margin-desktop flex flex-col lg:flex-row items-center gap-2xl">
<div class="flex-1">
<div class="relative group">
<div class="absolute -inset-2 bg-gradient-to-tr from-primary/20 to-transparent blur-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
<img alt="Professional Healthcare Provider" class="relative rounded-2xl shadow-2xl border border-white w-full object-cover aspect-[4/3]" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCU1rmVkq5kMMyG5qxDMPVY5Sy3PYYeo0ehFS5bTtHhDuh80dF-cSN5kY0bXuycO1V3JoA1Ak1rKRJ_I4DWOfyLKK2hPV0K47G_MDFlMbOTAlaBCZgxvVU7qOJmNHZwRBTwQAgdpHjKsjoH3EafJEaS9NiVT4uCxWzUm9-v-rLFICAJ9opjj4L1IMen3uUjbO11e6rYajTBC-OR0G3iQLOm1hSLDgMuB59LXy7pkAcMfFK_94mol8IxtRyEatLQuFU0INx55GcauInJ"/>
</div>
</div>
<div class="flex-1">
<h2 class="font-headline-lg text-headline-lg text-on-surface mb-md tracking-tight">Clinical Care Through Technological Excellence</h2>
<p class="font-body-lg text-body-lg text-on-surface-variant mb-md leading-relaxed">
                    The MedCore Hospital redefines how medical institutions manage critical data. By centralizing information in a high-integrity, structured format, we empower providers to focus on what matters most: patient outcomes.
                </p>
<p class="font-body-lg text-body-lg text-on-surface-variant mb-xl leading-relaxed">
                    Our platform offers a longitudinal view of clinical history, bridging gaps between disparate facilities and ensuring continuity of care. We combine advanced informatics with a commitment to physician-centric design.
                </p>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-md mb-2xl">
<div class="flex items-center gap-sm">
<span class="material-symbols-outlined text-primary text-[24px]">verified</span>
<span class="font-body-md font-semibold text-on-surface">HIPAA &amp; GDPR Compliant</span>
</div>
<div class="flex items-center gap-sm">
<span class="material-symbols-outlined text-primary text-[24px]">verified</span>
<span class="font-body-md font-semibold text-on-surface">Interoperable Standards</span>
</div>
<div class="flex items-center gap-sm">
<span class="material-symbols-outlined text-primary text-[24px]">verified</span>
<span class="font-body-md font-semibold text-on-surface">Low Latency Retrieval</span>
</div>
<div class="flex items-center gap-sm">
<span class="material-symbols-outlined text-primary text-[24px]">verified</span>
<span class="font-body-md font-semibold text-on-surface">Military-Grade Security</span>
</div>
</div>
<button class="bg-primary text-white font-title-md px-xl py-4 rounded-lg hover:bg-blue-900 transition-all flex items-center gap-md group">
                    Explore Institutional Solutions
                    <span class="material-symbols-outlined group-hover:translate-x-1 transition-transform">arrow_forward</span>
</button>
</div>
</div>
</section>
</main>
<!-- Footer -->
<footer class="bg-slate-900 text-white w-full py-2xl px-margin-desktop border-t border-slate-800">
<div class="max-w-max-width mx-auto flex flex-col lg:flex-row justify-between items-start lg:items-center gap-xl mb-2xl">
<div class="flex flex-col gap-md">
<span class="font-headline-md text-title-lg font-bold text-white tracking-tight">MedCore Hospital</span>
<p class="font-body-md text-slate-400 max-w-sm">Setting the global standard for clinical data integrity and institutional healthcare management.</p>
</div>
<div class="flex flex-wrap gap-xl">
<div class="flex flex-col gap-sm">
<p class="font-label-md text-slate-500 uppercase tracking-widest mb-xs">Informatics</p>
<a class="text-body-md hover:text-blue-400 transition-colors" href="#">Data Standards</a>
<a class="text-body-md hover:text-blue-400 transition-colors" href="#">Network API</a>
</div>
<div class="flex flex-col gap-sm">
<p class="font-label-md text-slate-500 uppercase tracking-widest mb-xs">Governance</p>
<a class="text-body-md hover:text-blue-400 transition-colors" href="#">Compliance</a>
<a class="text-body-md hover:text-blue-400 transition-colors" href="#">Privacy</a>
</div>
<div class="flex flex-col gap-sm">
<p class="font-label-md text-slate-500 uppercase tracking-widest mb-xs">Support</p>
<a class="text-body-md hover:text-blue-400 transition-colors" href="#">Help Center</a>
<a class="text-body-md hover:text-blue-400 transition-colors" href="#">Contact</a>
</div>
</div>
</div>
<div class="max-w-max-width mx-auto pt-xl border-t border-slate-800 flex flex-col md:flex-row justify-between items-center gap-md">
<p class="font-caption text-slate-500">Â© 2024 MedCore Hospital. All rights reserved. Managed by Department of Healthcare Informatics.</p>
<div class="flex gap-lg">
<a class="font-caption text-slate-500 hover:text-white transition-colors" href="#">Security Architecture</a>
<a class="font-caption text-slate-500 hover:text-white transition-colors" href="#">System Status</a>
</div>
</div>
</footer>
</body></html>