@extends('layouts.app')

@section('title', 'การ์ดคำอวยพรวันคริสต์มาส')

@section('content')
    <main class="composer-layout">
        <section class="composer-copy" aria-labelledby="page-title">
            <p class="season-label"><span></span> WINTER POST <span class="season-dot">·</span> 25 DECEMBER</p>
            <h1 id="page-title">คำอวยพร<br><em>ที่อยากส่งถึง</em></h1>
            <p class="intro-copy">ช่วงเวลาพิเศษ เหมาะกับคำพูดจากใจ<br>เขียนการ์ดคริสต์มาสให้คนที่คุณคิดถึง</p>

            <form class="greeting-form" action="{{ route('card.index') }}" method="get">
                <div class="field-row">
                    <div class="field-group">
                        <label for="card-to">ส่งถึง</label>
                        <input id="card-to" type="text" name="to" placeholder="ชื่อคนพิเศษ" autocomplete="off" required>
                    </div>
                    <div class="field-group">
                        <label for="card-from">จาก</label>
                        <input id="card-from" type="text" name="from" placeholder="ชื่อของคุณ" autocomplete="off" required>
                    </div>
                </div>

                <div class="field-group">
                    <label for="card-wish">คำอวยพร</label>
                    <textarea id="card-wish" name="wish" rows="3" placeholder="ขอให้คริสต์มาสนี้เต็มไปด้วย..." required></textarea>
                </div>

                <button class="send-button" type="submit">
                    <span>ทำการ์ดของฉัน</span>
                    <span class="send-arrow" aria-hidden="true">&#8594;</span>
                </button>
            </form>
        </section>

        <aside class="preview-wrap" aria-label="ตัวอย่างการ์ดคริสต์มาส">
            <p class="preview-label"><span>POSTCARD NO. 25</span><span>WINTER 2026</span></p>
            <article class="preview-card">
                <div class="postcard-photo">
                    <img src="https://images.unsplash.com/photo-1512389142860-9c449e58a543?auto=format&amp;fit=crop&amp;w=1200&amp;q=85" alt="ต้นคริสต์มาสประดับไฟในบรรยากาศเทศกาล" loading="eager">
                    <span class="photo-stamp">DEC<br><strong>25</strong></span>
                    <span class="photo-caption">A SEASON TO REMEMBER</span>
                </div>
                <div class="preview-letter">
                    <p class="letter-kicker">A CHRISTMAS NOTE</p>
                    <h2>ถึง <span>คนพิเศษ</span></h2>
                    <p class="sample-wish">ขอให้ทุกวัน<br>อบอุ่นเหมือนแสงไฟคริสต์มาส</p>
                    <div class="letter-signoff"><span>ส่งความสุขด้วยรัก</span><span class="letter-star" aria-hidden="true">&#10022;</span></div>
                </div>
            </article>
            <p class="preview-footnote"><span aria-hidden="true">&#10022;</span> A LITTLE JOY, WRAPPED IN WORDS</p>
        </aside>
    </main>
@endsection

