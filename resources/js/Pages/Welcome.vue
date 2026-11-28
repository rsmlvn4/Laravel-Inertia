<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'

const logoutForm = useForm({})

function logout() {
    logoutForm.post('/logout')
}
</script>

<template>
    <Head title="Ruang Cerita" />

    <div class="landing-page">
        <header class="site-header">
            <Link href="/" class="brand" aria-label="Ruang Cerita, beranda">
                <span class="brand-mark" aria-hidden="true">r</span>
                <span>ruang<span class="brand-accent">cerita</span></span>
            </Link>

            <nav class="header-actions" aria-label="Navigasi utama">
                <template v-if="$page.props.auth?.user">
                    <Link href="/posts" class="nav-link">Jelajahi cerita</Link>
                    <button class="button button-outline" type="button" :disabled="logoutForm.processing" @click="logout">
                        {{ logoutForm.processing ? 'Keluar...' : 'Keluar' }}
                    </button>
                </template>
                <template v-else>
                    <Link href="/posts" class="nav-link">Jelajahi cerita</Link>
                    <Link href="/login" class="button button-outline">Masuk</Link>
                </template>
            </nav>
        </header>

        <main>
            <section class="hero">
                <div class="hero-copy">
                    <span class="eyebrow"><span class="eyebrow-dot"></span> TEMPAT CERITA BERTUMBUH</span>
                    <h1>Setiap cerita punya <span>tempatnya.</span></h1>
                    <p class="hero-description">
                        Ruang kecil untuk berbagi pikiran, menyimpan momen, dan menemukan cerita yang terasa dekat.
                        Mulai dari satu tulisan sederhana.
                    </p>
                    <div class="hero-actions">
                        <Link :href="$page.props.auth?.user ? '/posts/create' : '/login'" class="button button-primary">
                            {{ $page.props.auth?.user ? 'Tulis cerita' : 'Mulai bercerita' }}
                            <span aria-hidden="true">↗</span>
                        </Link>
                        <Link href="/posts" class="text-link">Lihat semua cerita <span aria-hidden="true">→</span></Link>
                    </div>
                    <div class="community-note">
                        <div class="avatar-stack" aria-hidden="true">
                            <span>🌷</span><span>☁️</span><span>🍓</span>
                        </div>
                        <span>Ruang hangat untuk ide-ide kecilmu</span>
                    </div>
                </div>

                <div class="hero-art" aria-label="Ilustrasi kartu cerita dan bunga">
                    <div class="sun-shape"></div>
                    <span class="sparkle sparkle-one" aria-hidden="true">✳</span>
                    <span class="sparkle sparkle-two" aria-hidden="true">✦</span>
                    <div class="floating-note note-left">
                        <span class="note-icon">♡</span>
                        <span>ditulis dengan hati</span>
                    </div>
                    <article class="story-card">
                        <div class="card-topline">
                            <span class="story-category">CATATAN HARI INI</span>
                            <span class="story-heart" aria-hidden="true">♡</span>
                        </div>
                        <div class="flower-illustration" aria-hidden="true">
                            <span class="flower-stem"></span>
                            <span class="flower-center"></span>
                            <span class="petal petal-top"></span>
                            <span class="petal petal-right"></span>
                            <span class="petal petal-bottom"></span>
                            <span class="petal petal-left"></span>
                            <span class="flower-leaf"></span>
                        </div>
                        <h2>Pelan-pelan<br />juga sampai.</h2>
                        <p>Tak perlu selalu berlari. Hari ini, bertumbuh sedikit saja sudah berarti.</p>
                        <div class="story-footer">
                            <span class="author-avatar">a</span>
                            <span>sebuah cerita kecil</span>
                            <span class="footer-dots" aria-hidden="true">•••</span>
                        </div>
                    </article>
                    <div class="floating-note note-right">
                        <span aria-hidden="true">✿</span>
                        <span>ruang untukmu</span>
                    </div>
                </div>
            </section>

            <section class="welcome-strip" aria-label="Tentang Ruang Cerita">
                <div class="strip-item"><span class="strip-icon">✎</span><span>Tulis dengan bebas</span></div>
                <span class="strip-divider" aria-hidden="true"></span>
                <div class="strip-item"><span class="strip-icon">♡</span><span>Simpan yang berharga</span></div>
                <span class="strip-divider" aria-hidden="true"></span>
                <div class="strip-item"><span class="strip-icon">✿</span><span>Tumbuh bersama cerita</span></div>
            </section>
        </main>

        <footer class="site-footer">
            <span>dibuat dengan <span class="footer-heart">♥</span> untuk cerita-cerita kecil</span>
            <span>RUANG CERITA · 2026</span>
        </footer>
    </div>
