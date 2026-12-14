@extends('layouts.app')

@section('title', 'การ์ดคริสต์มาสถึง ' . $to)

@section('content')
    <main class="finished-layout">
        <article class="finished-card">
            <div class="finished-photo">
                <img src="https://images.unsplash.com/photo-1512389142860-9c449e58a543?auto=format&amp;fit=crop&amp;w=1400&amp;q=90" alt="ต้นคริสต์มาสประดับไฟและเครื่องตกแต่ง" loading="eager">
                <span class="finished-photo-tag">MERRY &amp; BRIGHT</span>
            </div>
            <div class="finished-letter">
                <p class="letter-kicker">A CHRISTMAS NOTE FOR YOU</p>
                <p class="finished-recipient">ถึง <strong>{{ $to }}</strong></p>
                <div class="gold-rule"><span></span></div>
                <p class="finished-wish">{{ $wish }}</p>
                <p class="finished-signoff">ด้วยรัก <strong>{{ $from }}</strong></p>
                <span class="letter-star finished-star" aria-hidden="true">&#10022;</span>
            </div>
            <div class="finished-card-footer"><span>JOY TO THE WORLD</span><span>25 · 12 · 2026</span></div>
        </article>

        <section class="finished-actions" aria-labelledby="finished-title">
            <p class="season-label"><span></span> YOUR HOLIDAY LETTER</p>
            <h1 id="finished-title">ส่งความสุข<br><em>เรียบร้อยแล้ว</em></h1>
            <p class="intro-copy">คำพูดดีๆ จะทำให้เทศกาลนี้พิเศษขึ้น</p>
            <button class="send-button print-button" type="button" onclick="window.print()">
                <span>พิมพ์การ์ด</span>
                <span class="send-arrow" aria-hidden="true">&#8599;</span>
            </button>
            <a class="back-link" href="{{ route('card.index') }}"><span aria-hidden="true">&#8592;</span> เขียนการ์ดอีกใบ</a>
        </section>
    </main>
@endsection