<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f5ef">
    {{-- ใช้ชื่อผู้รับจากข้อมูลคำอวยพรที่ Laravel ส่งมา เพื่อแสดงในชื่อแท็บของเบราว์เซอร์ --}}
    <title>A little blessing for {{ $blessing['to'] }}</title>
    {{-- โหลดไฟล์ตกแต่งจากโฟลเดอร์ public โดยตรง จึงไม่ต้องสั่ง Vite สร้างไฟล์ก่อน --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <main class="page-shell card-page">
        <header class="site-header">
            {{-- route() สร้างลิงก์จากชื่อเส้นทางที่กำหนดไว้ใน routes/web.php --}}
            <a class="wordmark" href="{{ route('blessings.create') }}" aria-label="Little Blessings home">
                <span class="wordmark-flower" aria-hidden="true">✳</span>
                little blessings
            </a>
            <a class="text-link" href="{{ route('blessings.create') }}">Make another <span aria-hidden="true">↗</span></a>
        </header>

        <section class="card-stage">
            <p class="eyebrow"><span class="eyebrow-line"></span> Someone is thinking of you</p>
            <article class="blessing-card">
                <div class="card-inner">
                    <span class="card-kicker">A LITTLE BLESSING</span>
                    <div class="card-bloom" aria-hidden="true">
                        <span class="bloom-center"></span>
                        <span class="petal petal-one"></span><span class="petal petal-two"></span>
                        <span class="petal petal-three"></span><span class="petal petal-four"></span>
                        <span class="petal petal-five"></span><span class="petal petal-six"></span>
                    </div>
                    {{-- Laravel ส่งข้อมูลจากแบบฟอร์มมาในตัวแปร $blessing --}}
                    {{-- {{ }} แสดงข้อความแบบปลอดภัย โดยแปลงโค้ด HTML ให้เป็นข้อความธรรมดา --}}
                    <p class="card-dedication">FOR <span>{{ $blessing['to'] }}</span></p>
                    <p class="card-wish">{{ $blessing['wish'] }}</p>
                    <span class="card-divider" aria-hidden="true"></span>
                    <p class="card-signoff">With love, <span>{{ $blessing['from'] }}</span></p>
                    <span class="card-corner-mark" aria-hidden="true">✳</span>
                </div>
            </article>
            <p class="card-note">A few words to brighten your day <span aria-hidden="true">♡</span></p>
            {{-- ปุ่มนี้พากลับไปสร้างการ์ดอวยพรใบใหม่ --}}
            <a class="button button-secondary" href="{{ route('blessings.create') }}">Send a blessing of your own <span aria-hidden="true">↗</span></a>
        </section>

        <footer class="site-footer">
            <span>MADE FOR THE MOMENTS THAT MATTER</span>
            <span>Keep a little kindness going <span aria-hidden="true">✳</span></span>
        </footer>
    </main>
</body>
</html>
