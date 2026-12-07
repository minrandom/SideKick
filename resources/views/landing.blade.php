<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Buat invoice proyek freelance dengan logo usaha, perhitungan tagihan, dan unduhan PDF.">
    <title>FreelanceKit | Invoice untuk Freelancer</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-white font-sans text-slate-900">
    <div class="mx-auto max-w-md px-4 md:max-w-4xl md:px-6">
        <header class="flex items-center justify-between gap-4 border-b border-slate-200 py-3">
            <span class="font-semibold">FreelanceKit</span>
            <a href="{{ url('/login') }}"
                class="inline-flex min-h-[44px] items-center rounded px-2 text-sm font-medium underline underline-offset-4 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">
                Masuk
            </a>
        </header>

        <main class="grid gap-8 py-8 md:grid-cols-2 md:items-start md:py-12">
            <section aria-labelledby="landing-title" class="min-w-0 space-y-4">
                <h1 id="landing-title" class="text-3xl font-bold tracking-tight md:text-4xl">
                    Buat invoice untuk proyek freelance
                </h1>
                <p class="leading-relaxed text-slate-700">
                    Hitung total tagihan, tambahkan logo usaha, dan unduh invoice dalam format PDF.
                </p>
                <a href="{{ url('/register') }}"
                    class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg bg-emerald-700 px-4 py-2 font-semibold text-white hover:bg-emerald-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700 sm:w-auto">
                    Daftar Gratis
                </a>
            </section>

            <section aria-label="Paket invoice"
                class="min-w-0 divide-y divide-slate-200 rounded-lg bg-slate-100 p-4 md:p-6">
                <div class="space-y-1 pb-4">
                    <h2 class="font-semibold">Gratis · Rp0</h2>
                    <p class="leading-relaxed text-slate-700">
                        1 invoice per bulan, logo usaha, dan unduh PDF.
                    </p>
                </div>
                <div class="space-y-1 pt-4">
                    <h2 class="font-semibold">Pro · Rp49.000/bulan</h2>
                    <p class="text-sm font-medium text-slate-700">Segera hadir</p>
                    <p class="leading-relaxed text-slate-700">
                        Invoice tanpa batas, tautan pembayaran Midtrans, kirim via WhatsApp,
                        invoice berulang, serta opsi PPN dan PPh.
                    </p>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
