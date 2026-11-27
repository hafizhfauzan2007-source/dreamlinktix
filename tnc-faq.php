<?php
require_once __DIR__ . '/includes/functions.php';

$pageTitle       = 'T&C & FAQ';
$activePage      = 'tnc-faq';
$metaDescription = 'Syarat dan ketentuan jastip, jaswar, dan mekanisme booking slot dreamlink_tix.';
require __DIR__ . '/includes/header.php';
?>

<link rel="stylesheet" href="<?= url('assets/css/home.css') ?>?v=4">
<link rel="stylesheet" href="<?= url('assets/css/pages.css') ?>?v=19">

<div class="home tnc-faq-page">
    <section class="ticket-hero" aria-labelledby="faq-title">
        <div class="ticket-hero__photo" aria-hidden="true">
            <img src="<?= url('assets/img/image-6.jpg') ?>" alt="" width="735" height="492">
        </div>
        <div class="container ticket-hero__grid ticket-hero__grid--single">
            <div>
                <h1 id="faq-title">T&amp;C <span class="mark">&amp; FAQ</span>.</h1>
                <p class="ticket-hero__sub">
                    Baca dulu sebelum booking slot, supaya jastip &amp; jaswar
                    berjalan lancar 💗
                </p>
                <ul class="hero-facts">
                    <li>Jastip</li>
                    <li>Jaswar</li>
                    <li>Booking Slot</li>
                </ul>
            </div>
        </div>
    </section>