</template>

<style scoped>
.landing-page {
    --pink: #d87891;
    --deep-pink: #ad526e;
    --ink: #40353b;
    --muted: #8e7c83;
    min-height: 100vh;
    padding: 0 clamp(24px, 7.2vw, 112px);
    color: var(--ink);
    background:
        radial-gradient(ellipse at 83% 31%, rgba(255, 221, 226, 0.72), transparent 34%),
        #fffaf8;
    font-family: 'Instrument Sans', 'Segoe UI', sans-serif;
}

.site-header {
    height: 92px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid rgba(192, 139, 151, 0.18);
}

.brand {
    display: inline-flex;
    align-items: center;
    gap: 11px;
    color: var(--ink);
    font-size: 19px;
    font-weight: 700;
    letter-spacing: -0.7px;
    text-decoration: none;
}

.brand-mark {
    width: 34px;
    height: 34px;
    display: grid;
    place-items: center;
    border-radius: 12px 12px 12px 4px;
    color: white;
    background: var(--pink);
    font-family: Georgia, serif;
    font-size: 23px;
    font-style: italic;
}

.brand-accent { color: var(--pink); }

.header-actions {
    display: flex;
    align-items: center;
    gap: 34px;
}

.nav-link, .text-link {
    color: #725e66;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
}

.nav-link:hover, .text-link:hover { color: var(--deep-pink); }

.button {
    min-height: 44px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 14px;
    padding: 0 21px;
    border: 1px solid transparent;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    transition: transform 160ms ease, background 160ms ease;
}

