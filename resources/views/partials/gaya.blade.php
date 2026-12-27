<style>
:root{--teal:#3b8c93;--teal-tua:#286a70;--tinta:#16363b;--kuning:#f7cf4d;--krem:#fdf2d0;--mint:#e6f5f5;--ungu:#ece8fb;--redup:#4f6b70;--garis:#d5e6e7;--merah:#a3282c;
--judul:"Baloo 2",ui-rounded,system-ui,sans-serif;--isi:Nunito,system-ui,-apple-system,"Segoe UI",sans-serif}
*{box-sizing:border-box}
html{scroll-behavior:smooth;scroll-padding-top:96px}
body{margin:0;font:400 17px/1.6 var(--isi);color:var(--tinta);background:#fff}
h1,h2,h3{font-family:var(--judul);font-weight:800;line-height:1.12;margin:0;text-wrap:balance}
h2{font-size:clamp(28px,4vw,40px)}h3{font-size:21px}p{margin:0}
a{color:var(--teal-tua)}svg{display:block}
:focus-visible{outline:3px solid var(--kuning);outline-offset:3px;box-shadow:0 0 0 3px var(--tinta)}
.wadah{width:min(1120px,100% - 40px);margin-inline:auto}
.ikon{width:24px;height:24px;flex:none;fill:none;stroke:currentColor;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}

/* tombol & isian */
.tombol{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:48px;padding:8px 24px;font:700 17px/1.2 var(--judul);color:var(--tinta);background:var(--kuning);border:2px solid var(--tinta);border-radius:99px;box-shadow:0 5px 0 var(--tinta);cursor:pointer;text-decoration:none;white-space:nowrap;transition:transform .12s,box-shadow .12s}
.tombol:hover{transform:translateY(2px);box-shadow:0 3px 0 var(--tinta)}
.tombol:active{transform:translateY(5px);box-shadow:0 0 0 var(--tinta)}
.tombol.putih{background:#fff;box-shadow:none}.tombol.putih:hover{background:var(--mint);transform:none}
.tombol.kecil{min-height:42px;padding:6px 18px;font-size:15px;box-shadow:0 3px 0 var(--tinta)}
.tombol.kecil:hover{transform:translateY(1px);box-shadow:0 2px 0 var(--tinta)}
input,select{font:inherit;color:inherit;width:100%;min-height:48px;padding:8px 16px;background:#fff;border:2px solid #8fb3b6;border-radius:14px}
input:focus,select:focus{border-color:var(--tinta)}
input::placeholder{color:#5f7a7e;opacity:1}
label{font-weight:700}label input,label select{margin-top:6px;font-weight:400}

main{overflow-x:clip}
/* kepala */
.kepala{position:sticky;top:0;z-index:10;background:#fff;border-bottom:1px solid var(--garis)}
.kepala .wadah{display:flex;align-items:center;gap:32px;min-height:78px}
.merek{display:flex;align-items:center;gap:10px;text-decoration:none;color:var(--teal-tua);font:800 27px/1 var(--judul)}
.merek small{display:block;font:700 13px/1.2 var(--isi);color:var(--redup)}
.merek .ikon{width:38px;height:38px}
.menu{display:flex;gap:28px;margin-inline:auto}
.menu a{color:var(--tinta);font:600 17px var(--judul);text-decoration:none;padding:8px 0}.menu a:hover{color:var(--teal-tua);text-decoration:underline;text-underline-offset:6px}

/* hero */
.hero{position:relative;overflow:hidden;background:var(--teal-tua);color:#fff;padding:64px 0 128px}
.hero .wadah{display:grid;grid-template-columns:1.1fr .9fr;gap:48px;align-items:center;position:relative;z-index:1}
.sapa{display:inline-block;padding:6px 18px;background:#fff;color:var(--tinta);border:2px solid var(--tinta);border-radius:99px;font-weight:700;transform:rotate(-1.5deg)}
.hero h1{font-size:clamp(40px,6vw,64px);line-height:1.04;margin:24px 0 18px}
.hero p.ket{font-size:20px;max-width:30em}
.lacak{display:flex;gap:12px;margin-top:30px;max-width:520px}
.lacak input{min-height:56px;border:2px solid var(--tinta);border-radius:99px;padding-inline:24px;color:var(--tinta)}
.lacak .tombol{min-height:56px}
.hero .bantu{margin-top:14px;font-size:16px}
.gambar{width:min(400px,100%);margin-inline:auto}
.gambar svg{width:100%;height:auto;overflow:visible}
.ombak{position:absolute;left:0;bottom:-1px;width:100%;height:90px}
.tabung{transform-box:fill-box;transform-origin:center;animation:putar 9s linear infinite}
@keyframes putar{to{transform:rotate(1turn)}}

/* pita berjalan */
.pita{position:relative;z-index:2;overflow:hidden;background:var(--kuning);border-block:2px solid var(--tinta);transform:rotate(-1.2deg) scale(1.02);margin-top:-34px}
.pita div{display:flex;width:max-content;animation:geser 36s linear infinite}
.pita span{display:flex;align-items:center;gap:28px;padding:12px 28px 12px 0;font:700 19px var(--judul);white-space:nowrap}
@keyframes geser{to{transform:translateX(-50%)}}

/* bagian */
.bagian{padding:88px 0 0}
.bagian .antar{color:var(--redup);max-width:36em;margin:10px 0 30px}
.tiga{display:grid;grid-template-columns:repeat(3,1fr);gap:32px}
.unggul{display:flex;gap:16px}.unggul p{color:var(--redup);margin-top:4px}
.bulat{display:grid;place-items:center;flex:none;width:54px;height:54px;border-radius:50%;background:var(--mint);color:var(--teal-tua)}
.bulat.k{background:var(--krem)}.bulat.u{background:var(--ungu)}
.kartu{background:#fff;border:2px solid var(--tinta);border-radius:26px;overflow:hidden}
.kartu .atas{display:flex;gap:18px;align-items:center;padding:22px 28px;background:var(--krem)}
.kotak{display:grid;place-items:center;flex:none;width:54px;height:54px;background:#fff;border:2px solid var(--tinta);border-radius:16px}
.harga{list-style:none;margin:0;padding:8px 28px;display:grid;grid-template-columns:1fr 1fr;column-gap:56px}
.harga li{display:flex;align-items:center;gap:16px;padding:16px 0;border-bottom:1px solid var(--garis)}
.harga div{flex:1;min-width:0}.harga b{font:700 19px/1.2 var(--judul)}.harga small{display:block;font-size:15px;color:var(--redup)}
.harga .rp{font:700 20px var(--judul);color:var(--teal-tua);white-space:nowrap}.harga .rp small{display:inline}
.panel{background:var(--teal-tua);color:#fff;border:2px solid var(--tinta);border-radius:30px;box-shadow:0 7px 0 var(--tinta);padding:44px}
.langkah{list-style:none;margin:30px 0 0;padding:0;display:grid;grid-template-columns:repeat(3,1fr)}
.langkah li{padding-right:28px}.langkah li+li{padding-left:28px;border-left:1px solid #6fa3a7}
.langkah .no{display:grid;place-items:center;width:40px;height:40px;border-radius:50%;background:var(--kuning);color:var(--tinta);font:800 20px var(--judul);margin-bottom:12px}
.langkah p{margin-top:6px}
.tanya{display:grid;grid-template-columns:.8fr 1.2fr;gap:56px}
details{border-bottom:1px solid var(--garis)}
summary{cursor:pointer;padding:18px 0;font:700 19px/1.3 var(--judul);list-style:none;display:flex;justify-content:space-between;gap:16px}
summary::-webkit-details-marker{display:none}summary::after{content:"+";font-size:26px;line-height:1;color:var(--teal-tua)}details[open] summary::after{content:"–"}
details p{padding:0 32px 20px 0;color:var(--redup)}

/* hasil lacak */
.hasil{margin-top:56px;padding:32px;box-shadow:0 7px 0 var(--tinta)}
.hasil .judul{display:flex;flex-wrap:wrap;gap:12px;justify-content:space-between;align-items:center}
.tahap{list-style:none;display:grid;grid-template-columns:repeat(5,1fr);margin:30px 0;padding:0}
.tahap li{position:relative;text-align:center;font-weight:700;color:var(--redup)}
.tahap li::before{content:"";position:absolute;top:20px;right:50%;width:100%;height:4px;background:var(--garis)}
.tahap li:first-child::before{display:none}
.tahap i{position:relative;z-index:1;display:grid;place-items:center;width:44px;height:44px;margin:0 auto 8px;border-radius:50%;background:#fff;border:2px solid #8fb3b6;font:700 18px var(--judul)}
.tahap .lewat,.tahap .kini{color:var(--tinta)}.tahap .lewat::before,.tahap .kini::before{background:var(--teal)}
.tahap .lewat i{background:var(--teal-tua);border-color:var(--tinta);color:#fff}
.tahap .kini i{background:var(--kuning);border-color:var(--tinta);box-shadow:0 4px 0 var(--tinta)}
.rinci{display:grid;grid-template-columns:repeat(2,1fr);gap:16px;margin:0;padding-top:22px;border-top:1px solid var(--garis)}
.rinci dt{color:var(--redup);font-size:15px}.rinci dd{margin:0;font:700 19px var(--judul)}
.butir{list-style:none;margin:0 0 22px;padding:0}.butir li{display:flex;justify-content:space-between;gap:16px;padding:10px 0;border-top:1px solid var(--garis)}
.lencana{display:inline-block;padding:3px 14px;border-radius:99px;font-weight:700;font-size:15px;background:var(--mint);white-space:nowrap}
.lencana.belum{background:var(--krem)}

.kaki{position:relative;margin-top:180px;background:var(--teal-tua);color:#fff;padding:24px 0 36px}
.kaki .ombak{bottom:auto;top:-89px}
.kaki .wadah{display:flex;flex-wrap:wrap;gap:24px 40px;align-items:center;justify-content:space-between}
.kaki a{color:#fff}.kaki .merek,.kaki .merek small{color:#fff}

/* masuk */
.masuk{min-height:100vh;display:grid;place-items:center;padding:32px 20px;background:var(--teal-tua)}
.masuk form{width:min(430px,100%);padding:36px;box-shadow:0 7px 0 var(--tinta);display:grid;gap:18px}
.salah{padding:10px 16px;border-radius:14px;background:#fdeaea;color:var(--merah);font-weight:700}

.akun{padding-top:48px}.akun h1{font-size:clamp(30px,4vw,42px)}.akun h2{font-size:28px;margin-top:40px}.akun .antar{color:var(--redup)}.akun .hasil{margin-top:20px}.akun .hasil h2{font-size:24px;margin:0}
.riwayat{list-style:none;margin:12px 0 0;padding:0}.riwayat li{display:flex;justify-content:space-between;gap:20px;padding:16px 0;border-bottom:1px solid var(--garis)}.riwayat small{display:block;font-size:15px;color:var(--redup)}

/* admin */
.admin{display:grid;grid-template-columns:250px minmax(0,1fr);min-height:100vh;background:var(--mint)}
.sisi{position:sticky;top:0;height:100vh;display:flex;flex-direction:column;gap:6px;padding:26px 18px;background:var(--teal-tua)}
.sisi .merek{color:#fff;margin:0 8px 24px}.sisi .merek small{color:#fff}
.sisi a:not(.merek),.sisi button{display:flex;align-items:center;gap:12px;width:100%;min-height:48px;padding:8px 16px;border:2px solid transparent;border-radius:99px;background:none;color:#fff;font:600 17px var(--judul);text-decoration:none;cursor:pointer;white-space:nowrap}
.sisi a:not(.merek):hover,.sisi button:hover{background:#1f565b}
.sisi a.aktif:not(.merek){background:var(--kuning);color:var(--tinta);border-color:var(--tinta);box-shadow:0 4px 0 var(--tinta)}
.sisi form{margin-top:auto}
.utama{padding:32px;min-width:0}
.utama h1{font-size:34px}.utama .antar{color:var(--redup)}
.bar{display:flex;flex-wrap:wrap;gap:14px;align-items:center;margin-bottom:26px}.bar>div{margin-right:auto}
.bar form{display:flex;gap:10px}.bar form input{width:230px}.bar form select{width:170px}
.pesan{margin-bottom:20px;padding:12px 20px;border-radius:16px;font-weight:700;background:#fff;border:2px solid var(--teal)}
.angka{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;margin-bottom:18px}
.angka .kartu{display:flex;gap:16px;align-items:center;padding:20px}.angka strong{display:block;font:800 30px/1.15 var(--judul)}
.dua{display:grid;grid-template-columns:minmax(0,1fr) 270px;gap:18px;align-items:start}
.isi{padding:24px}.isi h2{font-size:24px;margin-bottom:14px}
.gulir{overflow-x:auto}
table{width:100%;border-collapse:collapse}th{font:700 16px var(--judul);text-align:left;color:var(--redup)}
td,th{padding:12px 14px 12px 0;border-bottom:1px solid var(--garis);vertical-align:middle}td small{display:block;color:var(--redup);font-size:15px}
.nomor{text-align:right;white-space:nowrap}.resi{font-weight:700;white-space:nowrap}
.ubah{display:flex;gap:8px;align-items:center}.ubah select{min-height:42px;padding:4px 10px;width:auto}
.halaman{display:flex;gap:20px;margin-top:16px}
.baru{display:flex;gap:12px;align-items:center;padding:10px 0}.baru .bulat{width:42px;height:42px;font:700 18px var(--judul)}.baru small{display:block;color:var(--redup);font-size:15px}
.formulir{display:grid;grid-template-columns:1fr 1fr;gap:20px;max-width:760px}.formulir .penuh{grid-column:1/-1}
fieldset{margin:0;padding:0;border:0;min-width:0}legend{padding:0;margin-bottom:8px;font:700 21px var(--judul)}
.baris{display:grid;grid-template-columns:minmax(0,1fr) 140px auto;gap:14px;align-items:end;margin-bottom:14px}.baris [hidden]{display:none}
.atur{display:grid;grid-template-columns:1fr 1.4fr 100px 140px 100px;gap:14px;align-items:end;padding:20px 24px;margin-bottom:14px}
.atur.tambah{background:var(--krem)}
.total{display:flex;justify-content:space-between;gap:16px;margin-top:18px;font:700 21px var(--judul)}

@media(max-width:1360px){.dua{grid-template-columns:minmax(0,1fr)}.dua .isi+.isi{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));column-gap:20px}.dua .isi+.isi h2{grid-column:1/-1;margin:0}}
@media(max-width:900px){
.menu{display:none}.kepala .tombol{margin-left:auto}
.hero{padding:44px 0 110px}.hero .wadah,.tanya{grid-template-columns:minmax(0,1fr);gap:36px}.gambar{max-width:300px}
.tiga,.harga,.langkah{grid-template-columns:minmax(0,1fr)}
.langkah li,.langkah li+li{padding:0 0 22px;border:0}.panel{padding:30px 24px 10px}
.bagian{padding-top:68px}
.admin{grid-template-columns:minmax(0,1fr);align-content:start}
.sisi{position:static;height:auto;flex-flow:row wrap;padding:12px 16px;gap:4px 6px}.sisi .merek{width:100%;margin:0 0 6px;font-size:22px}.sisi .merek small{display:none}
.sisi a:not(.merek),.sisi button{width:auto;min-height:44px;padding:4px 14px;font-size:16px}.sisi a:not(.merek) .ikon,.sisi button .ikon{display:none}.sisi form{margin:0}
.utama{padding:22px 16px}.angka{grid-template-columns:minmax(0,1fr)}.atur{grid-template-columns:minmax(0,1fr)}
}
@media(max-width:560px){
.kepala .wadah{gap:12px}.kepala .merek{font-size:22px}.kepala .merek small{font-size:12px}.kepala .merek .ikon{width:30px;height:30px}.kepala .tombol{min-height:44px;padding:6px 16px;font-size:15px;box-shadow:0 3px 0 var(--tinta)}
.tumpuk thead{display:none}.tumpuk tr{display:block;padding:12px 0;border-bottom:1px solid var(--garis)}.tumpuk td{display:block;padding:3px 0;border:0}.ubah{flex-wrap:wrap;margin-top:6px}
.lebar{min-width:680px}
.lacak{flex-direction:column}.baris{grid-template-columns:minmax(0,1fr) 110px;padding-bottom:14px;border-bottom:1px solid var(--garis)}.baris label:first-child{grid-column:1/-1}.formulir{grid-template-columns:minmax(0,1fr)}.bar form{width:100%}.bar form input,.bar form select{width:50%}
.kartu .atas,.harga{padding-inline:20px}.hasil{padding:24px 18px}
.tahap{grid-template-columns:minmax(0,1fr);gap:14px}.tahap li{display:flex;align-items:center;gap:14px;text-align:left}.tahap i{margin:0}
.tahap li::before{top:-16px;left:20px;right:auto;width:4px;height:20px}
}
@media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}.tabung,.pita div{animation:none}}
</style>
