@php($gambarIkon = [
    'mesin' => '<rect x="4" y="2.5" width="16" height="19" rx="3"/><circle cx="12" cy="13.5" r="4.8"/><path d="M8 14.2c1.6-1.4 2.6 1 4.2 0s2.4-.6 3.8.2M7 6h3M16.5 6h.5"/>',
    'kiloan' => '<path d="M3.5 9h17l-1.6 10a2 2 0 0 1-2 1.7H7.1a2 2 0 0 1-2-1.7zM7 9c0-3 1.5-5.5 5-5.5S17 6 17 9M9 13v4M12 13v4M15 13v4"/>',
    'satuan' => '<path d="M8.5 3.5 3 7l2 4 2-1v10.5h10V10l2 1 2-4-5.5-3.5a3.5 3.5 0 0 1-7 0z"/>',
    'setrika' => '<path d="M3 17.5h18V13a5 5 0 0 0-5-5H8M3 17.5C3 14 6 12 10 12h11M8 8h7M5 21h14"/>',
    'karpet' => '<path d="M5 5h14v14H5zM8.5 8.5h7v7h-7zM7 5V2.5M12 5V2.5M17 5V2.5M7 21.5V19M12 21.5V19M17 21.5V19"/>',
    'cari' => '<circle cx="10.5" cy="10.5" r="6.5"/><path d="m15.5 15.5 5 5"/>',
    'nota' => '<path d="M5 2.5h14v19l-2.3-1.7-2.4 1.7-2.3-1.7-2.3 1.7-2.4-1.7L5 21.5zM9 8h6M9 12h6"/>',
    'label' => '<path d="M3 11.5V4a1 1 0 0 1 1-1h7.5l9.5 9.5-8.5 8.5z"/><circle cx="7.8" cy="7.8" r="1.3"/>',
    'beranda' => '<path d="M3.5 11 12 3.5 20.5 11M6 9.5V20h12V9.5M10 20v-6h4v6"/>',
    'tambah' => '<circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/>',
    'laporan' => '<path d="M4 20.5h16M6.5 17v-5M12 17V5M17.5 17V9"/>',
    'keluar' => '<path d="M14 4H5v16h9M10 12h11M17.5 8.5 21 12l-3.5 3.5"/>',
    'lonceng' => '<path d="M6 16.5V11a6 6 0 0 1 12 0v5.5l1.5 1.5h-15zM10 21h4"/>',
    'uang' => '<rect x="2.5" y="6" width="19" height="12" rx="2"/><circle cx="12" cy="12" r="2.7"/><path d="M6 12h.01M18 12h.01"/>',
])
<svg class="ikon" viewBox="0 0 24 24" aria-hidden="true">{!! $gambarIkon[$nama] !!}</svg>