<section class="section">
    <div class="container">
        <div class="section-head section-head--stack">
            <h2>Term &amp; Condition</h2>
            <p>Ringkasan ketentuan resmi dreamlink_tix. Harap dibaca dan dipahami ya</p>
        </div>

        <nav class="tabs tnc-tabs" aria-label="Lompat ke bagian T&amp;C">
            <a class="tab" href="#tnc-jastip">Jastip</a>
            <a class="tab" href="#tnc-jaswar">Jaswar</a>
            <a class="tab" href="#tnc-fullpayment">Full Payment</a>
            <a class="tab" href="#tnc-cicilan">Cicilan</a>
            <a class="tab" href="#tnc-slot">Booking Slot</a>
        </nav>

        <div class="tnc-duo">
            <details class="tnc-card tnc-green" id="tnc-jastip" name="tnc">
                <summary class="tnc-summary">
                    <span class="tnc-badge" aria-hidden="true">01</span>
                    <span class="tnc-summary__text">
                        <h2>Jastip (Jasa Titip)</h2>
                        <span class="tnc-hint">Aturan jastip, presale/gensale &amp; refund</span>
                    </span>
                </summary>
                <div class="tnc-body">
                <div class="tnc-alert">
                    Kontak resmi kami hanya satu nomor WhatsApp: <strong><?= e(WA_DISPLAY) ?></strong>.
                    Waspada akun lain yang mengatasnamakan dreamlink_tix.
                </div>

                <ol class="steps">
                    <li>Open jastip untuk semua atau beberapa section tertentu saja tergantung konser yang kita open (akan diinfokan saat kita open jastip).</li>
                    <li>Setiap customer dapat memesan <strong>maksimal 2 atau 4 tiket</strong> dengan syarat section yang sama jika ingin QN atau SN yang berdampingan.</li>
                    <li>
                        Ticketing terdapat 2 periode yaitu <strong>presale</strong> dan <strong>gensale</strong>.
                        <ul class="tnc-sub">
                            <li><strong>Presale</strong> = penjualan ticketing lebih cepat dibandingkan gensale, biasanya menggunakan membership atau metode pembayaran tertentu saja yang ditentukan oleh promotor. QN/SN yang didapatkan juga lebih kecil dibandingkan gensale. Contoh: presale membership Weverse, presale membership Dyandra, presale VISA, presale BCA, dll.</li>
                            <li><strong>Gensale</strong> = penjualan ticketing umum, semua orang bisa beli, dan biasanya dimulai setelah ticketing presale selesai. QN/SN biasanya lebih besar dibandingkan presale.</li>
                        </ul>
                    </li>
                    <li>Sistem pembayaran bisa <strong>Full Payment</strong> dan <strong>Cicilan DP 50%</strong> (dijelaskan pada kartu di bawah).</li>
                    <li>Saat mengisi form pendaftaran jastip di website harus DP Booking Slot sebesar <strong>Rp50.000/tix atau Rp100.000/tix</strong> sesuai nominal yang kita tentukan saat open jastip. (DP Booking Slot sudah include ke dalam fee jastip)</li>
                    <li>Cancel slot jastip <strong>sebelum ticketing dimulai</strong> maka uang DP Booking Slot dianggap hangus.</li>
                    <li>Tidak menerima cancel saat ticketing berlangsung karena akan membingungkan tim jastip.</li>
                    <li>Tidak dapat cancel yang sudah berhasil dibelikan oleh jastip walaupun ternyata nanti cust dapat tiket sendiri. Tiket yang sudah dibelikan menjadi <strong>tanggung jawab buyer sepenuhnya</strong>, jadi kamu harus mencari opslot/pengganti pemegang tiket tersebut.</li>
                    <li>Buyer akan diinvite ke grup WhatsApp jastip (dengan syarat yang jastip lebih dari 5 orang). Jika yang jastip kurang dari 5 orang, info terkait ticketing dan pengambilan tiket akan langsung diinfokan oleh admin via WA private chat.</li>
                    <li>Tiket akan diurus sampai jadi <strong>tiket fisik</strong> dan pembagian tiket dilakukan di venue (jadwal pengambilan tiket diinfokan di grup jastip setelah ada info event schedule dari promotor).</li>
                    <li>Selama proses ticketing berlangsung boleh chat admin tetapi tidak boleh spam ya. Admin akan berusaha membalas chat saat war berlangsung dan menginfokan dapat/tidaknya tiket setelah war ticketing selesai.</li>
                    <li>Jika tidak berhasil secured di presale, akan <strong>dibantu sampai ticketing general sale</strong>.</li>
                    <li>Apabila tim jastip tidak mendapatkan tiket di ticketing general sale dalam kurun waktu 1x24 jam setelah ticketing dinyatakan sold out oleh promotor, maka seluruh biaya dikembalikan (<strong>FULL REFUND 100%</strong>) tanpa potongan apapun (kecuali biaya admin transfer bank).</li>
                    <li>Jika promotor membatalkan konser sepihak, fee jastip tidak refund karena jastip sudah melakukan tugasnya yaitu secured tiket yang diminta — pembatalan konser di luar tanggung jawab dan kemampuan jastip. Uang tiket sesuai harga web yang sudah dibelikan, setelah dikurangi fee jastip, akan direfund ke cust menunggu promotor mengirim uang tersebut ke rekening jastip.</li>
                    <li>Kami tidak menjamin 100% akan mendapatkan tiket, tetapi tim akan berusaha semaksimal mungkin mendapatkan tiket sebelum dinyatakan sold out oleh promotor.</li>
                    <li><strong>Dilarang keras menjual kembali tiket</strong> yang sudah didapatkan dengan harga melebihi fee jastip. Jika ketahuan, tiket tidak akan kami berikan dan kamu di-<strong>blacklist</strong> untuk jastip konser selanjutnya.</li>
                    <li>Jastip tidak ada jaminan QN kecil atau SN view bagus, jadi kami tidak menerima complain jika QN/SN yang didapatkan tidak sesuai harapan. Jastip hanya penyedia jasa untuk membantu war ticketing — QN/SN diberikan sesuai yang didapatkan <strong>random dari sistem ticketing dan promotor</strong>.</li>
                    <li>Urutan tiket yang berhasil didapatkan dan pemberian QN/SN diurutkan dari cust yang memilih sistem <strong>full payment</strong> terlebih dahulu, kemudian sistem cicilan yang diurutkan dari booking slot paling awal.</li>
                    <li>Tidak menerima <strong>Want To Trade (WTT)</strong> jika tiket sudah didapatkan, karena tiket sudah menjadi tanggung jawab cust sepenuhnya. Jika mau WTT, harus mencarinya sendiri.</li>
                    <li>
                        Pembayaran <strong>hanya</strong> dilakukan ke nomor rekening berikut:
                        <div class="tnc-accounts">
                            <p>BCA 1650313085 a.n Nova Febrianti</p>
                            <p>BCA 8421249776 a.n Atika Dwi Amelia</p>
                        </div>
                        JIKA BUKAN NOREK DI ATAS, MAKA BUKAN NOREK DREAMLINK_TIX!!
                    </li>
                </ol>
                </div>
            </details>

            <details class="tnc-card tnc-pink" id="tnc-jaswar" name="tnc">
                <summary class="tnc-summary">
                    <span class="tnc-badge" aria-hidden="true">02</span>
                    <span class="tnc-summary__text">
                        <h2>Jaswar (Jasa War)</h2>
                        <span class="tnc-hint">War tiket pakai data diri sendiri</span>
                    </span>
                </summary>
                <div class="tnc-body">
                <ol class="steps">
                    <li>Pembelian tiket menggunakan <strong>data diri masing-masing customer</strong>.</li>
                    <li>Pembayaran tiket <strong>self payment</strong> menggunakan VA Bank milik cust.</li>
                    <li>Pembayaran tiket juga bisa dititipkan ke dreamlink_tix (jika tidak punya waktu standby saat war ticketing) dengan syarat sudah <strong>full payment</strong> sesuai harga tiket.</li>
                    <li>Setiap cust maksimal dapat memesan <strong>2 atau 4 tiket</strong> dengan section yang sama.</li>
                    <li>Jaswar: tiket diurus sampai tiket fisik, sehingga cust harus <strong>menukar tiket fisik itu sendiri</strong>.</li>
                    <li>Saat isi slot jaswar harus melakukan DP Booking Slot sebesar <strong>Rp50.000/tix</strong> (akan direfund jika tiket tidak berhasil didapatkan).</li>
                    <li>Cancel slot jaswar sebelum ticketing, maka uang DP Booking Slot dianggap hangus.</li>
                    <li>Tidak menerima cancel saat ticketing berlangsung karena akan membingungkan tim.</li>
                    <li>Fee jaswar dibayarkan setelah fix dapat tiket.</li>
                    <li>Apabila tim tidak mendapatkan tiket dalam kurun waktu 1x24 jam setelah ticketing dinyatakan sold out oleh promotor, seluruh biaya dikembalikan (<strong>FULL REFUND</strong>) tanpa potongan apapun.</li>
                    <li>Kami tidak menjamin 100% akan mendapatkan tiket, tetapi tim akan berusaha semaksimal mungkin sebelum ticketing general sale dinyatakan sold out oleh promotor.</li>
                </ol>
                </div>
            </details>
        </div>

        <p class="tnc-agree">Dengan mengisi form booking slot, kamu dianggap telah membaca dan menyetujui seluruh ketentuan di atas.</p>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-head section-head--stack">
            <h2>Sistem Pembayaran Jastip</h2>
            <p>Pilih salah satu sistem saat booking slot </p>
        </div>

        <div class="tnc-duo">
            <details class="tnc-card tnc-green" id="tnc-fullpayment" name="tnc">
                <summary class="tnc-summary">
                    <span class="tnc-badge" aria-hidden="true">03</span>
                    <span class="tnc-summary__text">
                        <h2>Sistem Full Payment</h2>
                        <span class="tnc-hint">Bayar lunas maksimal H-1 ticketing</span>
                    </span>
                </summary>
                <div class="tnc-body">
                <ol class="steps">
                    <li>Harus melakukan pembayaran full payment dari <strong>(Harga Tiket + Tax)</strong> maksimal H-1 sebelum ticketing.</li>
                    <li>Fee jastip dibayarkan setelah tiket berhasil didapatkan.</li>
                    <li>Saat isi form pendaftaran slot jastip di website harus DP Booking Slot sebesar <strong>Rp50.000/tix atau Rp100.000/tix</strong> sesuai nominal yang kita tentukan saat open jastip. (DP Booking Slot sudah include ke dalam fee jastip)</li>
                    <li>Jika sampai hari ticketing belum melakukan DP seharga tiket yang dipilih, slot jastip dianggap <strong>cancel</strong> dan DP Booking Slot dianggap hangus.</li>
                    <li>Tidak bisa membatalkan slot jastip saat ticketing berlangsung. Apabila tiket sudah berhasil kita dapatkan, uang DP tidak bisa direfund dan cust harus bertanggung jawab atas tiket tersebut.</li>
                    <li>Setiap orang yang jastip (nama harus sesuai KTP) bisa memesan maksimal 2 atau 4 tiket dengan section yang sama.</li>
                    <li>Jika memilih ticketing presale membership (seperti Weverse), kode membership dan data diri ticketing menggunakan <strong>data diri cust</strong> — kecuali jika demand konser tinggi, jastip akan menyarankan pembelian tiket digabung dengan data diri jastip atau cust yang mempunyai kode membership juga.</li>
                    <li>Jika memilih ticketing presale (Dyandra), presale bank, atau gensale, pembelian tiket menggunakan <strong>data diri jastip dreamlink_tix</strong>.</li>
                    <li>Semua tiket diurus sampai tiket fisik; jadwal pengambilan diinfokan setelah ada event schedule dari promotor.</li>
                </ol>
                </div>
            </details>

            <details class="tnc-card tnc-pink" id="tnc-cicilan" name="tnc">
                <summary class="tnc-summary">
                    <span class="tnc-badge" aria-hidden="true">04</span>
                    <span class="tnc-summary__text">
                        <h2>Sistem Cicilan</h2>
                        <span class="tnc-hint">DP 50% lalu dicicil sampai pelunasan</span>
                    </span>
                </summary>
                <div class="tnc-body">
                <ol class="steps">
                    <li>Harus melakukan pembayaran dengan minimal <strong>50% dari (Harga Tiket + Tax + Fee Jastip)</strong>.</li>
                    <li>Pembayaran DP 50% harus dibayar maksimal H-1 sebelum ticketing.</li>
                    <li>Jika tidak bisa melakukan pembayaran DP 50%, maka tidak bisa ikut jastip dengan sistem cicilan.</li>
                    <li>Saat isi form pendaftaran slot jastip di website harus DP Booking Slot sebesar <strong>Rp50.000/tix atau Rp100.000/tix</strong> sesuai nominal yang kita tentukan saat open jastip. (DP Booking Slot sudah include ke dalam fee jastip)</li>
                    <li>Jika sampai H-1 ticketing tidak bisa melakukan pembayaran DP 50% dari harga tiket yang dipilih, dianggap <strong>cancel slot jastip</strong> dan DP Booking Slot dianggap hangus.</li>
                    <li>Pembayaran cicilan setelah ticketing bisa dibayar per bulan dengan bebas minimal.</li>
                    <li>Pelunasan tiket maksimal sesuai batas waktu yang kita tentukan — tergantung jarak ticketing ke hari-H konser.</li>
                    <li>Jika tidak bisa melakukan pelunasan sampai batas waktu yang ditentukan, tiket fisik tidak akan kami berikan dan uang tiket yang sudah masuk <strong>hangus / tidak direfund</strong>, sebagaimana tiket sudah berhasil kita belikan.</li>
                    <li>Tidak bisa membatalkan slot jastip saat ticketing berlangsung. Apabila tiket sudah berhasil kita dapatkan, uang DP tidak bisa direfund dan cust harus bertanggung jawab atas tiket tersebut.</li>
                    <li>Setiap orang yang jastip (harus sesuai nama KTP) hanya bisa memesan <strong>maksimal 2 tiket</strong> dengan section yang sama. Jika ingin lebih dari 2 tiket, harus menggunakan nama KTP yang berbeda.</li>
                    <li>Cust yang memilih cicilan, pembelian tiket menggunakan <strong>data diri jastip dreamlink_tix</strong>, baik ticketing presale (menggunakan membership dari cust) maupun gensale.</li>
                    <li>Tiket diurus sampai tiket fisik. Jadwal pengambilan tiket fisik diinfokan setelah ada event schedule dari promotor.</li>
                </ol>
                </div>
            </details>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <details class="tnc-card tnc-pink" id="tnc-slot" name="tnc">
            <summary class="tnc-summary">
                <span class="tnc-badge" aria-hidden="true">05</span>
                <span class="tnc-summary__text">
                    <h2>Mekanisme Booking Slot</h2>
                    <span class="tnc-hint">Langkah booking slot &amp; pembayaran DP</span>
                </span>
            </summary>
            <div class="tnc-body">
            <ol class="steps">
                <li>Baca T&amp;C di atas, lalu lakukan payment booking slot.</li>
                <li>Payment booking slot sebesar <strong>Rp50.000/tix atau Rp100.000/tix</strong> sesuai nominal yang kita tentukan saat open jastip. (DP Booking Slot bersifat kelipatan dan sudah include ke dalam fee jastip)</li>
                <li>Silakan isi form pendaftaran di website (dreamlinktix → halaman Daftar Jastip). Setelah itu admin akan menghubungi WA buyer untuk mengirim detail order.</li>
                <li>Jika yang jastip melebihi 5 orang, akan diinvite ke grup jastip paling lambat H-1 sebelum ticketing presale.</li>
                <li>Pembayaran tiket (full payment atau cicilan) dibayar setelah admin memberikan detail pembayaran sesuai section yang dipilih.</li>
                <li>Sisa pembayaran dapat dibayarkan setelah fix mendapatkan tiket.</li>
            </ol>
            </div>
        </details>

        <p class="tnc-closing">
            Thankyouuu 💗✨ Jika ada yang masih kurang jelas atau mau ditanyakan,
            langsung DM kami lewat <a href="<?= e(SOCIAL_INSTAGRAM) ?>" target="_blank" rel="noopener noreferrer">Instagram</a>
            atau WhatsApp admin yaa!
        </p>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-head section-head--stack">
            <h2>Frequently Asked Question</h2>
            <p>Semua yang sering ditanyakan seputar jastip &amp; jaswar </p>
        </div>

        <div class="faq-list">
            <details class="faq-item">
                <summary>Apa bedanya jastip dan jaswar?</summary>
                <div class="faq-body">
                    <ul class="tnc-sub">
                        <li>📌 <strong>Jastip</strong> = pembelian tiket dengan data diri admin/cust dan diurus sampai jadi tiket fisik. Pembayaran menggunakan sistem full payment atau cicilan DP 50%.</li>
                        <li>📌 <strong>Jaswar</strong> = pembelian tiket menggunakan data diri cust dan tiket tidak diurus sampai jadi tiket fisik. Pembayaran menggunakan sistem self payment.</li>
                    </ul>
                </div>
            </details>

            <details class="faq-item">
                <summary>Kapan bisa booking slot jastip?</summary>
                <div class="faq-body">
                    <p>Kita biasanya open jastip jika sudah ada info <strong>seatplan dan pricelist</strong> dari promotor. Pantengin terus sosmed kami ya!</p>
                </div>
            </details>

            <details class="faq-item">
                <summary>Cara booking slotnya gimana?</summary>
                <div class="faq-body">
                    <p>Isi form pendaftaran booking slot jastip di halaman Daftar Jastip di website kita (info open jastip paling update di <a href="<?= e(SOCIAL_INSTAGRAM) ?>" target="_blank" rel="noopener noreferrer">Instagram</a>) → jika dapat slot jastip, kamu akan di-chat WA oleh admin untuk konfirmasi order → pembayaran tiket dilakukan setelah admin mengkonfirmasi rincian pembayaran sesuai sistem pembayaran yang dipilih → tinggal menunggu sampai tim jastip selesai secured tiket kalian 😘</p>
                </div>
            </details>

            <details class="faq-item">
                <summary>Sistem pembayarannya ada apa aja?</summary>
                <div class="faq-body">
                    <p>Sistem pembayaran di kita ada <a href="#tnc-fullpayment">Full Payment</a> dan <a href="#tnc-cicilan">Cicilan dengan DP 50%</a>.</p>
                </div>
            </details>

            <details class="faq-item">
                <summary>Perbedaan sistem Full Payment dan Cicilan DP 50%?</summary>
                <div class="faq-body">
                    <ul class="tnc-sub">
                        <li>📌 <strong>Full payment</strong> = cust harus membayar sesuai total harga tiket + tax sesuai section tiket yang dipilih, maksimal H-1 ticketing. Fee jastip dibayar setelah tiket berhasil secured.</li>
                        <li>📌 <strong>Cicilan DP 50%</strong> = cust harus membayar DP 50% dari (harga tiket + tax + fee jastip) sesuai section yang dipilih, pembayaran DP maksimal H-1 ticketing. Sisa pelunasan 50% bisa dicicil setiap bulan/minggunya maksimal H-3 konser dimulai.</li>
                    </ul>
                </div>
            </details>

            <details class="faq-item">
                <summary>Perbedaan DP Booking Slot dan Pembayaran Tiket?</summary>
                <div class="faq-body">
                    <ul class="tnc-sub">
                        <li>📌 <strong>DP Booking Slot</strong> = Rp50.000/tix, sudah include fee jastip, dibayar saat/setelah isi form pendaftaran, dan sudah pasti mendapatkan slot jastip.</li>
                        <li>📌 <strong>Pembayaran Tiket</strong> = harga tiket + tax sesuai section tiket yang dipilih.</li>
                    </ul>
                </div>
            </details>

            <details class="faq-item">
                <summary>Fee jastip di sini rangenya mulai dari berapa?</summary>
                <div class="faq-body">
                    <p>Fee jastip mulai dari <strong>250k - 600k</strong> tergantung demand konser yang diinginkan. Jadi setiap konser bisa beda-beda fee jastipnya.</p>
                </div>
            </details>

            <details class="faq-item">
                <summary>Kalau mau jastip 1x submit form bisa buat berapa tiket?</summary>
                <div class="faq-body">
                    <p>Setiap 1x submit form pendaftaran maksimal bisa <strong>2 atau 4 tiket</strong> dengan section yang sama.</p>
                </div>
            </details>

            <details class="faq-item">
                <summary>Kalau aku mau berderet QN/SN bisa?</summary>
                <div class="faq-body">
                    <p><strong>BISA</strong> berderet, dengan syarat section tiket yang sama.</p>
                </div>
            </details>

            <details class="faq-item">
                <summary>Kalau aku tiba-tiba mau cancel jastip bisa?</summary>
                <div class="faq-body">
                    <ul class="tnc-sub">
                        <li>📌 Jika <strong>sebelum ticketing</strong> cancel, maka DP booking slot akan hangus.</li>
                        <li>📌 Jika <strong>setelah ticketing</strong> cancel, GA BISA ya — tiket yang sudah dibelikan menjadi tanggung jawab cust sepenuhnya dan harus mencari opslot (oper slot) tiket tersebut.</li>
                    </ul>
                </div>
            </details>

            <details class="faq-item">
                <summary>Perbedaan presale dan gensale ticketing?</summary>
                <div class="faq-body">
                    <ul class="tnc-sub">
                        <li>📌 <strong>Presale</strong> = penjualan ticketing lebih cepat dibandingkan gensale, biasanya menggunakan membership atau metode pembayaran tertentu saja yang ditentukan oleh promotor. QN/SN yang didapatkan juga lebih kecil dibandingkan gensale. Contoh: presale membership Weverse, presale membership Dyandra, presale VISA, presale BCA, etc.</li>
                        <li>📌 <strong>Gensale</strong> = penjualan ticketing umum, semua orang bisa beli, dan biasanya ticketing dimulai setelah ticketing presale selesai. QN/SN biasanya lebih besar dibandingkan presale.</li>
                    </ul>
                </div>
            </details>

            <details class="faq-item">
                <summary>Boleh minta dibantu co membership?</summary>
                <div class="faq-body">
                    <p>Boleh! Kalau kalian jastip, nanti bisa kita bantu untuk co membership kalian — <strong>free</strong> ya, cukup transfer sesuai harga membership yang dimau.</p>
                </div>
            </details>

            <details class="faq-item">
                <summary>Kalau tidak punya membership, apakah bisa tetap ikut jastip?</summary>
                <div class="faq-body">
                    <p><strong>IYAA TETAP BISA DONG!</strong> Jika tidak punya membership, akan kita bantu secured tiketnya di war ticketing gensale atau presale dengan sistem pembayaran bank tertentu.</p>
                </div>
            </details>

            <details class="faq-item">
                <summary>Presale membership bisa cicilan ga?</summary>
                <div class="faq-body">
                    <p><strong>BISA, dengan syarat</strong> data diri ticketing harus menggunakan data diri milik jastip dan ditukar jadi tiket fisik oleh jastip.</p>
                    <p>TETAPI, kembali lagi ke T&amp;C promotor konser yang dibawa — jika dalam T&amp;C promotor tertulis section yang dipilih diharuskan sesuai dengan data diri yang masuk ke venue nanti, maka sistem pembayaran <strong>tidak bisa cicilan</strong> dan harus full payment.</p>
                </div>
            </details>

            <details class="faq-item">
                <summary>Apakah ada grup jastip jika ikut booking slot di sini?</summary>
                <div class="faq-body">
                    <p><strong>TENTUNYA ADA DONG!</strong></p>
                    <ul class="tnc-sub">
                        <li>📌 Jika jumlah cust <strong>&gt;5 orang</strong>, kita invite ke grup WA setelah tiket berhasil kita secured.</li>
                        <li>📌 Jika jumlah cust ternyata <strong>&gt;15 orang</strong>, kita invite setelah isi form booking slot, tanpa perlu menunggu tiket berhasil secured.</li>
                    </ul>
                </div>
            </details>

            <details class="faq-item">
                <summary>Cara pengambilan tiketnya gimana kalau pakai data diri jastip?</summary>
                <div class="faq-body">
                    <p>Setelah promotor memberi info mengenai event schedule, admin akan memberitahukan jadwal pengambilan tiket di grup <strong>maksimal H-4 sebelum konser</strong>.</p>
                    <p>Pengambilan tiket fisik bisa dilakukan saat admin melakukan penukaran tiket fisik sebelum hari-H konser, atau bisa juga saat hari-H konser.</p>
                </div>
            </details>

            <details class="faq-item">
                <summary>Apakah kalau jastip di sini pasti dapat tiket yang dimau, kak?</summary>
                <div class="faq-body">
                    <p><strong>KITA TIDAK BISA MENJAMIN</strong> akan mendapatkan tiket ya, karena situasi dan kondisi saat war ticketing tidak dapat diprediksi dan kita tetap harus war ticketing. TETAPI, jastip akan mengusahakan yang terbaik saat war ticketing sampai promotor menyatakan sold out.</p>
                    <p>(Bukti tiket konser yang sudah berhasil kita secured bisa dilihat di sosmed X atau Instagram <a href="<?= e(SOCIAL_INSTAGRAM) ?>" target="_blank" rel="noopener noreferrer">@dreamlink_tix</a> ya)</p>
                </div>
            </details>

            <details class="faq-item">
                <summary>Jika tiket tidak berhasil secured oleh jastip gimana?</summary>
                <div class="faq-body">
                    <p>Jika jastip tidak berhasil secured tiket prioritas atau cadangan yang kalian mau, maka uang DP tiket yang sudah dibayarkan ke jastip akan kita <strong>FULL REFUND 100%</strong> tanpa potongan apapun.</p>
                </div>
            </details>

            <details class="faq-item">
                <summary>Bagaimana jika promotor tiba-tiba membatalkan konser?</summary>
                <div class="faq-body">
                    <p>Jika promotor membatalkan konser sepihak, fee jastip tidak akan kita refund karena jastip sudah melakukan tugasnya yaitu secured tiket, dan pembatalan konser dari promotor tersebut merupakan hal di luar tanggung jawab dan kemampuan jastip.</p>
                </div>
            </details>

            <details class="faq-item">
                <summary>Pembayarannya ke nomor rekening siapa?</summary>
                <div class="faq-body">
                    <p><strong>HANYA KIRIM KE NOREK BERIKUT:</strong></p>
                    <div class="tnc-accounts">
                        <p>BCA 1650313085 a.n Nova Febrianti</p>
                        <p>BCA 8421249776 a.n Atika Dwi Amelia</p>
                    </div>
                    <p>Selain norek di atas, <strong>bukan dari dreamlink_tix!</strong></p>
                </div>
            </details>
        </div>
    </div>
</section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