.button:hover { transform: translateY(-2px); }
.button-outline { color: var(--deep-pink); border-color: #e9c5ce; background: rgba(255,255,255,.6); }
.button-outline:hover { color: var(--deep-pink); background: #fff0f2; }
.button-primary { color: white; background: var(--pink); box-shadow: 0 9px 22px rgba(191, 97, 124, .2); }
.button-primary:hover { color: white; background: var(--deep-pink); }

.hero {
    min-height: 570px;
    display: grid;
    grid-template-columns: 1fr 0.9fr;
    align-items: center;
    gap: 36px;
    padding: 40px 0 46px;
}

.hero-copy { max-width: 520px; padding-bottom: 5px; }

.eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    color: var(--deep-pink);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.5px;
}

.eyebrow-dot { width: 7px; height: 7px; border-radius: 50%; background: #e89caf; }

.hero h1 {
    margin: 23px 0 18px;
    max-width: 500px;
    font-family: Georgia, 'Times New Roman', serif;
    font-size: clamp(47px, 5.4vw, 72px);
    font-weight: 400;
    letter-spacing: -3.6px;
    line-height: 1.08;
}

.hero h1 span { color: var(--pink); font-style: italic; }
.hero-description { max-width: 420px; color: var(--muted); font-size: 15px; line-height: 1.9; }
.hero-actions { display: flex; align-items: center; gap: 25px; margin-top: 29px; }
.text-link { font-size: 12px; }
.text-link span { margin-left: 3px; color: var(--pink); }

.community-note { display: flex; align-items: center; gap: 12px; margin-top: 43px; color: #9c878e; font-size: 11px; }
.avatar-stack { display: flex; padding-left: 1px; }
.avatar-stack span { width: 27px; height: 27px; display: grid; place-items: center; margin-left: -3px; border: 2px solid #fffaf8; border-radius: 50%; background: #fae5e8; font-size: 12px; }
.avatar-stack span:nth-child(2) { background: #f5e8dd; }
.avatar-stack span:nth-child(3) { background: #f8e5d9; }

.hero-art { min-height: 470px; position: relative; display: grid; place-items: center; }
.sun-shape { position: absolute; width: min(390px, 83%); aspect-ratio: 1; border-radius: 50%; background: #f9e8e6; }
.story-card {
    z-index: 1;
    width: min(300px, 70%);
    min-height: 379px;
    padding: 23px 25px 19px;
    border: 1px solid rgba(225, 194, 190, .55);
    border-radius: 8px;
    background: #fffdfb;
    box-shadow: 0 24px 65px rgba(125, 77, 81, .14);
    transform: rotate(3deg);
}

.card-topline, .story-footer { display: flex; align-items: center; }
.card-topline { justify-content: space-between; }
.story-category { color: #b58e93; font-size: 8px; font-weight: 700; letter-spacing: 1px; }
.story-heart { color: #dc91a2; font-size: 20px; }
.flower-illustration { width: 98px; height: 106px; position: relative; margin: 11px auto 1px; }
.flower-stem { position: absolute; left: 49px; top: 50px; width: 2px; height: 52px; background: #99a77e; transform: rotate(8deg); }
.flower-center, .petal { position: absolute; display: block; }
.flower-center { z-index: 2; left: 41px; top: 34px; width: 18px; height: 18px; border-radius: 50%; background: #e5aa65; }
.petal { width: 22px; height: 31px; border-radius: 50%; background: #e9a6b4; }
.petal-top { left: 39px; top: 12px; }
.petal-right { left: 53px; top: 29px; transform: rotate(70deg); }
.petal-bottom { left: 39px; top: 42px; transform: rotate(180deg); }
.petal-left { left: 25px; top: 29px; transform: rotate(-70deg); }
.flower-leaf { position: absolute; left: 50px; top: 70px; width: 19px; height: 10px; border-radius: 100% 0 100% 0; background: #a6b28a; transform: rotate(-18deg); }
.story-card h2 { margin: 3px 0 9px; color: #514047; font-family: Georgia, serif; font-size: 25px; font-weight: 400; letter-spacing: -.5px; line-height: 1.19; text-align: center; }
.story-card > p { max-width: 220px; margin: 0 auto; color: #a18e93; font-size: 9px; line-height: 1.75; text-align: center; }
.story-footer { gap: 8px; margin-top: 19px; padding-top: 12px; border-top: 1px solid #f2e8e5; color: #a28d92; font-size: 8px; }
.author-avatar { width: 21px; height: 21px; display: grid; place-items: center; border-radius: 50%; color: white; background: #d994a4; font-family: Georgia, serif; font-size: 12px; font-style: italic; }
.footer-dots { margin-left: auto; color: #c9afb0; letter-spacing: 2px; }
.floating-note { z-index: 2; position: absolute; display: flex; align-items: center; gap: 8px; padding: 11px 14px; border: 1px solid rgba(234, 215, 211, .8); border-radius: 7px; color: #886d75; background: rgba(255,255,255,.9); box-shadow: 0 9px 24px rgba(125, 77, 81, .08); font-size: 9px; }
.note-icon { color: #db8a9e; font-size: 16px; }
.note-left { left: 2%; top: 23%; transform: rotate(-5deg); }
.note-right { right: -1%; bottom: 21%; transform: rotate(4deg); }
.note-right span:first-child { color: #d98ca0; font-size: 15px; }
.sparkle { position: absolute; color: #de9aaa; }
.sparkle-one { top: 13%; right: 17%; font-size: 29px; }
.sparkle-two { bottom: 18%; left: 11%; font-size: 21px; }

.welcome-strip { min-height: 78px; display: flex; align-items: center; justify-content: center; gap: clamp(18px, 5vw, 68px); border-top: 1px solid rgba(192, 139, 151, .18); border-bottom: 1px solid rgba(192, 139, 151, .18); }
.strip-item { display: flex; align-items: center; gap: 10px; color: #816d74; font-size: 11px; }
.strip-icon { color: var(--pink); font-size: 16px; }
.strip-divider { width: 1px; height: 22px; background: #eadbd9; }
.site-footer { min-height: 62px; display: flex; align-items: center; justify-content: space-between; color: #ad999e; font-size: 9px; }
.footer-heart { color: var(--pink); }
.site-footer > span:last-child { letter-spacing: 1px; }

@media (max-width: 760px) {
    .landing-page { padding: 0 24px; }
    .site-header { height: 76px; }
    .header-actions { gap: 14px; }
    .nav-link { display: none; }
    .hero { grid-template-columns: 1fr; gap: 4px; padding: 60px 0 28px; }
    .hero-copy { max-width: 560px; }
    .hero h1 { max-width: 460px; }
    .hero-art { min-height: 420px; }
    .story-card { width: min(300px, 72%); }
    .note-left { left: 4%; }
    .note-right { right: 3%; }
    .welcome-strip { flex-wrap: wrap; gap: 12px 20px; padding: 18px 0; }
    .strip-divider { display: none; }
}

@media (max-width: 440px) {
    .landing-page { padding: 0 19px; }
    .brand { font-size: 17px; }
    .hero { padding-top: 45px; }
    .hero h1 { font-size: 48px; letter-spacing: -2.5px; }
    .hero-description { font-size: 14px; }
    .hero-actions { align-items: flex-start; flex-direction: column; gap: 17px; }
    .community-note { margin-top: 29px; }
    .hero-art { min-height: 360px; }
    .story-card { min-height: 350px; }
    .note-left { left: 0; }
    .note-right { right: 0; }
    .floating-note { padding: 9px 10px; }
    .welcome-strip { justify-content: flex-start; }
    .site-footer { gap: 10px; font-size: 8px; }
}
</style>
