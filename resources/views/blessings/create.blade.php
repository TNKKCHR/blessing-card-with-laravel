<!DOCTYPE html>
{{-- lang บอกเบราว์เซอร์ว่าหน้านี้ใช้ภาษาใด เพื่อช่วยการอ่านและการแสดงผล --}}
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f5ef">
    <title>Make a little blessing</title>
    {{-- โหลด CSS จาก public/css/app.css ได้เลย ไม่ต้องสร้างไฟล์ด้วย Vite --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <main class="page-shell">
        <header class="site-header">
            {{-- ลิงก์ชื่อเว็บกลับไปหน้าแบบฟอร์ม โดย route() อ้างอิงชื่อเส้นทางใน routes/web.php --}}
            <a class="wordmark" href="{{ route('blessings.create') }}" aria-label="Little Blessings home">
                <span class="wordmark-flower" aria-hidden="true">✳</span>
                little blessings
            </a>
            <span class="header-note">A note made just for them</span>
        </header>

        <section class="composer">
            <div class="composer-copy">
                <p class="eyebrow"><span class="eyebrow-line"></span> A small way to say a lot</p>
                <h1>Send a little<br><em>goodness.</em></h1>
                <p class="intro">Some days, the right words can feel like a warm hug. Write a little blessing for someone you love.</p>

                {{-- method POST ส่งข้อมูลไปให้เส้นทาง blessings.store เพื่อตรวจสอบและสร้างการ์ด --}}
                <form class="blessing-form" method="POST" action="{{ route('blessings.store') }}">
                    {{-- โทเคนนี้ช่วยป้องกันคำขอปลอมที่ส่งมาจากเว็บไซต์อื่น --}}
                    @csrf
                    <div class="name-fields">
                        <div class="field">
                            <label for="to">For someone special</label>
                            {{-- name เป็นชื่อช่องข้อมูลที่ Laravel ใช้รับ ส่วน required ห้ามเว้นว่าง --}}
                            <input id="to" name="to" type="text" value="{{ old('to') }}" placeholder="Their name" maxlength="80" autocomplete="off" required>
                            {{-- ถ้าตรวจสอบช่องนี้ไม่ผ่าน จะแสดงข้อความแจ้งเตือนตรงนี้ --}}
                            @error('to') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                        <div class="field">
                            <label for="from">With love, from</label>
                            <input id="from" name="from" type="text" value="{{ old('from') }}" placeholder="Your name" maxlength="80" autocomplete="off" required>
                            @error('from') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="field wish-field">
                        <label for="wish">Your little blessing</label>
                        <textarea id="wish" name="wish" rows="4" maxlength="600" placeholder="May your days be filled with..." required>{{ old('wish') }}</textarea>
                        <div class="field-foot">
                            {{-- แสดงข้อผิดพลาดหากมี หรือแสดงข้อความแนะนำเมื่อกรอกถูกต้อง --}}
                            @error('wish') <p class="field-error">{{ $message }}</p> @else <span>Make it yours, make it heartfelt.</span> @enderror
                            <span class="character-limit">Up to 600 characters</span>
                        </div>
                    </div>
                    <button class="button button-primary" type="submit">
                        Make your blessing <span aria-hidden="true">↗</span>
                    </button>
                </form>
                <p class="privacy-note"><span aria-hidden="true">♡</span> A little kindness, shared between you two.</p>
            </div>

            {{-- ส่วนนี้เป็นภาพตัวอย่างตกแต่ง เพื่อให้เห็นหน้าตาการ์ดก่อนส่ง --}}
            <div class="preview-wrap" aria-label="A preview of your blessing card">
                <div class="preview-sun" aria-hidden="true"></div>
                <div class="preview-card">
                    <span class="preview-overline">A LITTLE BLESSING</span>
                    <div class="preview-bloom" aria-hidden="true">
                        <span class="bloom-center"></span>
                        <span class="petal petal-one"></span><span class="petal petal-two"></span>
                        <span class="petal petal-three"></span><span class="petal petal-four"></span>
                        <span class="petal petal-five"></span><span class="petal petal-six"></span>
                    </div>
                    <p class="preview-message">May good things<br>find their way<br>to you.</p>
                    <span class="preview-rule"></span>
                    <span class="preview-signoff">with love, always</span>
                    <span class="preview-stamp" aria-hidden="true">✳</span>
                </div>
                <span class="preview-caption">A little note, made with love <span aria-hidden="true">♡</span></span>
                <span class="floating-spark spark-one" aria-hidden="true">✳</span>
                <span class="floating-spark spark-two" aria-hidden="true">✧</span>
            </div>
        </section>

        <footer class="site-footer">
            <span>MADE FOR THE MOMENTS THAT MATTER</span>
            <span>Keep a little kindness going <span aria-hidden="true">✳</span></span>
        </footer>
    </main>
</body>
</html>
